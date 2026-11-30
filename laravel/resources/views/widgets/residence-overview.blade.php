@php
  $orderNames = ['doric' => ['Doric', 'Strength'], 'ionic' => ['Ionic', 'Grace'], 'corinthian' => ['Corinthian', 'Grandeur']];
  [$orderName, $orderVirtue] = $orderNames[$residence['order']] ?? ['', ''];
  $rt = ['{residence}' => $residence['name'], '{area}' => (string) $residence['area'], '{location}' => (string) $residence['location'], '{status}' => (string) $residence['status'], '{order}' => $orderName, '{virtue}' => $orderVirtue, '{tagline}' => (string) $residence['tagline']];
@endphp
<section class="statement section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
  <div class="statement__ornament" data-column="{{ $residence['order'] }}" aria-hidden="true"></div>
  <div class="wrap statement__grid">
    <p class="eyebrow">{{ strtr((string) ($d['eyebrow'] ?? ''), $rt) }}</p>
    <p class="statement__text split-words">{{ $residence['summary'] }}</p>
    <div class="statement__aside">
      <ul class="pills">
        @foreach ($residence['features'] as $f)
          <li>{{ $f }}</li>
        @endforeach
      </ul>
      @if (($d['note'] ?? '') !== '')
        <div>
          <p>{{ strtr((string) $d['note'], $rt) }}</p>
        </div>
      @endif
    </div>
  </div>
</section>
