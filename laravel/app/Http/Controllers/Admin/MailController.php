<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\Setting;
use App\Support\Mailer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class MailController extends Controller
{
    /* ---------- SMTP settings ---------- */

    public function edit(): View
    {
        $m = Setting::get('mail', []);

        return view('admin.mail.edit', ['m' => $m, 'hasPassword' => ! empty($m['password'])]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'host' => ['nullable', 'string', 'max:190'],
            'port' => ['nullable', 'integer', 'between:1,65535'],
            'encryption' => ['nullable', 'in:tls,ssl,none'],
            'username' => ['nullable', 'string', 'max:190'],
            'password' => ['nullable', 'string', 'max:190'],
            'from_address' => ['nullable', 'email', 'max:190'],
            'from_name' => ['nullable', 'string', 'max:190'],
            'notify_to' => ['nullable', 'string', 'max:500'],
        ]);

        $old = Setting::get('mail', []);
        $data['enabled'] = $request->boolean('enabled');
        $data['notify_leads'] = $request->boolean('notify_leads');
        // Keep the saved password unless a new one is typed (it is stored encrypted).
        $data['password'] = filled($data['password'] ?? null) ? Crypt::encryptString($data['password']) : ($request->boolean('clear_password') ? '' : ($old['password'] ?? ''));

        if ($data['enabled'] && (empty($data['host']) || empty($data['from_address']))) {
            return back()->withErrors(['host' => 'To switch email on, fill in at least the SMTP host and the From address.'])->withInput();
        }

        Setting::put('mail', $data);

        return back()->with('ok', 'Email settings saved.');
    }

    public function test(Request $request): RedirectResponse
    {
        $to = $request->validate(['to' => ['required', 'email']])['to'];
        if (! Mailer::configured()) {
            return back()->withErrors(['to' => 'Switch email on and save your SMTP details first.']);
        }

        try {
            Mailer::deliver($to, Mailer::render('test'), null, 'test');
        } catch (\Throwable $e) {
            return back()->withErrors(['to' => 'Sending failed: ' . $e->getMessage()]);
        }

        return back()->with('ok', 'Test email sent to ' . $to . '.');
    }

    /* ---------- Email templates ---------- */

    public function templates(): View
    {
        $tpls = [];
        foreach (array_keys(Mailer::TEMPLATE_NAMES) as $k) {
            $tpls[$k] = Mailer::template($k);
        }
        $m = Setting::get('mail', []);

        return view('admin.mail.templates', [
            'tpls' => $tpls,
            'design' => Mailer::design(),
            'sendTo' => trim(explode(',', (string) ($m['notify_to'] ?? ''))[0]) ?: ($m['from_address'] ?? auth()->user()->email),
        ]);
    }

    public function updateTemplates(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (array_keys(Mailer::TEMPLATE_NAMES) as $k) {
            $rules["t.$k.subject"] = ['required', 'string', 'max:200'];
        }
        $request->validate($rules, [], ['t.*.subject' => 'subject']);

        $save = [];
        foreach (array_keys(Mailer::TEMPLATE_NAMES) as $k) {
            $save[$k] = Mailer::sanitizeTemplate($k, (array) $request->input("t.$k", []));
        }
        Setting::put('mail_templates', $save);
        // The design card is no longer on this screen: keep the saved design unless it is sent.
        if ($request->has('design')) {
            Setting::put('mail_design', Mailer::sanitizeDesign((array) $request->input('design', [])));
        }

        return back()->with('ok', 'Email templates saved.');
    }

    /** Render one template (as currently typed, unsaved) with a sample enquiry. */
    public function preview(Request $request): JsonResponse
    {
        [$key, $mail] = $this->previewMail($request);
        $m = Setting::get('mail', []);
        $lead = Mailer::sampleLead();
        $to = match ($key) {
            'lead_alert' => (string) ($m['notify_to'] ?? ''),
            'test' => (string) ($m['from_address'] ?? ''),
            default => (string) $lead->email,
        };

        return response()->json([
            'name' => Mailer::TEMPLATE_NAMES[$key],
            'subject' => $mail['subject'],
            'html' => $mail['html'],
            'from' => trim((($m['from_name'] ?? '') ?: cms('brand.site_name', '')) . ' <' . ($m['from_address'] ?? '') . '>'),
            'to' => $to ?: '—',
            'date' => now()->format('M j, Y, g:i A'),
        ]);
    }

    /** Send the previewed template (sample enquiry) to an address typed in the preview. */
    public function sendPreview(Request $request): JsonResponse
    {
        $to = $request->validate(['send_to' => ['required', 'email']], ['send_to.required' => 'Type an email address to send the preview to.'])['send_to'];
        if (! Mailer::configured()) {
            return response()->json(['message' => 'Switch email on and save your SMTP details first.'], 422);
        }

        [, $mail] = $this->previewMail($request);
        $mail['subject'] = '[Preview] ' . $mail['subject'];
        try {
            Mailer::deliver($to, $mail, null, 'preview');
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Sending failed: ' . $e->getMessage()], 422);
        }

        return response()->json(['ok' => true, 'message' => 'Preview sent to ' . $to . '.']);
    }

    private function previewMail(Request $request): array
    {
        $key = $request->validate(['key' => ['required', 'in:' . implode(',', array_keys(Mailer::TEMPLATE_NAMES))]])['key'];
        $tpl = array_replace(Mailer::template($key), Mailer::sanitizeTemplate($key, (array) $request->input("t.$key", [])));
        $design = array_replace(Mailer::design(), array_filter(Mailer::sanitizeDesign((array) $request->input('design', [])), fn ($v) => $v !== '' && $v !== null));

        return [$key, Mailer::render($key, Mailer::sampleLead(), $tpl, $design, null, null, true)];
    }

    /* ---------- Email logs ---------- */

    public function logs(Request $request): View
    {
        $logs = EmailLog::with(['lead', 'user'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('template'), fn ($q) => $q->where('template', $request->template))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('to', 'like', '%' . $request->q . '%')->orWhere('subject', 'like', '%' . $request->q . '%')))
            ->latest('id')->paginate(25)->withQueryString();

        return view('admin.mail.logs', [
            'logs' => $logs,
            'filters' => $request->only('status', 'template', 'q'),
            'counts' => [
                'all' => EmailLog::count(),
                'sent' => EmailLog::where('status', 'sent')->count(),
                'failed' => EmailLog::where('status', 'failed')->count(),
            ],
        ]);
    }

    public function clearLogs(): RedirectResponse
    {
        EmailLog::query()->delete();

        return back()->with('ok', 'Email logs cleared.');
    }
}
