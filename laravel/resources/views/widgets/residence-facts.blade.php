<section class="factbar" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="dark">
  <div class="wrap">
    <dl class="factbar__grid">
      @foreach ($residence['facts'] as $dt => $dd)
        <div><dt>{{ $dt }}</dt><dd>{{ $dd }}</dd></div>
      @endforeach
    </dl>
  </div>
</section>
