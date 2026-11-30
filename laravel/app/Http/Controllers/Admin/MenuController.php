<?php

namespace App\Http\Controllers\Admin;

use App\Cms\SettingsSchema;
use App\Cms\Widgets;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    /** Tab => settings group it edits. */
    private const TABS = ['header' => 'menu', 'footer' => 'footer'];

    public function edit(string $tab = 'header'): View
    {
        $group = self::TABS[$tab];
        $fields = SettingsSchema::menus()[$group];

        return view('admin.menus.edit', [
            'tab' => $tab,
            'group' => $group,
            'fields' => $fields,
            'data' => array_replace(Widgets::defaultsFor($fields), array_intersect_key(Setting::get($group, []), $fields)),
            'pages' => Page::where('template', '!=', 'residence')->orderBy('sort')->get(['title', 'slug']),
        ]);
    }

    public function update(Request $request, string $tab): RedirectResponse
    {
        $group = self::TABS[$tab];
        $fields = SettingsSchema::menus()[$group];
        $clean = Widgets::sanitize($fields, (array) $request->input($group, []));
        // Merge so other footer/header settings (titles, copyright…) are kept.
        Setting::put($group, array_replace(Setting::get($group, []), $clean));

        return back()->with('ok', ucfirst($tab) . ' menu saved. The website is updated.');
    }
}
