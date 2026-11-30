<section class="stats" data-header="dark" aria-label="{{ $d['aria'] ?? 'In numbers' }}">
  <div class="wrap stats__grid">
    @foreach ($d['items'] ?? [] as $s)
      @php
        $num = trim((string) ($s['number'] ?? ''));
        $pad = !empty($s['pad']);
        $shown = $pad && is_numeric($num) ? str_pad($num, 2, '0', STR_PAD_LEFT) : $num;
      @endphp
      <div class="stat">
        <p class="stat__num"><span data-count="{{ is_numeric($num) ? $num + 0 : $num }}" @if ($pad) data-pad="2" @endif>{{ $shown }}</span>@if (($s['suffix'] ?? '') !== '')<small>{{ $s['suffix'] }}</small>@endif</p>
        <p class="stat__label">{{ $s['label'] ?? '' }}</p>
      </div>
    @endforeach
  </div>
</section>
