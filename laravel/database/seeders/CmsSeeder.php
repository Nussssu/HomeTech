<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Neighbourhood;
use App\Models\Page;
use App\Models\Residence;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Installs the CMS content from the original hand-written site.
 *   php artisan db:seed --class=CmsSeeder            first install (keeps existing content)
 *   CMS_RESEED=1 php artisan db:seed --class=CmsSeeder  overwrite pages/settings with the originals
 */
class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $force = (bool) env('CMS_RESEED', false);

        DB::transaction(function () use ($force) {
            if (! env('CMS_ONLY')) {
                $this->settings($force);
                $this->residences($force);
            }
            $this->pages($force);
            $this->media();
        });

        $this->admin();
    }

    private function settings(bool $force): void
    {
        foreach (require __DIR__ . '/content/_settings.php' as $group => $value) {
            if ($force || ! Setting::find($group)) {
                Setting::put($group, $value);
            }
        }
    }

    private function residences(bool $force): void
    {
        if (! $force && Residence::exists()) {
            return;
        }
        if ($force) {
            Neighbourhood::query()->delete();
            Residence::query()->delete();
        }

        $data = require __DIR__ . '/content/_residences.php';
        $i = 0;
        foreach ($data['residences'] as $slug => $r) {
            Residence::create([
                'slug' => $slug,
                'name' => $r['name'], 'area' => $r['area'], 'location' => $r['location'],
                'status' => $r['status'], 'order' => $r['order'], 'image' => $r['image'],
                'tagline' => $r['tagline'], 'summary' => $r['summary'],
                'facts' => collect($r['facts'])->map(fn ($v, $k) => ['label' => $k, 'value' => $v])->values()->all(),
                'units' => $r['units'],
                'features' => array_map(fn ($f) => ['text' => $f], $r['features']),
                'gallery' => array_map(fn ($g) => ['image' => $g], $r['gallery']),
                'nearby' => array_map(fn ($n) => ['place' => $n[0], 'time' => $n[1]], $r['nearby']),
                'is_published' => true,
                'sort' => $i++,
            ]);
        }

        foreach ($data['addresses'] as $j => $a) {
            Neighbourhood::create([
                'name' => $a['name'], 'info' => $a['info'], 'image' => $a['img'],
                'residence_id' => $a['slug'] ? Residence::where('slug', $a['slug'])->value('id') : null,
                'is_published' => true, 'sort' => $j,
            ]);
        }
    }

    private function pages(bool $force): void
    {
        foreach (glob(__DIR__ . '/content/*.php') as $file) {
            if (str_starts_with(basename($file), '_')) {
                continue;
            }
            $def = require $file;
            // CMS_ONLY=about,contact limits a reseed to those pages.
            $only = array_filter(explode(',', (string) env('CMS_ONLY', '')));
            if ($only && ! in_array($def['key'], $only, true)) {
                continue;
            }
            $page = Page::where('key', $def['key'])->first();
            if ($page && ! $force) {
                continue;
            }

            $page ??= new Page(['key' => $def['key']]);
            $page->fill([
                'title' => $def['title'],
                'slug' => $def['slug'],
                'template' => $def['template'] ?? 'page',
                'is_system' => $def['is_system'] ?? false,
                'is_published' => true,
                'meta_title' => $def['meta_title'] ?? null,
                'meta_description' => $def['meta_description'] ?? null,
                'og_image' => $def['og_image'] ?? null,
                'enquire_href' => $def['enquire_href'] ?? null,
                'sort' => $def['sort'] ?? 0,
            ])->save();

            $page->sections()->delete();
            foreach ($def['sections'] as $k => $s) {
                $page->sections()->create([
                    'type' => $s['type'],
                    'label' => $s['label'] ?? null,
                    'data' => $s['data'],
                    'is_visible' => $s['is_visible'] ?? true,
                    'sort' => $k,
                ]);
            }
        }
    }

    /** Register every image the site already ships with in the media library. */
    private function media(): void
    {
        $cats = [
            'tower' => 'residences', 'hero' => 'architecture', 'corinthian' => 'architecture', 'ionic' => 'architecture',
            'pediment' => 'architecture', 'dhaka' => 'architecture', 'grand' => 'interiors', 'living' => 'interiors',
            'kitchen' => 'interiors', 'bath' => 'interiors', 'staircase' => 'interiors', 'marble' => 'interiors',
            'rooftop' => 'residences', 'landowners' => 'interiors', 'preloader' => 'branding',
        ];

        $files = array_merge(glob(public_path('assets/img/*')) ?: [], glob(public_path('assets/logo/*')) ?: []);
        foreach ($files as $abs) {
            $rel = str_replace('\\', '/', substr($abs, strlen(public_path()) + 1));
            if (Media::where('path', $rel)->exists()) {
                continue;
            }
            $name = basename($abs);
            $first = Str::before($name, '-');
            $mime = mime_content_type($abs) ?: 'application/octet-stream';
            if (str_ends_with($name, '.svg')) {
                $mime = 'image/svg+xml';
            }
            $dims = @getimagesize($abs) ?: [null, null];

            Media::create([
                'path' => $rel,
                'name' => $name,
                'mime' => $mime,
                'size' => filesize($abs),
                'width' => $dims[0], 'height' => $dims[1],
                'alt' => Str::headline(pathinfo($name, PATHINFO_FILENAME)),
                'category' => str_starts_with($rel, 'assets/logo/') ? 'branding' : ($cats[$first] ?? 'other'),
            ]);
        }
    }

    private function admin(): void
    {
        if (User::where('role', 'super_admin')->exists()) {
            return;
        }

        $email = env('CMS_ADMIN_EMAIL', 'admin@hometechbd.com');
        $password = env('CMS_ADMIN_PASSWORD') ?: Str::password(14, symbols: false);

        User::updateOrCreate(['email' => $email], [
            'name' => 'HOME TECH Admin',
            'password' => $password,
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->command?->info("Admin account: {$email}  /  password: {$password}");
    }
}
