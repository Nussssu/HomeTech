<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Support\Mailer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EnquiryController extends Controller
{
    /**
     * Receive an enquiry from any site form (buyer, landowner, NRB, general)
     * and store it in the admin Leads inbox; notify the team by email if SMTP is set up.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'type' => ['nullable', 'in:buyer,landowner,general'],
            'name' => ['required', 'string', 'max:120'],
            'cc' => ['nullable', 'string', 'max:6'],
            'phone' => ['required', 'string', 'regex:/^[0-9\s\-\+\(\)]{7,20}$/'],
            'email' => ['nullable', 'email', 'max:160'],
            'residence' => ['nullable', 'string', 'max:120'],
            'land_location' => ['nullable', 'string', 'max:160'],
            'land_size' => ['nullable', 'string', 'max:60'],
            'road_width' => ['nullable', 'string', 'max:60'],
            'pref' => ['nullable', 'in:call,whatsapp,email'],
            'message' => ['nullable', 'string', 'max:2000'],
            'source' => ['nullable', 'string', 'max:255'],
        ]);

        $source = $data['source'] ?? null;
        if (! $source && ($ref = $request->headers->get('referer'))) {
            $source = parse_url($ref, PHP_URL_PATH) ?: '/';
        }

        $lead = Lead::create([
            'type' => $data['type'] ?? 'buyer',
            'source' => $source,
            'status' => 'new',
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 250),
        ] + collect($data)->except(['type', 'source'])->all());

        try {
            Mailer::notifyNewLead($lead);
        } catch (\Throwable $e) {
            Log::warning('Lead notification failed: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('enquiry_sent', true);
    }
}
