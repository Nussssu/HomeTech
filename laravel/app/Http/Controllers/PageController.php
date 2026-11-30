<?php

namespace App\Http\Controllers;

use App\Models\Neighbourhood;
use App\Models\Page;
use App\Models\Residence;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

/**
 * Every public page is a Page record with an ordered list of widgets (sections),
 * all editable from /admin. System pages keep their named routes.
 */
class PageController extends Controller
{
    public function home(): View
    {
        return $this->render('home');
    }

    public function about(): View
    {
        return $this->render('about');
    }

    public function residences(): View
    {
        return $this->render('residences');
    }

    public function residence(string $slug): View
    {
        $all = Residence::forViews();
        abort_unless(isset($all[$slug]), 404);

        // Next residence (wraps around) for the "next address" teaser
        $slugs = array_keys($all);
        $next = $slugs[(array_search($slug, $slugs) + 1) % count($slugs)];

        return $this->render('residence', [
            'slug' => $slug,
            'residence' => $all[$slug],
            'nextSlug' => $next,
            'next' => $all[$next],
        ]);
    }

    public function signature(): View
    {
        return $this->render('signature');
    }

    public function landowners(): View
    {
        return $this->render('landowners');
    }

    public function buyers(): View
    {
        return $this->render('buyers');
    }

    public function contact(): View
    {
        return $this->render('contact');
    }

    /** Custom pages created in the admin, served at /{slug}. */
    public function show(string $slug): View
    {
        $page = Page::where('slug', $slug)->where('is_system', false)->firstOrFail();

        return $this->renderPage($page);
    }

    private function render(string $key, array $ctx = []): View
    {
        return $this->renderPage(Page::where('key', $key)->firstOrFail(), $ctx);
    }

    private function renderPage(Page $page, array $ctx = []): View
    {
        // Hidden pages are only visible to signed-in admins (as a preview).
        abort_unless($page->is_published || Auth::check(), 404);

        $sections = $page->sections()->where('is_visible', true)->get();

        return view('cms.page', $ctx + [
            'page' => $page,
            'sections' => $sections,
            'residences' => $ctx['residences'] ?? Residence::forViews(),
            'addresses' => Neighbourhood::forViews(),
        ]);
    }
}
