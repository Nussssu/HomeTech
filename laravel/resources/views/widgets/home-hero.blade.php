@push('head')
  <link rel="preload" as="image" href="{{ cms_img($d['image'] ?? '') }}" @if (str_ends_with(strtolower((string) ($d['image'] ?? '')), '.webp')) type="image/webp" @endif>
@endpush
    <!-- ============ HERO ============ -->
    <section class="hero" data-header="dark">
      <div class="hero__sky" aria-hidden="true"></div>

      <div class="hero__mark wrap">
        <h1 class="hero__title">
          @foreach ($d['lines'] ?? [] as $line)
          <span class="line"><span>{!! cms_html($line['text'] ?? '') !!}</span></span>
          @endforeach
        </h1>
      </div>

      <div class="hero__building">
        <img src="{{ cms_img($d['image'] ?? '') }}" alt="{{ $d['alt'] ?? '' }}">
      </div>
      <div class="hero__shade" aria-hidden="true"></div>

      <div class="hero__front wrap">
        <p class="hero__lede">{{ $d['lede'] ?? '' }}</p>
        <div class="hero__ctas">
          {!! cms_buttons($d['buttons'] ?? []) !!}
        </div>
      </div>

      <div class="hero__foot wrap">
        <a href="{{ cms_url($d['scroll_target'] ?? '#about') }}" class="scroll-cue" aria-label="{{ $d['scroll_label'] ?? '' }}">
          <span class="scroll-cue__line"></span><span>{{ $d['scroll_label'] ?? '' }}</span>
        </a>
        @if (($d['teaser_text'] ?? '') !== '')
        <a href="{{ cms_url($d['teaser_url'] ?? '#residences') }}" class="hero__teaser">
          <span class="hero__teaser-img"><img src="{{ cms_img($d['teaser_image'] ?? '') }}" alt=""></span>
          <span>
            <small>{{ $d['teaser_small'] ?? '' }}</small>
            {!! cms_html($d['teaser_text']) !!} <i aria-hidden="true">→</i>
          </span>
        </a>
        @endif
      </div>
    </section>
