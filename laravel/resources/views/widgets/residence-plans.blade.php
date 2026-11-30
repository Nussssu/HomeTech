<section class="section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
  <div class="wrap">
    @include('widgets.partials.head', ['d' => $d])
    <div class="units">
      @foreach ($residence['units'] as $u)
        <div class="unit">
          <p class="unit__type">{{ $u['type'] ?? '' }}</p>
          <p class="unit__cell"><small>{{ $d['label_layout'] ?? 'Layout' }}</small>{{ $u['beds'] ?? '' }}</p>
          <p class="unit__cell"><small>{{ $d['label_size'] ?? 'Size' }}</small>{{ $u['size'] ?? '' }}</p>
          <p class="unit__cell"><small>{{ $d['label_floors'] ?? 'Floors' }}</small>{{ $u['floors'] ?? '' }}</p>
          @if (($d['link_label'] ?? '') !== '')
            <a href="{{ cms_url($d['link_url'] ?? '#enquire') }}" class="link-arrow">{{ $d['link_label'] }} <i>→</i></a>
          @endif
        </div>
      @endforeach
    </div>
  </div>
</section>
