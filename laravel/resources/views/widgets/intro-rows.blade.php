@php($dark = ($d['background'] ?? '') === 'bg-obsidian')
@include('widgets.partials.open', ['d' => $d])
  <div class="wrap visit">
    <div>
      @if (($d['eyebrow'] ?? '') !== '')<p class="eyebrow{{ $dark ? ' eyebrow--light' : '' }}">{{ $d['eyebrow'] }}</p>@endif
      <h2 class="h2{{ $dark ? ' h2--light' : '' }} reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
      @if (($d['lede'] ?? '') !== '')<p class="lede{{ $dark ? ' lede--light' : '' }}" style="margin: 28px 0 40px">{{ $d['lede'] }}</p>@endif
      {!! cms_buttons($d['buttons'] ?? [], $dark ? 'btn--light' : 'btn--dark') !!}
    </div>
    <ol class="rows{{ $dark ? ' rows--dark' : '' }}">
      @foreach ($d['items'] ?? [] as $r)
        <li class="row-item"><span class="row-item__n">{{ $r['n'] ?? '' }}</span><h3>{{ $r['title'] ?? '' }}</h3><p>{{ $r['text'] ?? '' }}</p></li>
      @endforeach
    </ol>
  </div>
</section>
