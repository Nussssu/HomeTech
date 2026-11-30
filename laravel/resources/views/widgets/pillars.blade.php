@include('widgets.partials.open', ['d' => $d])
  <div class="wrap">
    @include('widgets.partials.head', ['d' => $d, 'dark' => ($d['background'] ?? '') === 'bg-obsidian'])

    <div class="pillars">
      @foreach ($d['items'] ?? [] as $p)
        <article class="pillar">
          <div class="pillar__art" data-column="{{ $p['column'] ?? 'doric' }}" aria-hidden="true"></div>
          <p class="pillar__n">{{ $p['numeral'] ?? '' }}</p>
          <h3>{{ $p['title'] ?? '' }}</h3>
          <p>{{ $p['text'] ?? '' }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>
