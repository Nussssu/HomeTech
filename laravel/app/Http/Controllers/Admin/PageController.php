<?php

namespace App\Http\Controllers\Admin;

use App\Cms\Widgets;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    /** URL paths a custom page can never take. */
    private const RESERVED = ['admin', 'up', 'enquiry', 'storage', 'assets', 'uploads', 'about', 'residences', 'the-signature', 'landowners', 'buyers', 'contact'];

    public function index(): View
    {
        $pages = Page::withCount('sections')->with('editor')->orderBy('sort')->orderBy('id')->get();
        $last = Page::with('editor')->latest('updated_at')->first();

        return view('admin.pages.index', [
            'pages' => $pages,
            'last' => $last,
            'stats' => [
                'total' => $pages->count(),
                'published' => $pages->where('is_published', true)->count(),
                'hidden' => $pages->where('is_published', false)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120'],
        ]);

        $slug = $this->cleanSlug($data['slug'] ?: $data['title']);
        $request->merge(['slug' => $slug]);
        $request->validate(['slug' => ['required', Rule::notIn(self::RESERVED), 'unique:pages,slug']], ['slug.not_in' => 'That address is used by the site already.']);

        $page = Page::create([
            'key' => 'page-' . $slug,
            'title' => $data['title'],
            'slug' => $slug,
            'template' => 'page',
            'is_system' => false,
            'is_published' => false,
            'sort' => (Page::max('sort') ?? 0) + 1,
            'updated_by' => $request->user()->id,
        ]);

        // Start every new page with a hero so it looks like the rest of the site.
        $hero = Widgets::defaults('page-hero');
        $hero['lines'] = [['text' => e($data['title'])]];
        $hero['crumb'] = $data['title'];
        $hero['image'] = 'hero-stone-colonnade.jpg';
        $page->sections()->create(['type' => 'page-hero', 'label' => 'Hero', 'data' => $hero, 'sort' => 0]);

        return redirect()->route('admin.pages.edit', $page)->with('ok', 'Page created. It stays hidden until you switch it on.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page->load('sections'),
            'library' => Widgets::forTemplate($page->template),
        ]);
    }

    public function update(Request $request, Page $page): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120'],
            'meta_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'enquire_href' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        if (! $page->is_system) {
            $slug = $this->cleanSlug($data['slug'] ?: $data['title']);
            $request->merge(['slug' => $slug]);
            $request->validate(['slug' => ['required', Rule::notIn(self::RESERVED), Rule::unique('pages', 'slug')->ignore($page->id)]], ['slug.not_in' => 'That address is used by the site already.']);
            $data['slug'] = $slug;
        } else {
            unset($data['slug']);
        }

        $data['is_published'] = $page->key === 'home' ? true : $request->boolean('is_published');
        $page->update($data + ['updated_by' => $request->user()->id]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('ok', 'Page settings saved.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->is_system) {
            return back()->withErrors(['page' => 'Built-in pages cannot be deleted. Switch them off instead.']);
        }
        $page->delete();

        return redirect()->route('admin.pages.index')->with('ok', '“' . $page->title . '” deleted.');
    }

    public function duplicate(Request $request, Page $page): RedirectResponse
    {
        if ($page->template !== 'page') {
            return back()->withErrors(['page' => 'The ' . strtolower(Page::TEMPLATES[$page->template]) . ' layout cannot be copied. Copy one of its widgets into another page instead.']);
        }

        $base = $this->cleanSlug($page->slug . '-copy');
        $slug = $base;
        for ($i = 2; Page::where('slug', $slug)->exists(); $i++) {
            $slug = $base . '-' . $i;
        }

        $copy = $page->replicate(['key', 'slug', 'is_system', 'is_published']);
        $copy->fill([
            'key' => 'page-' . $slug, 'slug' => $slug, 'title' => $page->title . ' (copy)',
            'is_system' => false, 'is_published' => false,
            'sort' => (Page::max('sort') ?? 0) + 1, 'updated_by' => $request->user()->id,
        ])->save();

        foreach ($page->sections as $s) {
            $copy->sections()->create($s->only(['type', 'label', 'data', 'is_visible', 'sort']));
        }

        return redirect()->route('admin.pages.edit', $copy)->with('ok', 'Page copied. The copy is hidden until you switch it on.');
    }

    public function toggle(Request $request, Page $page): JsonResponse|RedirectResponse
    {
        if ($page->key === 'home') {
            $msg = 'The home page is always live.';

            return $request->expectsJson() ? response()->json(['ok' => false, 'message' => $msg, 'on' => true], 422) : back()->withErrors(['page' => $msg]);
        }

        $page->update(['is_published' => ! $page->is_published, 'updated_by' => $request->user()->id]);
        $msg = '“' . $page->title . '” is now ' . ($page->is_published ? 'live.' : 'hidden.');

        return $request->expectsJson() ? response()->json(['ok' => true, 'on' => $page->is_published, 'message' => $msg]) : back()->with('ok', $msg);
    }

    private function cleanSlug(string $s): string
    {
        return trim(implode('/', array_filter(array_map(fn ($p) => Str::slug($p), explode('/', strtolower($s))))), '/');
    }
}
