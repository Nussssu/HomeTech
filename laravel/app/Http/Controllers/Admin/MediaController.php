<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Neighbourhood;
use App\Models\Residence;
use App\Models\Section;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MediaController extends Controller
{
    private const EXT = 'jpg,jpeg,png,webp,gif,svg,avif,mp4,webm,mov,pdf,doc,docx';

    public function index(Request $request): View
    {
        $items = $this->query($request)->paginate(48)->withQueryString();
        $used = $this->usedPaths();

        return view('admin.media.index', [
            'items' => $items,
            'used' => $used,
            'filters' => $request->only('q', 'category', 'kind'),
            'stats' => [
                'total' => Media::count(),
                'storage' => Media::bytes((int) Media::sum('size')),
                'images' => Media::where('mime', 'like', 'image/%')->count(),
                'used' => Media::get(['path'])->filter(fn ($m) => $this->isUsed($m->path, $used))->count(),
            ],
            'maxUpload' => $this->maxUploadLabel(),
        ]);
    }

    /** JSON list for the image picker inside widget forms. */
    public function picker(Request $request): JsonResponse
    {
        $page = $this->query($request)->paginate(36);

        return response()->json([
            'items' => collect($page->items())->map->toPicker(),
            'next' => $page->hasMorePages() ? $page->currentPage() + 1 : null,
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'max:30'],
            'files.*' => ['file', 'mimes:' . self::EXT, 'max:102400'],
            'category' => ['nullable', Rule::in(array_keys(Media::CATEGORIES))],
        ], ['files.*.mimes' => 'Only images, videos, GIFs, PDFs and Word documents can be uploaded.', 'files.*.max' => 'Each file must be under 100 MB.']);

        $dir = 'uploads/' . now()->format('Y/m');
        File::ensureDirectoryExists(public_path($dir));
        $saved = [];

        foreach ($request->file('files') as $file) {
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
            $name = $base . '.' . $ext;
            for ($i = 2; File::exists(public_path($dir . '/' . $name)); $i++) {
                $name = $base . '-' . $i . '.' . $ext;
            }

            $mime = $ext === 'svg' ? 'image/svg+xml' : ($file->getMimeType() ?: 'application/octet-stream');
            $size = $file->getSize();
            $file->move(public_path($dir), $name);
            $abs = public_path($dir . '/' . $name);
            $dims = str_starts_with($mime, 'image/') && $ext !== 'svg' ? (@getimagesize($abs) ?: [null, null]) : [null, null];

            $saved[] = Media::create([
                'path' => $dir . '/' . $name,
                'name' => $file->getClientOriginalName(),
                'mime' => $mime,
                'size' => $size,
                'width' => $dims[0], 'height' => $dims[1],
                'alt' => Str::headline($base),
                'category' => $request->input('category', 'other'),
                'uploaded_by' => $request->user()->id,
            ]);
        }

        $msg = count($saved) . ' ' . str('file')->plural(count($saved)) . ' uploaded.';
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'items' => collect($saved)->map->toPicker()]);
        }

        return back()->with('ok', $msg);
    }

    public function update(Request $request, Media $media): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'alt' => ['nullable', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(Media::CATEGORIES))],
        ]);
        $media->update($data);

        return $request->expectsJson() ? response()->json(['ok' => true, 'message' => 'Details saved.']) : back()->with('ok', 'Details saved.');
    }

    public function destroy(Request $request, Media $media): JsonResponse|RedirectResponse
    {
        if ($this->isUsed($media->path, $this->usedPaths()) && ! $request->boolean('force')) {
            $msg = 'This file is used on the website. Replace it there first, or confirm deletion.';

            return $request->expectsJson() ? response()->json(['ok' => false, 'in_use' => true, 'message' => $msg], 409) : back()->withErrors(['media' => $msg]);
        }

        // Files shipped with the site design (assets/…) are only removed from the library, never from disk.
        if (str_starts_with($media->path, 'uploads/')) {
            File::delete(public_path($media->path));
        }
        $media->delete();

        return $request->expectsJson() ? response()->json(['ok' => true, 'message' => 'File deleted.']) : back()->with('ok', 'File deleted.');
    }

    private function query(Request $request)
    {
        return Media::query()
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', '%' . $request->q . '%')->orWhere('alt', 'like', '%' . $request->q . '%')))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->input('kind') === 'image', fn ($q) => $q->where('mime', 'like', 'image/%'))
            ->when($request->input('kind') === 'video', fn ($q) => $q->where('mime', 'like', 'video/%'))
            ->when($request->input('kind') === 'document', fn ($q) => $q->where('mime', 'not like', 'image/%')->where('mime', 'not like', 'video/%'))
            ->latest('id');
    }

    /** Every file path referenced anywhere in the site content, as one searchable string. */
    private function usedPaths(): string
    {
        $blob = Section::pluck('data')->map(fn ($d) => json_encode($d, JSON_UNESCAPED_SLASHES))->implode("\n");
        $blob .= "\n" . Residence::get(['image', 'gallery'])->map(fn ($r) => $r->image . json_encode($r->gallery, JSON_UNESCAPED_SLASHES))->implode("\n");
        $blob .= "\n" . Neighbourhood::pluck('image')->implode("\n");
        $blob .= "\n" . Setting::pluck('value')->map(fn ($v) => json_encode($v, JSON_UNESCAPED_SLASHES))->implode("\n");
        $blob .= "\n" . \App\Models\Page::pluck('og_image')->implode("\n");

        return $blob;
    }

    private function isUsed(string $path, string $blob): bool
    {
        $short = str_starts_with($path, 'assets/img/') ? substr($path, 11) : null;

        return str_contains($blob, $path) || ($short !== null && preg_match('/(^|["\n])' . preg_quote($short, '/') . '(["\n]|$)/', $blob));
    }

    private function maxUploadLabel(): string
    {
        $toBytes = function ($v) {
            $v = trim((string) $v);
            $n = (int) $v;

            return match (strtolower(substr($v, -1))) {
                'g' => $n * 1024 ** 3, 'm' => $n * 1024 ** 2, 'k' => $n * 1024, default => $n,
            };
        };

        return Media::bytes(min($toBytes(ini_get('upload_max_filesize')), $toBytes(ini_get('post_max_size'))));
    }
}
