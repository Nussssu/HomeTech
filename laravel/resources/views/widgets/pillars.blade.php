@php $pSlider = request()->routeIs('about', 'signature'); @endphp
@include('widgets.partials.open', ['d' => $d])
  <div class="wrap{{ request()->routeIs('about') ? ' pillars-wrap--about' : '' }}">
    @include('widgets.partials.head', ['d' => $d, 'dark' => ($d['background'] ?? '') === 'bg-obsidian'])

    @if ($pSlider)
    <div class="pillars__nav">
      <button type="button" class="pillars__arrow pillars__arrow--prev" aria-label="Previous" disabled>←</button>
      <button type="button" class="pillars__arrow pillars__arrow--next" aria-label="Next">→</button>
    </div>
    @endif

    <div class="pillars{{ $pSlider ? ' pillars--slider' : '' }}">
      @foreach ($d['items'] ?? [] as $p)
        <article class="pillar">
          <div class="pillar__art" data-column="{{ $p['column'] ?? 'doric' }}" aria-hidden="true"></div>
          <p class="pillar__n">{{ $p['numeral'] ?? '' }}</p>
          <h3>{{ $p['title'] ?? '' }}</h3>
          <p>{{ $p['text'] ?? '' }}</p>
        </article>
      @endforeach
    </div>

    @if ($pSlider)
    <div class="pillars__dots">
      @foreach ($d['items'] ?? [] as $p)
      <button type="button" class="pillars__dot{{ $loop->first ? ' is-active' : '' }}" data-index="{{ $loop->index }}" aria-label="Go to slide {{ $loop->iteration }}"></button>
      @endforeach
    </div>
    @endif
  </div>
</section>
