<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Undo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Ctrl+Z in the admin panel: take back the latest saved change. */
class UndoController extends Controller
{
    public function __invoke(Request $request): JsonResponse|RedirectResponse
    {
        $label = Undo::undo();
        $msg = $label ? 'Undone: ' . $label : 'Nothing to undo.';

        return $request->expectsJson()
            ? response()->json(['ok' => (bool) $label, 'message' => $msg, 'next' => Undo::latestLabel()])
            : back()->with('ok', $msg);
    }
}
