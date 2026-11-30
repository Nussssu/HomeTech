@php($c = cms('contact', []))
@php($defaultTitle = cms('seo.default_title', 'HOME TECH Development Ltd — Your Luxurious Royal Home'))
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', $defaultTitle)</title>
  <meta name="description" content="@yield('description', cms('seo.default_description', 'Luxury residences in Dhaka shaped by the timeless orders of classical architecture and built with modern intelligence. HOME TECH Development Ltd — Your Luxurious Royal Home.'))">
  <meta name="theme-color" content="{{ cms('seo.theme_color', '#221F1F') }}">
  <link rel="icon" type="image/svg+xml" href="{{ cms_img(cms('brand.favicon', 'assets/logo/favicon.svg')) }}">

  <!-- Open Graph -->
  <meta property="og:title" content="@yield('title', $defaultTitle)">
  <meta property="og:description" content="@yield('og_description', cms('seo.og_description', 'Classical in form. Intelligent by design. Luxury residences in Gulshan, Banani and Baridhara.'))">
  <meta property="og:image" content="{{ cms_img(trim($__env->yieldContent('og_image', cms('seo.og_image', 'hero-facade.jpg')))) }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
  @stack('head')
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=35">
  @stack('styles')
</head>
<body class="@yield('body_class')">

  @yield('preloader')

  <div class="grain" aria-hidden="true"></div>
  <div class="cursor" aria-hidden="true"><span class="cursor__label">View</span></div>

  @include('partials.header')

  <main id="top">
    @yield('content')
  </main>

  @include('partials.footer')

  @if (cms('floating.whatsapp', true))
  <!-- Floating WhatsApp (desktop) -->
  <a href="{{ $c['whatsapp'] ?? '#' }}" class="wa-float" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.7c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.7 10.7 0 1 1 16 26.7zm5.9-8c-.3-.2-1.9-1-2.2-1-.3-.1-.5-.2-.7.2l-1 1.2c-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.6-1.6-1-.9-1.6-1.9-1.8-2.2-.2-.3 0-.5.1-.7l.5-.6.3-.5c.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.8s1.2 3.2 1.4 3.5c.2.2 2.4 3.6 5.7 5 .8.4 1.4.6 1.9.7.8.3 1.5.2 2.1.1.6-.1 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.1-.3-.2-.6-.3z"/></svg>
  </a>
  @endif

  <!-- Mobile action bar -->
  <nav class="mobile-bar" aria-label="Quick actions">
    <a href="{{ $c['phone_href'] ?? '#' }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>{{ cms('floating.call_label', 'Call') }}
    </a>
    <a href="{{ $c['whatsapp'] ?? '#' }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/></svg>{{ cms('floating.whatsapp_label', 'WhatsApp') }}
    </a>
    <a href="@yield('enquire_href', cms_url(cms('header.enquire_href', '/contact')))" class="mobile-bar__primary">{{ cms('floating.enquire_label', 'Enquire') }}</a>
  </nav>

  <script src="{{ asset('assets/js/columns.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js"></script>
  @stack('scripts')
</body>
</html>
