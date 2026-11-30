@php($pin = !empty($d['pin']))
<section class="journey{{ $pin ? ' journey--pin' : '' }} section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
  <div class="wrap">
    <div class="section-head section-head--center">
      @if (($d['eyebrow'] ?? '') !== '')<p class="eyebrow eyebrow--center">{{ $d['eyebrow'] }}</p>@endif
      <h2 class="h2 reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
    </div>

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
  </div>
</section>
