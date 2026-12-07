<?php

namespace App\Http\Controllers\Admin;

use App\Cms\Widgets;
use App\Http\Controllers\Controller;
use App\Models\Neighbourhood;
use App\Models\Residence;
use App\Models\Section;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NeighbourhoodController extends Controller
{
    public static function fields(): array
    {
        return [
            'name' => ['type' => 'text', 'label' => 'Neighbourhood', 'width' => 'half'],
            'info' => ['type' => 'text', 'label' => 'Info line', 'placeholder' => 'The Corinthian · Upcoming', 'width' => 'half'],
            'image' => ['type' => 'image', 'label' => 'Hover image', 'width' => 'half'],
            'residence_id' => ['type' => 'select', 'label' => 'Links to residence', 'options' => ['' => 'No link (coming soon)'] + Residence::orderBy('sort')->pluck('name', 'id')->all(), 'width' => 'half'],
            'is_published' => ['type' => 'toggle', 'label' => 'Shown on the website', 'default' => true],
        ];
    }

    /**
     * Neighbourhoods have no page of their own: they are managed inside the
     * "Neighbourhoods list" section of each page that shows them. The old
     * address opens that section (the home page one first).
     */
    public function index(): RedirectResponse
    {
        return redirect()->to(self::managerUrl());
    }

    /** "New neighbourhood" opens as a pop-up on the page section. */
    public function create(): RedirectResponse
    {
        return redirect()->to(self::managerUrl())->withInput(['_modal' => 'nb-new']);
    }

    public function store(Request $request): RedirectResponse
    {
        $n = new Neighbourhood(['sort' => (Neighbourhood::max('sort') ?? -1) + 1]);
        $this->save($request, $n);

        return $this->backTo($request)->with('ok', $n->name . ' added.');
    }

    /** Editing opens as a pop-up on the page section. */
    public function edit(Neighbourhood $neighbourhood): RedirectResponse
    {
        return redirect()->to(self::managerUrl())->withInput(['_modal' => 'nb-' . $neighbourhood->id]);
    }

    public function update(Request $request, Neighbourhood $neighbourhood): RedirectResponse
    {
        $this->save($request, $neighbourhood);

        return $this->backTo($request)->with('ok', $neighbourhood->name . ' saved.');
    }

    /** Section types whose admin editor manages the neighbourhoods. */
    public const SECTION_TYPES = ['home-addresses', 'residences-addresses'];

    /** The page section where neighbourhoods are managed (home page first), opened. */
    public static function managerUrl(): string
    {
        $s = Section::whereIn('type', self::SECTION_TYPES)->join('pages', 'pages.id', '=', 'sections.page_id')
            ->orderByRaw("pages.`key` = 'home' desc")->orderBy('pages.sort')->select('sections.*')->first();

        return $s ? route('admin.pages.edit', $s->page_id) . '#s' . $s->id : route('admin.pages.index');
    }

    /** Back to the page section the change was made from. */
    private function backTo(Request $request): RedirectResponse
    {
        $to = (string) $request->input('_return', '');

        return str_starts_with($to, url('/admin/')) ? redirect()->to($to) : redirect()->to(self::managerUrl());
    }

    public function duplicate(Request $request, Neighbourhood $neighbourhood): RedirectResponse
    {
        $copy = $neighbourhood->replicate();
        $copy->name = $neighbourhood->name . ' (copy)';
        $copy->is_published = false;
        $copy->sort = (Neighbourhood::max('sort') ?? 0) + 1;
        $copy->save();

        return $this->backTo($request)->with('ok', 'Neighbourhood copied as hidden.')->withInput(['_modal' => 'nb-' . $copy->id]);
    }

    public function destroy(Request $request, Neighbourhood $neighbourhood): RedirectResponse
    {
        $neighbourhood->delete();

        return $this->backTo($request)->with('ok', $neighbourhood->name . ' deleted.');
    }

    public function toggle(Request $request, Neighbourhood $neighbourhood): JsonResponse|RedirectResponse
    {
        $neighbourhood->update(['is_published' => ! $neighbourhood->is_published]);
        $msg = $neighbourhood->name . ' is now ' . ($neighbourhood->is_published ? 'shown.' : 'hidden.');

        return $request->expectsJson() ? response()->json(['ok' => true, 'on' => $neighbourhood->is_published, 'message' => $msg]) : back()->with('ok', $msg);
    }

    public function reorder(Request $request): JsonResponse
    {
        foreach ($request->validate(['ids' => ['required', 'array']])['ids'] as $i => $id) {
            Neighbourhood::whereKey($id)->update(['sort' => $i]);
        }

        return response()->json(['ok' => true, 'message' => 'Order saved.']);
    }

    private function save(Request $request, Neighbourhood $n): void
    {
        $data = Widgets::sanitize(self::fields(), (array) $request->input('data', []));
        validator($data, ['name' => ['required', 'string', 'max:120']])->validate();
        $data['residence_id'] = $data['residence_id'] ?: null;
        $n->fill($data)->save();
    }
}
