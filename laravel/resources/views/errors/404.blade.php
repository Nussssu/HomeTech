{{--
  404 — a standalone full-screen page (no header or footer).
  Content comes from Admin → Pages → "Page not found (404)": its visible sections
  (normally the "404 screen" section) and its SEO title/description.
  If that page is switched off or the database is unavailable, the 404 screen is
  shown with its default text, so visitors never see the framework's plain page.
--}}
@php
  $nfPage = null;
  $nfSections = collect();
  try {
      $nfPage = \App\Models\Page::where('key', 'not-found')->where('is_published', true)->first();
      $nfSections = $nfPage ? $nfPage->sections()->where('is_visible', true)->get() : collect();
  } catch (\Throwable) {
      $nfPage = null;
  }
  $safe = function (string $key, string $default) {
      try {
          return (string) cms($key, $default);
      } catch (\Throwable) {
          return $default;
      }
  };
  $nfTitle = $nfPage?->meta_title ?: 'Page not found — ' . $safe('seo.site_name', 'HOME TECH Development Ltd');
  $nfDesc = $nfPage?->meta_description ?: '';
  $nfFallback = $nfSections->isEmpty();
  try {
      $nfDefaults = \App\Cms\Widgets::defaults('not-found');
  } catch (\Throwable) {
      $nfDefaults = [];
  }
  $nfFavicon = $safe('brand.favicon', 'assets/logo/favicon.svg');
@endphp
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <meta name="theme-color" content="#141110">
  <title>{{ $nfTitle }}</title>
  @if ($nfDesc)<meta name="description" content="{{ $nfDesc }}">@endif
  <link rel="icon" type="image/svg+xml" href="{{ cms_img($nfFavicon) }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
  @if (! $nfFallback)
    {{-- Site styles, so any extra section added to the 404 page in the admin looks right --}}
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=35">
    <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}?v=12">
  @endif
  <style>html, body { margin: 0; background: #141110; } body { -webkit-font-smoothing: antialiased; }</style>
</head>
<body>
  <main>
    @if ($nfFallback)
      @include('widgets.not-found', ['d' => $nfDefaults])
    @else
      @foreach ($nfSections as $section)
        @includeIf('widgets.' . $section->type, ['d' => $section->data ?? [], 'section' => $section, 'page' => $nfPage, 'residences' => [], 'addresses' => []])
      @endforeach
    @endif
  </main>
</body>
</html>
