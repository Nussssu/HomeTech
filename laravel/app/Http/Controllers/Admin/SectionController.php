<?php

namespace App\Http\Controllers\Admin;

use App\Cms\Widgets;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Section;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function store(Request $request, Page $page): RedirectResponse
    {
        $type = $request->validate(['type' => ['required', 'string']])['type'];
        $def = Widgets::forTemplate($page->template)[$type] ?? null;
        abort_unless($def, 422, 'This section cannot be used on this page.');

        $after = $request->integer('after', -1);
        $sort = $after >= 0 ? $after + 1 : ($page->sections()->max('sort') ?? -1) + 1;
        $page->sections()->where('sort', '>=', $sort)->increment('sort');

        $section = $page->sections()->create([
            'type' => $type,
            'label' => $def['label'],
            'data' => Widgets::defaults($type),
            'sort' => $sort,
        ]);
        $this->touchPage($page, $request);

        return redirect()->to(route('admin.pages.edit', $page) . '#s' . $section->id)->with('ok', $def['label'] . ' added. Fill it in and save.');
    }

    public function edit(Section $section): RedirectResponse
    {
        // Sections are edited inline on their page.
        return redirect()->to(route('admin.pages.edit', $section->page_id) . '#s' . $section->id);
    }

    public function update(Request $request, Section $section): JsonResponse|RedirectResponse
    {
        $def = Widgets::get($section->type);
        abort_unless($def, 404);

        $request->validate(['label' => ['nullable', 'string', 'max:120']]);
        $section->update([
            'label' => $request->input('label') ?: $def['label'],
            'data' => Widgets::sanitize($def['fields'], (array) $request->input('data', [])),
            // The inline editor has no visibility field (the switch on the card saves it), so keep it unless sent.
            'is_visible' => $request->has('is_visible') ? $request->boolean('is_visible') : $section->is_visible,
        ]);
        $this->touchPage($section->page, $request);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('ok', 'Section saved. The live page is updated.');
    }

    public function destroy(Request $request, Section $section): RedirectResponse
    {
        $page = $section->page;
        $section->delete();
        $this->touchPage($page, $request);

        return redirect()->route('admin.pages.edit', $page)->with('ok', 'Section removed.');
    }

    public function duplicate(Request $request, Section $section): RedirectResponse
    {
        $section->page->sections()->where('sort', '>', $section->sort)->increment('sort');
        $copy = $section->replicate();
        $copy->label = ($section->label ?: 'Section') . ' (copy)';
        $copy->sort = $section->sort + 1;
        $copy->save();
        $this->touchPage($section->page, $request);

        return back()->with('ok', 'Section copied below the original.');
    }

    public function toggle(Request $request, Section $section): JsonResponse|RedirectResponse
    {
        $section->update(['is_visible' => ! $section->is_visible]);
        $this->touchPage($section->page, $request);
        $msg = ($section->label ?: 'Section') . ' is now ' . ($section->is_visible ? 'shown.' : 'hidden.');

        return $request->expectsJson() ? response()->json(['ok' => true, 'on' => $section->is_visible, 'message' => $msg]) : back()->with('ok', $msg);
    }

    public function reorder(Request $request, Page $page): JsonResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach ($ids as $i => $id) {
            $page->sections()->whereKey($id)->update(['sort' => $i]);
        }
        $this->touchPage($page, $request);

        return response()->json(['ok' => true, 'message' => 'Order saved.']);
    }

    private function touchPage(Page $page, Request $request): void
    {
        $page->forceFill(['updated_by' => $request->user()->id])->touch();
    }
}
