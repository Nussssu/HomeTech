@php
  $u = auth()->user();
  $newLeads = \App\Models\Lead::where('status', 'new')->count();
  $nav = [
    'Overview' => [
      ['admin.dashboard', 'Dashboard', 'dashboard', 'admin.dashboard'],
    ],
    'Leads' => [
      ['admin.leads.index', 'Inbox', 'inbox', 'admin.leads.*', $newLeads],
    ],
    'Content Management' => [
      ['admin.pages.index', 'Pages', 'pages', 'admin.pages.*|admin.sections.*'],
      ['admin.residences.index', 'Residences', 'building', 'admin.residences.*'],
      ['admin.media.index', 'Media Library', 'image', 'admin.media.*'],
      ['admin.menus.edit', 'Menus', 'menu', 'admin.menus.*'],
    ],
    'System & Administration' => array_values(array_filter([
      $u->isSuperAdmin() ? ['admin.users.index', 'User Management', 'users', 'admin.users.*'] : null,
      $u->isSuperAdmin() ? ['admin.mail.edit', 'Email & SMTP', 'mail', 'admin.mail.*'] : null,
      ['admin.settings.edit', 'Settings', 'settings', 'admin.settings.*'],
      $u->isSuperAdmin() ? ['admin.audit.index', 'Audit Logs', 'shield', 'admin.audit.*'] : null,
    ])),
  ];
@endphp
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="adm-undo" content="{{ \App\Support\Undo::latestLabel() }}" data-url="{{ route('admin.undo') }}">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Admin') · {{ cms('brand.site_name', 'HOME TECH') }}</title>
  <link rel="icon" type="image/svg+xml" href="{{ cms_img(cms('brand.favicon', 'assets/logo/favicon.svg')) }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}?v={{ filemtime(public_path('assets/admin/admin.css')) }}">
</head>
<body class="adm">
  <div class="adm-topbar">
    <img src="{{ asset('assets/logo/horizontal-white.svg') }}" alt="HOME TECH">
    <button type="button" data-side-open aria-label="Open menu">@include('admin.partials.icon', ['name' => 'burger'])</button>
  </div>

  <div class="adm-shell">
    <aside class="adm-side">
      <a href="{{ route('admin.dashboard') }}" class="adm-side__brand" aria-label="Dashboard">
        <img src="{{ cms_img(cms('brand.logo_light', 'assets/logo/horizontal-white.svg')) }}" alt="{{ cms('brand.site_name', 'HOME TECH') }}">
      </a>
      <nav class="adm-side__nav" aria-label="Admin">
        @foreach ($nav as $group => $links)
          @continue(! $links)
          <p class="adm-side__group">{{ $group }}</p>
          @foreach ($links as $l)
            @php($active = collect(explode('|', $l[3]))->contains(fn ($p) => request()->routeIs($p)))
            <a href="{{ route($l[0]) }}" class="adm-side__link{{ $active ? ' is-active' : '' }}" @if ($active) aria-current="page" @endif>
              @include('admin.partials.icon', ['name' => $l[2]]) {{ $l[1] }}
              @if (! empty($l[4]))<span class="adm-side__badge">{{ $l[4] }}</span>@endif
            </a>
          @endforeach
        @endforeach
      </nav>
      <div class="adm-side__foot">
        <div class="adm-side__who">
          <div><b>{{ $u->name }}</b><small>{{ $u->roleLabel() }}</small></div>
          <a href="{{ route('admin.security.edit') }}">My Security</a>
        </div>
        <div class="adm-side__btns">
          <a href="{{ route('home') }}" target="_blank" rel="noopener">View site ↗</a>
          <form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit">Log out</button></form>
        </div>
      </div>
    </aside>

    <main class="adm-main">
      @hasSection('back')
        <a href="@yield('back')" class="adm-back">← Back</a>
      @endif

      @if ($errors->any())
        <div class="alert alert--error" role="alert">
          @if ($errors->count() === 1){{ $errors->first() }}@else<ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <div class="toasts" aria-live="polite"></div>
  @if (session('ok'))<span hidden data-flash="{{ session('ok') }}" data-type="ok"></span>@endif

  @include('admin.partials.media-picker')

  {{-- Suggestions for every link field --}}
  <datalist id="cms-links">
    @foreach (\App\Models\Page::where('template', 'page')->orderBy('sort')->get(['title', 'slug']) as $lp)
      <option value="/{{ $lp->slug }}">{{ $lp->title }}</option>
    @endforeach
    <option value="/">Home</option>
    @foreach (\App\Models\Residence::orderBy('sort')->get(['name', 'slug']) as $lr)
      <option value="/residences/{{ $lr->slug }}">{{ $lr->name }}</option>
    @endforeach
    <option value="/contact#enquire">Contact form</option>
    <option value="{phone_href}">Call (phone from Settings)</option>
    <option value="{whatsapp}">WhatsApp (from Settings)</option>
    <option value="mailto:{email}">Email (from Settings)</option>
    <option value="{map}">Google Maps (from Settings)</option>
  </datalist>

  @stack('modals')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.2/Sortable.min.js"></script>
  <script src="{{ asset('assets/admin/admin.js') }}?v={{ filemtime(public_path('assets/admin/admin.js')) }}"></script>
  @stack('scripts')
</body>
</html>
