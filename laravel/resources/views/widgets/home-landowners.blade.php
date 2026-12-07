    <!-- ============ LANDOWNERS ============ -->
    <section class="landowners" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="dark">
      <div class="landowners__media">@if (($d['image_mobile'] ?? '') !== '')<picture><source media="(max-width: 960px)" srcset="{{ cms_img($d['image_mobile']) }}">@endif<img src="{{ cms_img($d['image'] ?? '') }}" alt="{{ $d['alt'] ?? '' }}" loading="lazy">@if (($d['image_mobile'] ?? '') !== '')</picture>@endif</div>
      <div class="landowners__veil"></div>
      <div class="wrap landowners__inner">
        <p class="eyebrow eyebrow--light eyebrow--center">{{ $d['eyebrow'] ?? '' }}</p>
        <h2 class="landowners__title reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
        <p class="lede lede--light">{{ $d['lede'] ?? '' }}</p>
        <div class="landowners__ctas">
          {!! cms_buttons($d['buttons'] ?? []) !!}
        </div>
      </div>
    </section>
