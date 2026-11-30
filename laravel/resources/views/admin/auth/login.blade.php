<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Sign in · {{ cms('brand.site_name', 'HOME TECH') }}</title>
  <link rel="icon" type="image/svg+xml" href="{{ cms_img(cms('brand.favicon', 'assets/logo/favicon.svg')) }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}?v={{ filemtime(public_path('assets/admin/admin.css')) }}">
</head>
<body class="adm">
  <div class="login">
    <div class="login__art" style="background-image: url('{{ asset('assets/img/grand-hall.jpg') }}')">
      <img class="logo" src="{{ cms_img(cms('brand.logo_light', 'assets/logo/horizontal-white.svg')) }}" alt="{{ cms('brand.site_name', 'HOME TECH') }}">
      <div>
        <p class="eyebrow" style="color: var(--travertine)">Website admin</p>
        <h2>Every word, image<br>and button, <em>in one place.</em></h2>
      </div>
    </div>
    <div class="login__form">
      <form class="login__card" method="post" action="{{ route('admin.login.attempt') }}">
        @csrf
        <p class="eyebrow">Welcome back</p>
        <h1>Sign in</h1>
        <p>Manage pages, residences, media and enquiries.</p>

        @if (session('ok'))<div class="note" style="margin-bottom: 20px">{{ session('ok') }}</div>@endif
        @if ($errors->any())<div class="alert alert--error">{{ $errors->first() }}</div>@endif

        <div class="form-grid">
          <div class="fld">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
          </div>
          <div class="fld">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
          </div>
          <div class="fld">
            <label class="switch"><input type="checkbox" name="remember" value="1" @checked(old('remember'))><span class="switch__track"></span><span>Keep me signed in</span></label>
          </div>
          <div class="fld"><button type="submit" class="btn btn--primary btn--block">Sign in</button></div>
        </div>
        <p class="muted small" style="margin-top: 26px"><a href="{{ route('home') }}" class="linkish">← Back to the website</a></p>
      </form>
    </div>
  </div>
</body>
</html>
