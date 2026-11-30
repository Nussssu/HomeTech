@php
  $rt = ['{residence}' => $residence['name'], '{area}' => (string) $residence['area'], '{location}' => (string) $residence['location']];
@endphp
<section class="section bg-obsidian" data-header="dark">
  <div class="wrap visit">
    <div>
      <p class="eyebrow eyebrow--light">{{ strtr((string) ($d['eyebrow'] ?? ''), $rt) }}</p>
      <h2 class="h2 h2--light reveal-up">{!! strtr(cms_html($d['title'] ?? ''), array_map('e', $rt)) !!}</h2>
      @if (($d['lede'] ?? '') !== '')<p class="lede lede--light" style="margin-top: 28px">{{ strtr((string) $d['lede'], $rt) }}</p>@endif
    </div>
    <ul class="nearby">
      @foreach ($residence['nearby'] as [$place, $time])
        <li><span>{{ $place }}</span><em>{{ $time }}</em></li>
      @endforeach
    </ul>
  </div>
</section>
