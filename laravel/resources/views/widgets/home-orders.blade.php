@php
  $items = array_values($d['items'] ?? []);
  $romans = ['I', 'II', 'III', 'IV', 'V', 'VI'];
@endphp
    <!-- ============ THE THREE ORDERS ============ -->
    <section class="orders section" data-header="light">
      <div class="wrap">
        <div class="section-head">
          <p class="eyebrow">{{ $d['eyebrow'] ?? '' }}</p>
          <h2 class="h2 reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
        </div>
      </div>

      <div class="wrap orders__grid">
        <div class="orders__stage" aria-hidden="true">
          <div class="orders__frame">
            @foreach ($items as $i => $o)
            <div class="orders__art{{ $i === 0 ? ' is-active' : '' }}" data-order="{{ $i }}" data-column="{{ $o['column'] ?? 'doric' }}"></div>
            @endforeach
            <span class="orders__plinth"></span>
          </div>
          <div class="orders__counter"><span class="orders__current">I</span> / {{ $romans[max(count($items), 1) - 1] ?? count($items) }}</div>
        </div>

        <div class="orders__list">
          @foreach ($items as $i => $o)
          <article class="order" data-index="{{ $i }}">
            <div class="order__art" data-column="{{ $o['column'] ?? 'doric' }}" aria-hidden="true"></div>
            <p class="order__name">{{ $o['name'] ?? '' }}</p>
            <h3 class="order__virtue">{{ $o['virtue'] ?? '' }}</h3>
            <p class="order__body">{{ $o['body'] ?? '' }}</p>
            <ul class="order__facts">
              @foreach ($o['facts'] ?? [] as $f)
              <li>{{ $f['text'] ?? '' }}</li>
              @endforeach
            </ul>
          </article>
          @endforeach
        </div>
      </div>
    </section>
