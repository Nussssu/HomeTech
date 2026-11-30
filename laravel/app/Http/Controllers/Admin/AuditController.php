<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin → Audit Logs (Super Admin only). */
class AuditController extends Controller
{
    public function index(Request $request): View
    {
        $cat = $request->input('category');
        $logs = AuditLog::query()
            ->when(isset(AuditLog::CATEGORIES[$cat]), fn ($q) => $q->where('category', $cat))
            ->when($request->filled('q'), function ($q) use ($request) {
                $t = '%' . $request->string('q') . '%';
                $q->where(fn ($w) => $w->where('description', 'like', $t)->orWhere('user_name', 'like', $t)
                    ->orWhere('module', 'like', $t)->orWhere('action', 'like', $t)->orWhere('ip', 'like', $t));
            })
            ->latest('id')->paginate(25)->withQueryString();

        return view('admin.audit.index', [
            'logs' => $logs,
            'category' => isset(AuditLog::CATEGORIES[$cat]) ? $cat : null,
            'q' => (string) $request->input('q', ''),
            'stats' => [
                ['Total events', AuditLog::count(), 'ink'],
                ['Lead activity', AuditLog::where('category', 'leads')->count(), 'ember'],
                ['System & mail', AuditLog::where('category', 'mail')->count(), 'umber'],
                ['User changes', AuditLog::where('category', 'users')->count(), 'bronze'],
            ],
        ]);
    }

    public function clear(): RedirectResponse
    {
        $n = AuditLog::count();
        AuditLog::query()->delete();

        return redirect()->route('admin.audit.index')->with('ok', $n . ' audit ' . str('event')->plural($n) . ' cleared.');
    }
}
