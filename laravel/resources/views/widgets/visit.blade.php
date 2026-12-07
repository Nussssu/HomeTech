@php
  $dark = ($d['background'] ?? '') === 'bg-obsidian';
  $c = cms('contact', []);
  $buttons = '';
  foreach ($d['buttons'] ?? [] as $b) {
      if (trim($b['label'] ?? '') === '') continue;
      $href = cms_url($b['url'] ?? '#');
      $ext = str_starts_with($href, 'http') && ! str_starts_with($href, url('/')) && ! str_contains($href, 'wa.me');
      $buttons .= '<a href="' . e($href) . '" class="btn ' . e($b['style'] ?? 'btn--light') . '"' . ($ext ? ' target="_blank" rel="noopener"' : '') . '><span>' . e($b['label']) . '</span></a>';
  }
@endphp
@include('widgets.partials.open', ['d' => $d])
  <div class="wrap visit">
    <div class="split__media archwrap" style="max-width: 480px">
      <div class="arch-frame"><div class="arch-frame__reveal" data-reveal-img>@if (($d['image_mobile'] ?? '') !== '')<picture><source media="(max-width: 960px)" srcset="{{ cms_img($d['image_mobile']) }}">@endif<img src="{{ cms_img($d['image'] ?? '') }}" alt="{{ $d['alt'] ?? '' }}" loading="lazy">@if (($d['image_mobile'] ?? '') !== '')</picture>@endif</div></div>
    </div>
    <div>
      @if (($d['eyebrow'] ?? '') !== '')<p class="eyebrow{{ $dark ? ' eyebrow--light' : '' }}">{{ $d['eyebrow'] }}</p>@endif
      <h2 class="h2{{ $dark ? ' h2--light' : '' }} reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
      @if (($d['lede'] ?? '') !== '')<p class="lede{{ $dark ? ' lede--light' : '' }}" style="margin-top: 28px">{{ $d['lede'] }}</p>@endif
      <ul class="hours">
        <li><span>{{ ($d['address_label'] ?? '') !== '' ? $d['address_label'] : 'Address' }}</span><span>{{ $c['address'] ?? '' }}, {{ $c['city'] ?? '' }}</span></li>
        @foreach ($c['hours'] ?? [] as $h)
          <li><span>{{ $h['day'] ?? '' }}</span><span>{{ $h['time'] ?? '' }}</span></li>
        @endforeach
      </ul>
      @if ($buttons !== '')
        <div class="page-hero__ctas">{!! $buttons !!}</div>
      @endif
    </div>
  </div>
</section>
