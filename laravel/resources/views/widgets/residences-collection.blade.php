@php($factsCount = (int) (($d['facts_count'] ?? '') !== '' ? $d['facts_count'] : 3))
<section class="res-index" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="dark">
  <div class="res-index__pin">
  <div class="wrap">
    <div class="res-index__head" @if (($d['head_anchor'] ?? '') !== '') id="{{ $d['head_anchor'] }}" @endif>
      <div>
        <p class="eyebrow eyebrow--light">{{ $d['eyebrow'] ?? '' }}</p>
        <h2 class="h2 h2--light reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
      </div>
    </div>
  </div>

    <div class="res-index__rail">
    <div class="res-grid">
      @foreach ($residences as $slug => $r)
        <article class="res-card" data-cursor="View" data-status="{{ strtolower($r['status']) }}">
          <a href="{{ route('residences.show', $slug) }}" class="res-card__link" aria-label="{{ $r['name'] }}, {{ $r['location'] }}"></a>
          <div class="res-card__media"><img src="{{ cms_img($r['image']) }}" alt="{{ str_replace('{residence}', $r['name'], (string) ($d['card_alt'] ?? '{residence} residential tower')) }}" loading="lazy"></div>
          <div class="res-card__meta">
            <span class="badge{{ $r['status'] === 'Ongoing' ? ' badge--live' : '' }}">{{ $r['status'] }}</span>
            <span class="res-card__index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
          </div>
          <h3 class="res-card__title">{{ $r['name'] }}</h3>
          <p class="res-card__loc">{{ $r['location'] }}</p>
          <p class="res-card__tag">{{ $r['tagline'] }}</p>
          <dl class="res-card__facts">
            @foreach (array_slice($r['facts'], 0, $factsCount, true) as $dt => $dd)
              <div><dt>{{ $dt }}</dt><dd>{{ $dd }}</dd></div>
            @endforeach
          </dl>
          @if (($d['price_label'] ?? '') !== '')<p class="res-card__price">{{ $d['price_label'] }}</p>@endif
        </article>
      @endforeach

      @if (!empty($d['show_more']))
        <a href="{{ cms_url($d['more_url'] ?? '/contact') }}" class="res-card res-card--more res-card--soon" data-status="upcoming">
          <span class="res-card--more__art" data-column="{{ $d['more_column'] ?? 'ionic' }}" aria-hidden="true"></span>
          <span class="res-card--more__text"><small>{{ $d['more_small'] ?? '' }}</small>{{ $d['more_title'] ?? '' }}@if (($d['more_em'] ?? '') !== '')<br><em>{{ $d['more_em'] }}</em>@endif</span>
          <span class="res-card--more__arrow" aria-hidden="true">→</span>
        </a>
      @endif

      <p class="res-grid__empty">{{ $d['empty_text'] ?? '' }}</p>
    </div>
    <button type="button" class="residences__arrow residences__arrow--prev is-hidden" aria-label="Previous residence">←</button>
    <button type="button" class="residences__arrow residences__arrow--next" aria-label="Next residence">→</button>
    <div class="res-index__dots"></div>
    </div>
  </div>
</section>
