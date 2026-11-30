@php($dark = ($d['background'] ?? '') === 'bg-obsidian')
@include('widgets.partials.open', ['d' => $d])
  <div class="wrap">
    @include('widgets.partials.head', ['d' => $d, 'dark' => $dark])
    <div class="criteria">
      @foreach ($d['items'] ?? [] as $c)
        <div class="criterion">
          <p class="criterion__val">{{ $c['value'] ?? '' }}@if (($c['unit'] ?? '') !== '')<small>{{ $c['unit'] }}</small>@endif</p>
          <p class="criterion__label">{{ $c['label'] ?? '' }}</p>
          <p>{{ $c['text'] ?? '' }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
