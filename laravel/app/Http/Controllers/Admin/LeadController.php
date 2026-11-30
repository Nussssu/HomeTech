<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Support\Audit;
use App\Support\Mailer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    private const CSV_COLUMNS = ['id', 'created_at', 'status', 'type', 'name', 'cc', 'phone', 'email', 'residence', 'land_location', 'land_size', 'road_width', 'pref', 'message', 'source', 'notes'];

    public function index(Request $request): View
    {
        $leads = $this->filtered($request)->latest()->paginate(20)->withQueryString();

        $counts = ['all' => Lead::count()] + collect(Lead::STATUSES)->mapWithKeys(fn ($l, $k) => [$k => Lead::where('status', $k)->count()])->all();

        $stats = [
            ['n' => $counts['all'], 'label' => 'Total leads', 'url' => route('admin.leads.index'), 'tone' => 'ember'],
            ['n' => $counts['new'], 'label' => 'New leads', 'url' => route('admin.leads.index', ['status' => 'new']), 'tone' => 'umber'],
            ['n' => Lead::whereDate('created_at', '>=', now()->subDays(6)->toDateString())->count(), 'label' => 'Last 7 days', 'url' => route('admin.leads.index', ['from' => now()->subDays(6)->toDateString()]), 'tone' => 'bronze'],
        ];

        return view('admin.leads.index', [
            'leads' => $leads,
            'counts' => $counts,
            'stats' => $stats,
            'mailReady' => Mailer::configured(),
            'filters' => $request->only('q', 'status', 'type', 'from', 'to'),
        ]);
    }

    public function show(Lead $lead): View
    {
        if ($lead->status === 'new') {
            $lead->update(['status' => 'in_progress']);
        }

        return view('admin.leads.show', [
            'lead' => $lead,
            'mailReady' => Mailer::configured(),
            'prev' => Lead::where('id', '>', $lead->id)->orderBy('id')->value('id'),
            'next' => Lead::where('id', '<', $lead->id)->orderByDesc('id')->value('id'),
        ]);
    }

    public function update(Request $request, Lead $lead): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(array_keys(Lead::STATUSES))],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);
        $lead->update($data);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'status' => $lead->status, 'label' => Lead::STATUSES[$lead->status]]);
        }

        return back()->with('ok', 'Lead updated.');
    }

    public function reply(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:10000'],
        ]);

        if (! $lead->email) {
            return back()->withErrors(['body' => 'This lead has no email address. Call or WhatsApp them instead.']);
        }
        if (! Mailer::configured()) {
            return back()->withErrors(['body' => 'Email is not set up yet. Add your SMTP details under Email & SMTP first.'])->withInput();
        }

        try {
            // The typed message goes inside the branded "Reply to lead" layout.
            $body = str_replace("\r\n", "\n", $data['body']);
            Mailer::deliver($lead->email, Mailer::render('lead_reply', $lead, null, null, $body, $data['subject']), null, 'lead_reply', $lead);
        } catch (\Throwable $e) {
            return back()->withErrors(['body' => 'The email could not be sent: ' . $e->getMessage()])->withInput();
        }

        $replies = $lead->replies ?? [];
        $replies[] = ['at' => now()->toDateTimeString(), 'by' => $request->user()->name, 'subject' => $data['subject'], 'body' => $data['body']];
        $lead->update(['replies' => $replies, 'status' => 'replied']);

        return back()->with('ok', 'Reply sent to ' . $lead->email . '.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('ok', 'Lead deleted.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
            'action' => ['required', Rule::in(array_merge(['delete'], array_keys(Lead::STATUSES)))],
        ]);

        $q = Lead::whereIn('id', $data['ids']);
        $n = $q->count();
        $data['action'] === 'delete' ? $q->delete() : $q->update(['status' => $data['action']]);
        Audit::record($data['action'] === 'delete' ? 'deleted' : 'updated', 'Lead', 'leads', ($data['action'] === 'delete' ? 'Deleted ' : 'Marked ' . strtolower(Lead::STATUSES[$data['action']]) . ': ') . $n . ' ' . str('lead')->plural($n), ['ids' => implode(', ', $data['ids'])]);

        return back()->with('ok', $n . ' ' . str('lead')->plural($n) . ($data['action'] === 'delete' ? ' deleted.' : ' marked ' . strtolower(Lead::STATUSES[$data['action']]) . '.'));
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->filtered($request)->latest()->get();
        Audit::record('exported', 'Lead', 'leads', 'Exported ' . $rows->count() . ' leads to CSV', array_filter($request->only('q', 'status', 'type', 'from', 'to')));

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, self::CSV_COLUMNS);
            foreach ($rows as $l) {
                fputcsv($out, array_map(fn ($c) => (string) $l->{$c}, self::CSV_COLUMNS));
            }
            fclose($out);
        }, 'hometech-leads-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:5120']]);

        $fh = fopen($request->file('file')->getRealPath(), 'r');
        $head = fgetcsv($fh);
        if (! $head) {
            return back()->withErrors(['file' => 'The CSV file is empty.']);
        }
        $head = array_map(fn ($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $head);
        if (! in_array('name', $head, true)) {
            return back()->withErrors(['file' => 'The CSV needs at least a "name" column (export a file first to see the format).']);
        }

        $allowed = array_diff(self::CSV_COLUMNS, ['id']);
        $n = 0;
        while (($row = fgetcsv($fh)) !== false) {
            $rec = array_intersect_key(array_combine($head, array_pad(array_slice($row, 0, count($head)), count($head), '')), array_flip($allowed));
            if (trim($rec['name'] ?? '') === '') {
                continue;
            }
            $rec['status'] = array_key_exists($rec['status'] ?? '', Lead::STATUSES) ? $rec['status'] : 'new';
            $rec['type'] = array_key_exists($rec['type'] ?? '', Lead::TYPES) ? $rec['type'] : 'buyer';
            $created = null;
            if (! empty($rec['created_at'])) {
                try {
                    $created = Carbon::parse($rec['created_at']);
                } catch (\Throwable) {
                    $created = null;
                }
            }
            unset($rec['created_at']);
            $rec = array_map(fn ($v) => $v === '' ? null : $v, $rec);
            $rec['status'] ??= 'new';
            $rec['type'] ??= 'buyer';
            $lead = new Lead($rec);
            if ($created) {
                $lead->created_at = $created;
            }
            $lead->save();
            $n++;
        }
        fclose($fh);
        Audit::record('imported', 'Lead', 'leads', 'Imported ' . $n . ' leads from CSV', ['file' => $request->file('file')->getClientOriginalName()]);

        return back()->with('ok', $n . ' ' . str('lead')->plural($n) . ' imported.');
    }

    private function filtered(Request $request)
    {
        return Lead::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->string('q') . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)->orWhere('residence', 'like', $term)->orWhere('land_location', 'like', $term));
            })
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')));
    }
}
