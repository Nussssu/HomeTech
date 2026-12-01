@php
  $orderNames = ['doric' => ['Doric', 'Strength'], 'ionic' => ['Ionic', 'Grace'], 'corinthian' => ['Corinthian', 'Grandeur']];
  [$orderName, $orderVirtue] = $orderNames[$residence['order']] ?? ['', ''];
  $rt = ['{residence}' => $residence['name'], '{area}' => (string) $residence['area'], '{location}' => (string) $residence['location'], '{status}' => (string) $residence['status'], '{order}' => $orderName, '{virtue}' => $orderVirtue, '{tagline}' => (string) $residence['tagline']];
@endphp
<section class="statement section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
  <div class="wrap statement__grid">
    <p class="eyebrow">{{ strtr((string) ($d['eyebrow'] ?? ''), $rt) }}</p>
    <p class="statement__text split-words">{{ $residence['summary'] }}</p>
    @php
      // Line icon per feature, matched on its wording (first match wins; diamond as fallback)
      $featureIcons = [
        'concierge' => '<path d="M4 17h16M6 17a6 6 0 0 1 12 0M12 8V6M10 6h4M3 20h18"/>',
        'play|child' => '<circle cx="12" cy="12" r="8"/><path d="M4.5 9.5c3 1 12 1 15 0M4.5 14.5c3-1 12-1 15 0M12 4c-2 2.5-2 13.5 0 16"/>',
        'rooftop|terrace|gym|pool' => '<path d="M3 9.5 12 4l9 5.5M4 9.5h16M6 9.5v8M10 9.5v8M14 9.5v8M18 9.5v8M3 20h18M4 17.5h16"/>',
        'lift|elevator' => '<rect x="5" y="3" width="14" height="18" rx="1.5"/><path d="m9.5 9 2.5-2.5L14.5 9M9.5 15l2.5 2.5 2.5-2.5"/>',
        'living|lobby|double-height|room' => '<path d="m12 3 9 4.5-9 4.5-9-4.5z"/><path d="m3 12 9 4.5 9-4.5M3 16.5 12 21l9-4.5"/>',
        'study|library|book' => '<path d="M12 6.5C10.5 5 8 4.5 3.5 4.5v14c4.5 0 7 .5 8.5 2 1.5-1.5 4-2 8.5-2v-14c-4.5 0-7 .5-8.5 2zM12 6.5v14"/>',
        'smart|intercom|access|app' => '<rect x="7" y="3" width="10" height="18" rx="1.5"/><circle cx="12" cy="9" r="2"/><path d="M10 14.5h4M10 17h4"/>',
        'solar|sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/>',
        'driver|parking|car|garage' => '<path d="M5 16.5h14M3.5 16.5v-3.2c0-.6.2-1.1.6-1.5L6.5 9.5l1.6-3a1.5 1.5 0 0 1 1.3-.8h5.2c.6 0 1.1.3 1.3.8l1.6 3 2.4 2.3c.4.4.6.9.6 1.5v3.2"/><path d="M6.5 9.5h11"/><circle cx="7.5" cy="16.5" r="1.8"/><circle cx="16.5" cy="16.5" r="1.8"/>',
        'generator|power|back-up|backup' => '<path d="M13 2.5 5 13.5h6l-1 8 8-11h-6z"/>',
        'landscap|garden|forecourt|green' => '<path d="M12 21v-7M12 14c-4 0-6.5-2.5-6.5-6.5C9.5 7.5 12 10 12 14zM12 14c0-4.5 2.5-7.5 7-7.5 0 4.5-2.5 7.5-7 7.5z"/>',
        'ventilat|breeze|air' => '<path d="M3 8h11a3 3 0 1 0-3-3M3 12h16a3 3 0 1 1-3 3M3 16h7"/>',
        'stone|marble|fitting' => '<path d="M7 4h10l4 5-9 11L3 9z"/><path d="M3 9h18M9.5 4 12 9l2.5-5M12 9v11"/>',
        'security|secure|guard' => '<path d="M12 3 4.5 6v5.5c0 4.5 3.2 8 7.5 9.5 4.3-1.5 7.5-5 7.5-9.5V6z"/><path d="m9 12 2.2 2.2L15.5 10"/>',
      ];
      $featureIcon = function (string $f) use ($featureIcons) {
        foreach ($featureIcons as $pattern => $svg) {
          if (preg_match('/' . $pattern . '/i', $f)) return $svg;
        }
        return '<path d="M12 4 19 12 12 20 5 12z"/>';
      };
    @endphp
    <div class="statement__aside res-overview">
      <ul class="res-features">
        @foreach ($residence['features'] as $f)
          <li><svg class="res-features__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $featureIcon((string) $f) !!}</svg><span>{{ $f }}</span></li>
        @endforeach
      </ul>
      @if (($d['note'] ?? '') !== '')
        <div class="res-overview__note">
          <p class="res-overview__label">{{ ($d['note_title'] ?? '') !== '' ? strtr((string) $d['note_title'], $rt) : 'Availability & Pricing' }}</p>
          <p>{{ strtr((string) $d['note'], $rt) }}</p>
        </div>
      @endif
    </div>
  </div>
</section>
