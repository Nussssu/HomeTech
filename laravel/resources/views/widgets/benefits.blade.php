@include('widgets.partials.open', ['d' => $d])
  <div class="wrap">
    @include('widgets.partials.head', ['d' => $d, 'dark' => ($d['background'] ?? '') === 'bg-obsidian'])

    <div class="benefits{{ !empty($d['hover']) ? ' benefits--hover' : '' }}">
      @foreach ($d['items'] ?? [] as $b)
        <div class="benefit">
          {!! \App\Cms\Icons::svg($b['icon'] ?? null) !!}
          <h3>{{ $b['title'] ?? '' }}</h3>
          <p>{{ $b['text'] ?? '' }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
