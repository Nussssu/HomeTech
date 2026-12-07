@php($chapters = $d['chapters'] ?? [])
<section class="chapters section {{ $d['background'] ?? 'bg-parchment' }}" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="{{ ($d['background'] ?? '') === 'bg-obsidian' ? 'dark' : 'light' }}" @if (! empty($d['no_top_padding'])) style="padding-top: 0" @endif>
  <div class="wrap">
    <div class="section-head section-head--split">
      <div>
        @if (($d['eyebrow'] ?? '') !== '')<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
        <h2 class="h2 reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
      </div>
    </div>
  </div>

  <div class="wrap chapters__grid">
    <div class="chapters__stage" aria-hidden="true">
      <div class="archwrap chapters__frame">
        <div class="arch-frame">
          @foreach ($chapters as $ch)
            <img class="chapters__img{{ $loop->first ? ' is-active' : '' }}" src="{{ cms_img($ch['image'] ?? '') }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
          @endforeach
        </div>
      </div>
      <div class="chapters__counter"><span class="chapters__current">01</span> / {{ str_pad(count($chapters), 2, '0', STR_PAD_LEFT) }}</div>
    </div>

    <div class="chapters__nav">
      <button type="button" class="chapters__arrow chapters__arrow--prev" aria-label="Previous chapter" disabled>←</button>
      <button type="button" class="chapters__arrow chapters__arrow--next" aria-label="Next chapter">→</button>
    </div>

    <div class="chapters__list">
      @foreach ($chapters as $ch)
        <article class="chapter-item" data-index="{{ $loop->index }}">
          <div class="chapter-item__media archwrap">
            <div class="arch-frame">@if (($ch['image_mobile'] ?? '') !== '')<picture><source media="(max-width: 960px)" srcset="{{ cms_img($ch['image_mobile']) }}">@endif<img src="{{ cms_img($ch['image'] ?? '') }}" alt="{{ $ch['alt'] ?? '' }}" loading="lazy">@if (($ch['image_mobile'] ?? '') !== '')</picture>@endif</div>
          </div>
          <p class="split__kicker"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>{{ $ch['kicker'] ?? '' }}</p>
          <h2 class="h3">{!! cms_html($ch['title'] ?? '') !!}</h2>
          <div class="prose">
            @foreach ($ch['paragraphs'] ?? [] as $para)
              <p>{{ $para['text'] ?? '' }}</p>
            @endforeach
          </div>
          <p class="split__meta">{{ $ch['meta'] ?? '' }}</p>
        </article>
      @endforeach
    </div>

    <div class="chapters__dots">
      @foreach ($chapters as $ch)
        <button type="button" class="chapters__dot{{ $loop->first ? ' is-active' : '' }}" data-index="{{ $loop->index }}" aria-label="Go to chapter {{ $loop->iteration }}"></button>
      @endforeach
    </div>
  </div>
</section>
