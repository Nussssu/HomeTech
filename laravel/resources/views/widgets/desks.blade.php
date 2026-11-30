@php($dark = ($d['background'] ?? '') === 'bg-obsidian')
@include('widgets.partials.open', ['d' => $d])
  <div class="wrap">
    @include('widgets.partials.head', ['d' => $d, 'dark' => $dark])
    <div class="desks">
      @foreach ($d['items'] ?? [] as $k)
        <div class="desk">
          <p class="desk__n">{{ $k['n'] ?? '' }}</p>
          <h3>{{ $k['title'] ?? '' }}</h3>
          <p>{{ $k['text'] ?? '' }}</p>
          @if (($k['link_label'] ?? '') !== '')
            <a href="{{ cms_url($k['link_url'] ?? '#') }}" class="link-arrow">{{ $k['link_label'] }} <i>→</i></a>
          @endif
        </div>
      @endforeach
    </div>
  </div>
</section>
