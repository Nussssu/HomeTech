@php($dark = ($d['background'] ?? '') === 'bg-obsidian')
@include('widgets.partials.open', ['d' => $d])
  <div class="wrap">
    @include('widgets.partials.head', ['d' => $d, 'dark' => $dark])

    <ol class="rows{{ $dark ? ' rows--dark' : '' }}">
      @foreach ($d['items'] ?? [] as $r)
        <li class="row-item"><span class="row-item__n">{{ $r['n'] ?? '' }}</span><h3>{{ $r['title'] ?? '' }}</h3><p>{{ $r['text'] ?? '' }}</p></li>
      @endforeach
    </ol>
  </div>
</section>
