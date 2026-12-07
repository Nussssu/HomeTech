<?php

namespace App\Http\Controllers\Admin;

use App\Cms\Widgets;
use App\Http\Controllers\Controller;
use App\Models\Residence;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResidenceController extends Controller
{
    /** Fields in the same order as the residence detail page, top to bottom (see groups()). */
    public static function fields(): array
    {
        return [
            // Residence & visibility
            'name' => ['type' => 'text', 'label' => 'Residence name', 'width' => 'half'],
            'slug' => ['type' => 'text', 'label' => 'Web address', 'help' => 'Shown as /residences/<this>. Leave empty to create it from the name.', 'width' => 'half'],
            'is_published' => ['type' => 'toggle', 'label' => 'Published on the website', 'default' => true, 'width' => 'half'],
            'is_featured' => ['type' => 'toggle', 'label' => 'Featured on the home page', 'default' => true, 'width' => 'half', 'help' => 'Shows this residence in the home page residences slider.'],
            'image' => ['type' => 'image', 'label' => 'Card image', 'width' => 'half', 'help' => 'Shown on the residence cards (Residences page, home page slider, "Next residence").'],
            // 1 · Hero
            'hero_image' => ['type' => 'image', 'label' => 'Hero image', 'width' => 'half', 'help' => 'Full-screen image at the top of this residence page. Separate from the card image.'],
            'status' => ['type' => 'select', 'label' => 'Status', 'options' => Residence::STATUSES, 'width' => 'third'],
            'tagline' => ['type' => 'text', 'label' => 'Tagline'],
            // 2 · Key facts
            'facts' => ['type' => 'repeater', 'label' => 'Key facts', 'item_label' => 'label', 'help' => 'The first three appear on the residence card. Keep a fact called "Handover" for the enquiry status line.', 'fields' => [
                'label' => ['type' => 'text', 'label' => 'Label', 'width' => 'half'],
                'value' => ['type' => 'text', 'label' => 'Value', 'width' => 'half'],
            ]],
            // 3 · Overview
            'order' => ['type' => 'select', 'label' => 'Classical order', 'options' => Residence::ORDERS, 'width' => 'third'],
            'summary' => ['type' => 'textarea', 'label' => 'Summary'],
            'features' => ['type' => 'repeater', 'label' => 'Features', 'item_label' => 'text', 'fields' => [
                'text' => ['type' => 'text', 'label' => 'Feature'],
            ]],
            // 4 · Gallery
            'gallery' => ['type' => 'repeater', 'label' => 'Gallery', 'item_label' => 'image', 'fields' => [
                'image' => ['type' => 'image', 'label' => 'Image'],
            ]],
            // 5 · Residence types
            'units' => ['type' => 'repeater', 'label' => 'Residence types (floor plans)', 'item_label' => 'type', 'fields' => [
                'type' => ['type' => 'text', 'label' => 'Type', 'width' => 'half'],
                'beds' => ['type' => 'text', 'label' => 'Beds & baths', 'width' => 'half'],
                'size' => ['type' => 'text', 'label' => 'Size', 'width' => 'half'],
                'floors' => ['type' => 'text', 'label' => 'Floors', 'width' => 'half'],
            ]],
            // 6 · Location
            'location' => ['type' => 'text', 'label' => 'Full location', 'placeholder' => 'Gulshan 2, Dhaka', 'width' => 'half', 'help' => 'Also shown in the hero.'],
            'area' => ['type' => 'text', 'label' => 'Area', 'placeholder' => 'Gulshan', 'width' => 'third'],
            'nearby' => ['type' => 'repeater', 'label' => 'Nearby places', 'item_label' => 'place', 'fields' => [
                'place' => ['type' => 'text', 'label' => 'Place', 'width' => 'half'],
                'time' => ['type' => 'text', 'label' => 'Drive time', 'width' => 'half'],
            ]],
        ];
    }

    /**
     * The edit form, one card per part of the residence detail page, in page order.
     * [title, what it is on the page, field keys]
     */
    public static function groups(): array
    {
        return [
            ['Residence', 'Name, web address, card image and where it shows.', ['name', 'slug', 'is_published', 'is_featured', 'image']],
            ['1 · Hero', 'Full-screen image at the top: name, status, location and tagline.', ['hero_image', 'status', 'tagline']],
            ['2 · Key facts', 'The row of figures under the hero.', ['facts']],
            ['3 · Overview', 'Classical order, summary and feature tags.', ['order', 'summary', 'features']],
            ['4 · Gallery', 'Horizontal image gallery.', ['gallery']],
            ['5 · Residence types', 'Floor plan cards.', ['units']],
            ['6 · Location', 'Map side: area, location and drive times to nearby places.', ['location', 'area', 'nearby']],
        ];
    }

    public function index(): View
    {
        $residences = Residence::orderBy('sort')->orderBy('id')->get();

        return view('admin.residences.index', [
            'residences' => $residences,
            'stats' => [
                'total' => $residences->count(),
                'published' => $residences->where('is_published', true)->count(),
                'ongoing' => $residences->where('status', 'Ongoing')->count(),
                'upcoming' => $residences->where('status', 'Upcoming')->count(),
                'featured' => $residences->where('is_featured', true)->where('is_published', true)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.residences.form', [
            'residence' => new Residence,
            'fields' => self::fields(),
            'groups' => self::groups(),
            'data' => array_replace(Widgets::defaultsFor(self::fields()), ['status' => 'Upcoming', 'order' => 'corinthian', 'is_published' => false, 'facts' => [['label' => 'Residences', 'value' => ''], ['label' => 'Size', 'value' => ''], ['label' => 'Storeys', 'value' => ''], ['label' => 'Handover', 'value' => '']]]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $r = new Residence;
        $this->save($request, $r);

        return redirect()->route('admin.residences.edit', $r)->with('ok', $r->name . ' created.');
    }

    public function edit(Residence $residence): View
    {
        return view('admin.residences.form', [
            'residence' => $residence,
            'fields' => self::fields(),
            'groups' => self::groups(),
            'data' => $residence->only(array_keys(self::fields())),
        ]);
    }

    public function update(Request $request, Residence $residence): RedirectResponse
    {
        $this->save($request, $residence);

        return back()->with('ok', $residence->name . ' saved. The website is updated.');
    }

    public function destroy(Residence $residence): RedirectResponse
    {
        $residence->delete();

        return redirect()->route('admin.residences.index')->with('ok', $residence->name . ' deleted.');
    }

    public function duplicate(Residence $residence): RedirectResponse
    {
        $copy = $residence->replicate();
        $copy->name = $residence->name . ' (copy)';
        $copy->slug = $this->uniqueSlug($residence->slug . '-copy');
        $copy->is_published = false;
        $copy->sort = (Residence::max('sort') ?? 0) + 1;
        $copy->save();

        return redirect()->route('admin.residences.edit', $copy)->with('ok', 'Residence copied as a draft.');
    }

    public function toggle(Request $request, Residence $residence): JsonResponse|RedirectResponse
    {
        $residence->update(['is_published' => ! $residence->is_published]);
        $msg = $residence->name . ' is now ' . ($residence->is_published ? 'published.' : 'a draft (hidden).');

        return $request->expectsJson() ? response()->json(['ok' => true, 'on' => $residence->is_published, 'message' => $msg]) : back()->with('ok', $msg);
    }

    public function feature(Request $request, Residence $residence): JsonResponse|RedirectResponse
    {
        $residence->update(['is_featured' => ! $residence->is_featured]);
        $msg = $residence->name . ($residence->is_featured ? ' is now featured on the home page.' : ' is no longer on the home page.');

        return $request->expectsJson() ? response()->json(['ok' => true, 'on' => $residence->is_featured, 'message' => $msg]) : back()->with('ok', $msg);
    }

    public function reorder(Request $request): JsonResponse
    {
        foreach ($request->validate(['ids' => ['required', 'array']])['ids'] as $i => $id) {
            Residence::whereKey($id)->update(['sort' => $i]);
        }

        return response()->json(['ok' => true, 'message' => 'Order saved.']);
    }

    private function save(Request $request, Residence $r): void
    {
        $data = Widgets::sanitize(self::fields(), (array) $request->input('data', []));
        $data['slug'] = Str::slug($data['slug'] ?: $data['name']);

        validator($data, [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'max:120', Rule::unique('residences', 'slug')->ignore($r->id)],
            'status' => ['required', Rule::in(array_keys(Residence::STATUSES))],
            'order' => ['required', Rule::in(array_keys(Residence::ORDERS))],
        ], [], ['slug' => 'web address'])->validate();

        if (! $r->exists) {
            $data['sort'] = (Residence::max('sort') ?? -1) + 1;
        }
        $r->fill($data)->save();
    }

    private function uniqueSlug(string $base): string
    {
        $slug = Str::slug($base);
        for ($i = 2; Residence::where('slug', $slug)->exists(); $i++) {
            $slug = Str::slug($base) . '-' . $i;
        }

        return $slug;
    }
}
