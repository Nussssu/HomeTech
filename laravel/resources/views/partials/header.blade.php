@php
  $c = cms('contact', []);
  $nav = cms('menu.items', []);
  $here = rtrim(request()->url(), '/');
  // A menu item is current when the page URL equals it or sits below it (e.g. /residences/aurelia).
  $isCurrent = function ($url) use ($here) {
    $u = rtrim(strtok(cms_url($url), '#'), '/');
    return $u !== '' && $u !== rtrim(url('/'), '/') && ($here === $u || str_starts_with($here . '/', $u . '/'));
  };
@endphp
<header class="header" data-theme="dark">
  <a href="{{ request()->routeIs('home') ? '#top' : route('home') }}" class="header__logo" aria-label="{{ cms('brand.site_name', 'HOME TECH Development Ltd') }} — home">
    <img class="logo-light" src="{{ cms_img(cms('brand.logo_light', 'assets/logo/horizontal-white.svg')) }}" alt="{{ cms('brand.site_name', 'HOME TECH Development Ltd') }}" width="200" height="72">
    <img class="logo-dark" src="{{ cms_img(cms('brand.logo_dark', 'assets/logo/horizontal-black.svg')) }}" alt="" width="200" height="72">
  </a>
  <nav class="header__nav" aria-label="Primary">
    @foreach ($nav as $item)
      @php($cur = $isCurrent($item['url'] ?? ''))
      <a href="{{ cms_url($item['url'] ?? '#') }}" class="link-u{{ $cur ? ' is-current' : '' }}" @if ($cur) aria-current="page" @endif>{{ $item['label'] ?? '' }}</a>
    @endforeach
  </nav>
  <div class="header__actions">
    @if (cms('header.show_phone', true))
    <a href="{{ $c['phone_href'] ?? '#' }}" class="header__phone">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
      {{ $c['phone'] ?? '' }}
    </a>
    @endif
    <a href="@yield('enquire_href', cms_url(cms('header.enquire_href', '/contact')))" class="btn btn--line btn--sm"><span>{{ cms('header.enquire_label', 'Enquire') }}</span></a>
    <button class="burger" aria-label="Open menu" aria-expanded="false" aria-controls="menu">
      <span></span><span></span>
    </button>
  </div>
</header>

<!-- Full-screen menu -->
<div class="menu" id="menu" aria-hidden="true">
  <div class="menu__media"><img src="{{ cms_img(cms('header.menu_image', 'grand-hall.jpg')) }}" alt=""></div>
  <nav class="menu__nav" aria-label="Menu">
    @foreach ($nav as $item)
      <a href="{{ cms_url($item['url'] ?? '#') }}" @class(['is-current' => $isCurrent($item['url'] ?? '')])><span>{{ $item['numeral'] ?? '' }}</span>{{ $item['label'] ?? '' }}</a>
    @endforeach
  </nav>
  <div class="menu__foot">
    <a href="{{ $c['phone_href'] ?? '#' }}">{{ $c['phone'] ?? '' }}</a>
    <a href="mailto:{{ $c['email'] ?? '' }}">{{ $c['email'] ?? '' }}</a>
  </div>
</div>
