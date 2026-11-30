<?php

namespace App\Http\Controllers\Admin;

use App\Cms\SettingsSchema;
use App\Cms\Widgets;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(?string $group = null): View|RedirectResponse
    {
        // Page content (header, footer, forms, floating buttons) lives under Pages.
        if ($group && isset(SettingsSchema::pageParts()[$group])) {
            return redirect()->route('admin.pages.shared', $group);
        }

        $groups = SettingsSchema::siteGroups();
        $group ??= array_key_first($groups);
        abort_unless(isset($groups[$group]), 404);

        return view('admin.settings.edit', [
            'groups' => $groups,
            'group' => $group,
            'def' => $groups[$group],
            'data' => array_replace(Widgets::defaultsFor($groups[$group]['fields']), Setting::get($group, [])),
        ]);
    }

    /** Pages → Shared on every page: header, footer, enquiry forms, floating buttons. */
    public function shared(string $group): View
    {
        $parts = SettingsSchema::pageParts();
        abort_unless(isset($parts[$group]), 404);

        return view('admin.pages.shared', [
            'parts' => $parts,
            'group' => $group,
            'def' => $parts[$group],
            'data' => array_replace(Widgets::defaultsFor($parts[$group]['fields']), Setting::get($group, [])),
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        $def = SettingsSchema::groups()[$group] ?? abort(404);
        $clean = Widgets::sanitize($def['fields'], (array) $request->input('data', []));

        // Merge so keys edited on other screens (e.g. footer links under Menus) are kept.
        Setting::put($group, array_replace(Setting::get($group, []), $clean));

        return back()->with('ok', $def['label'] . ' saved. The website is updated.');
    }
}
