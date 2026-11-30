@php
  $c = cms('contact', []);
  $f = cms('footer', []);
  $residences = \App\Models\Residence::forViews();
@endphp
<footer class="footer" data-header="dark">
  <div class="wrap">
    @php
      $hideTopOn = array_map(fn ($p) => trim(parse_url($p, PHP_URL_PATH) ?? $p, '/'), cms_lines($f['top_hide_on'] ?? '/the-signature'));
      $showTop = ($f['show_top'] ?? true) && ! in_array(trim(request()->path(), '/'), $hideTopOn, true);
    @endphp
    @if ($showTop)
      <div class="footer__top">
        @if (($topLogo = $f['top_logo'] ?? 'assets/logo/vertical-white.svg') !== '')
          <img src="{{ cms_img($topLogo) }}" alt="{{ cms('brand.site_name', 'HOME TECH Development Ltd') }}" class="footer__logo" width="180" height="158" loading="lazy">
        @endif
        <p class="footer__tagline">{!! cms_html($f['tagline'] ?? 'Your Luxurious<br><em>Royal Home</em>') !!}</p>
      </div>
    @endif

    <div class="footer__cols">
      <div>
        <h5>{{ $f['explore_title'] ?? 'Explore' }}</h5>
        @foreach ($f['explore_links'] ?? [] as $l)<a href="{{ cms_url($l['url'] ?? '#') }}">{{ $l['label'] ?? '' }}</a>@endforeach
      </div>
      <div>
        <h5>{{ $f['residences_title'] ?? 'Residences' }}</h5>
        @foreach ($residences as $slug => $r)
          <a href="{{ route('residences.show', $slug) }}">{{ $r['name'] }}</a>
        @endforeach
        @foreach ($f['residences_links'] ?? [] as $l)
          <a href="{{ cms_url($l['url'] ?? '#') }}">{{ $l['label'] ?? '' }}</a>
        @endforeach
      </div>
      <div>
        <h5>{{ $f['contact_title'] ?? 'Contact' }}</h5>
        <a href="{{ $c['phone_href'] ?? '#' }}">{{ $c['phone'] ?? '' }}</a>
        <a href="mailto:{{ $c['email'] ?? '' }}">{{ $c['email'] ?? '' }}</a>
        <address>{!! nl2br(e($f['address'] ?? (($c['address'] ?? '') . "\nDhaka 1212"))) !!}</address>
      </div>
      <div>
        <h5>{{ $f['follow_title'] ?? 'Follow' }}</h5>
        @foreach ($f['social'] ?? [] as $l)<a href="{{ cms_url($l['url'] ?? '#') }}" @if (str_starts_with((string) ($l['url'] ?? ''), 'http')) target="_blank" rel="noopener" @endif>{{ $l['label'] ?? '' }}</a>@endforeach
      </div>
    </div>

    <div class="footer__bottom">
      <p>{{ str_replace('{year}', date('Y'), $f['copyright'] ?? '© {year} HOME TECH Development Ltd. All rights reserved.') }}</p>
      <div>@foreach ($f['legal_links'] ?? [] as $l)<a href="{{ cms_url($l['url'] ?? '#') }}">{{ $l['label'] ?? '' }}</a>@endforeach</div>
      <a href="#top" class="footer__top-link">{{ $f['back_to_top'] ?? 'Back to top ↑' }}</a>
    </div>
  </div>
</footer>
