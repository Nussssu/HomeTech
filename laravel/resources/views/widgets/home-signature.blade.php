@php($items = array_values($d['items'] ?? []))
    <!-- ============ THE SIGNATURE ============ -->
    <section class="signature" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="dark">
      <div class="sig">
        <div class="sig__frames">
          @foreach ($items as $i => $it)
          <figure class="sig__frame" style="--o:{{ 2 + 2 * $i }}">@if (($it['image_mobile'] ?? '') !== '')<picture><source media="(max-width: 960px)" srcset="{{ cms_img($it['image_mobile']) }}">@endif<img src="{{ cms_img($it['image'] ?? '') }}" alt="{{ $it['alt'] ?? '' }}" @if ($i > 0) loading="lazy" @endif>@if (($it['image_mobile'] ?? '') !== '')</picture>@endif</figure>
          @endforeach
        </div>
        <div class="sig__shade" aria-hidden="true"></div>

        <div class="sig__title">
          <p class="eyebrow eyebrow--light">{{ $d['eyebrow'] ?? '' }}</p>
          <h2 class="h2 h2--light"><span class="sig__line"><span>{!! cms_html($d['title_1'] ?? '') !!}</span></span><span class="sig__line"><span>{!! cms_html($d['title_2'] ?? '') !!}</span></span></h2>
        </div>

        <div class="sig__copy">
          @foreach ($items as $i => $it)
          <article class="sig__item" style="--o:{{ 3 + 2 * $i }}">
            <p class="sig__kicker"><span>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $it['kicker'] ?? '' }}</p>
            <h3 class="sig__h">{!! cms_html($it['title'] ?? '') !!}</h3>
            <p class="sig__p">{{ $it['text'] ?? '' }}</p>
            @if (($it['meta'] ?? '') !== '')
            <p class="sig__meta">{{ $it['meta'] }}</p>
            @endif
            @if (($it['button_label'] ?? '') !== '')
            <a href="{{ cms_url($it['button_url'] ?? '#') }}" class="btn btn--light"><span>{{ $it['button_label'] }}</span></a>
            @endif
          </article>
          @endforeach
        </div>

        <div class="sig__foot" aria-hidden="true">
          <span>{{ $d['foot_label'] ?? '' }}</span>
          <span class="sig__count"><span class="sig__count-track">@foreach ($items as $i => $it)<span>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>@endforeach</span></span>
          <span>/ {{ str_pad(count($items), 2, '0', STR_PAD_LEFT) }}</span>
        </div>
      </div>
    </section>
