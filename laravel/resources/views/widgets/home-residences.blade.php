    <!-- ============ RESIDENCES (horizontal) ============ -->
    <section class="residences" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="dark">
      <div class="residences__pin">
        <div class="residences__head wrap">
          <div>
            <p class="eyebrow eyebrow--light">{{ $d['eyebrow'] ?? '' }}</p>
            <h2 class="h2 h2--light">{!! cms_html($d['title'] ?? '') !!}</h2>
          </div>
          <div class="residences__nav">
            <a href="{{ cms_url($d['link_url'] ?? '/residences') }}" class="link-arrow link-arrow--light">{{ $d['link_label'] ?? '' }} <i>→</i></a>
          </div>
        </div>

        <div class="residences__rail">
        <div class="residences__track">
          @foreach (\App\Models\Residence::featuredForViews() as $slug => $r)
          <article class="res-card" data-cursor="View">
            <a href="{{ route('residences.show', $slug) }}" class="res-card__link" aria-label="{{ $r['name'] }}, {{ trim(explode(',', (string) $r['location'])[0]) }}"></a>
            <div class="res-card__media"><img src="{{ cms_img($r['image']) }}" alt="{{ $r['name'] }} residential tower" loading="lazy"></div>
            <div class="res-card__meta">
              <span class="badge{{ $r['status'] === 'Ongoing' ? ' badge--live' : '' }}">{{ $r['status'] }}</span>
              <span class="res-card__index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <h3 class="res-card__title">{{ $r['name'] }}</h3>
            <p class="res-card__loc">{{ $r['location'] }}</p>
            <dl class="res-card__facts">
              @foreach (array_slice($r['facts'], 0, 3, true) as $dt => $dd)
              <div><dt>{{ $dt }}</dt><dd>{{ $dd }}</dd></div>
              @endforeach
            </dl>
            @if (($d['price_label'] ?? '') !== '')
            <p class="res-card__price">{{ $d['price_label'] }}</p>
            @endif
          </article>

          @endforeach
          <a href="{{ cms_url($d['link_url'] ?? '/residences') }}" class="res-card res-card--more">
            <span class="res-card--more__art" data-column="ionic" aria-hidden="true"></span>
            <span class="res-card--more__text">{!! cms_html($d['more_text'] ?? '') !!}</span>
            <span class="res-card--more__arrow" aria-hidden="true">→</span>
          </a>
        </div>
        <button type="button" class="residences__arrow residences__arrow--prev is-hidden" aria-label="Previous residence">←</button>
        <button type="button" class="residences__arrow residences__arrow--next" aria-label="Next residence">→</button>
        <div class="residences__dots"></div>
        </div>
      </div>
    </section>
