@php($dark = ($d['background'] ?? '') === 'bg-obsidian')
@include('widgets.partials.open', ['d' => $d])
  <div class="wrap">
    @include('widgets.partials.head', ['d' => $d, 'dark' => $dark])

    <div class="spec">
      @foreach ($d['rows'] ?? [] as $r)
        <div class="spec__row"><p class="spec__area">{{ $r['area'] ?? '' }}</p><p class="spec__finish">{{ $r['finish'] ?? '' }}</p><p class="spec__detail">{{ $r['detail'] ?? '' }}</p></div>
      @endforeach
    </div>
  </div>
</section>
