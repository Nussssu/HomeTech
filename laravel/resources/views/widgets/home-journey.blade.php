    <!-- ============ JOURNEY ============ -->
    <section class="journey section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
      <div class="wrap">
        <div class="section-head section-head--center">
          <p class="eyebrow eyebrow--center">{{ $d['eyebrow'] ?? '' }}</p>
          <h2 class="h2 reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
        </div>

        <div class="journey__nav">
          <button type="button" class="journey__arrow journey__arrow--prev" aria-label="Previous step" disabled>←</button>
          <button type="button" class="journey__arrow journey__arrow--next" aria-label="Next step">→</button>
        </div>

        <ol class="steps">
          @foreach ($d['steps'] ?? [] as $s)
          <li class="step">
            <span class="step__numeral">{{ $s['numeral'] ?? '' }}</span>
            <h4>{{ $s['title'] ?? '' }}</h4>
            <p>{{ $s['text'] ?? '' }}</p>
          </li>
          @endforeach
        </ol>

        <div class="journey__dots">
          @foreach ($d['steps'] ?? [] as $s)
          <button type="button" class="journey__dot{{ $loop->first ? ' is-active' : '' }}" data-index="{{ $loop->index }}" aria-label="Go to step {{ $loop->iteration }}"></button>
          @endforeach
        </div>

        @if (($d['nrb_text'] ?? '') !== '')
        <div class="nrb">
          <div class="nrb__icon" aria-hidden="true">
            <svg viewBox="0 0 40 40"><circle cx="20" cy="20" r="15"/><path d="M5 20h30M20 5c4.5 4 6.5 9 6.5 15S24.5 31 20 35M20 5c-4.5 4-6.5 9-6.5 15S15.5 31 20 35"/></svg>
          </div>
          <p>{!! cms_html($d['nrb_text']) !!}</p>
          @if (($d['nrb_link_label'] ?? '') !== '')
          <a href="{{ cms_url($d['nrb_link_url'] ?? '#contact') }}" class="link-arrow">{{ $d['nrb_link_label'] }} <i>→</i></a>
          @endif
        </div>
        @endif
      </div>
    </section>
