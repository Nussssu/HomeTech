<?php

namespace App\Http\Controllers\Admin;

use App\Cms\Widgets;
use App\Http\Controllers\Controller;
use App\Models\Neighbourhood;
use App\Models\Residence;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

    public function index(): View
    {
        return view('admin.neighbourhoods.index', [
            'items' => Neighbourhood::with('residence')->orderBy('sort')->orderBy('id')->get(),
        ]);
    }

    /** "New neighbourhood" opens as a pop-up on the list. */
    public function create(): RedirectResponse
    {
        return redirect()->route('admin.neighbourhoods.index')->withInput(['_modal' => 'nb-new']);
    }

    public function store(Request $request): RedirectResponse
    {
        $n = new Neighbourhood(['sort' => (Neighbourhood::max('sort') ?? -1) + 1]);
        $this->save($request, $n);

        return redirect()->route('admin.neighbourhoods.index')->with('ok', $n->name . ' added.');
    }

    /** Editing opens as a pop-up on the list. */
    public function edit(Neighbourhood $neighbourhood): RedirectResponse
    {
        return redirect()->route('admin.neighbourhoods.index')->withInput(['_modal' => 'nb-' . $neighbourhood->id]);
    }

    public function update(Request $request, Neighbourhood $neighbourhood): RedirectResponse
    {
        $this->save($request, $neighbourhood);

        return redirect()->route('admin.neighbourhoods.index')->with('ok', $neighbourhood->name . ' saved.');
    }

    public function destroy(Neighbourhood $neighbourhood): RedirectResponse
    {
        $neighbourhood->delete();

        return back()->with('ok', $neighbourhood->name . ' deleted.');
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
