@php($pin = !empty($d['pin']))
@php($jSlider = request()->routeIs('landowners', 'buyers'))
<section class="journey{{ $pin ? ' journey--pin' : '' }} section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
  <div class="wrap">
    <div class="section-head section-head--center">
      @if (($d['eyebrow'] ?? '') !== '')<p class="eyebrow eyebrow--center">{{ $d['eyebrow'] }}</p>@endif
      <h2 class="h2 reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
    </div>

    @if ($jSlider)
    <div class="journey__nav">
      <button type="button" class="journey__arrow journey__arrow--prev" aria-label="Previous step" disabled>←</button>
      <button type="button" class="journey__arrow journey__arrow--next" aria-label="Next step">→</button>
    </div>
    @endif

    <ol class="steps">
      @if ($pin)<span class="steps__line" aria-hidden="true"></span>@endif
      @foreach ($d['steps'] ?? [] as $s)
        <li class="step">
          <span class="step__numeral">{{ $s['numeral'] ?? '' }}</span>
          <h4>{{ $s['title'] ?? '' }}</h4>
          <p>{{ $s['text'] ?? '' }}</p>
        </li>
      @endforeach
    </ol>

    @if ($jSlider)
    <div class="journey__dots">
      @foreach ($d['steps'] ?? [] as $s)
        <button type="button" class="journey__dot{{ $loop->first ? ' is-active' : '' }}" data-index="{{ $loop->index }}" aria-label="Go to step {{ $loop->iteration }}"></button>
      @endforeach
    </div>
    @endif
  </div>
</section>
