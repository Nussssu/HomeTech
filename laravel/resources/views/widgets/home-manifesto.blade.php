    <!-- ============ MANIFESTO ============ -->
    <section class="manifesto section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
      @if (($d['ornament'] ?? '') !== '')
      <div class="manifesto__ornament" data-column="{{ $d['ornament'] }}" aria-hidden="true"></div>
      @endif
      <div class="wrap manifesto__grid">
        <p class="eyebrow">{{ $d['eyebrow'] ?? '' }}</p>
        <p class="manifesto__text split-words">{!! cms_html($d['text'] ?? '') !!}</p>
        <div class="manifesto__aside">
          <p>{{ $d['aside'] ?? '' }}</p>
          @if (($d['link_label'] ?? '') !== '')
          <a href="{{ cms_url($d['link_url'] ?? '#') }}" class="link-arrow">{{ $d['link_label'] }} <i>→</i></a>
          @endif
        </div>
      </div>
    </section>
