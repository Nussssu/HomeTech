<section class="statement section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
  @if (($d['ornament'] ?? '') !== '')
    <div class="statement__ornament" data-column="{{ $d['ornament'] }}" aria-hidden="true"></div>
  @endif
  <div class="wrap statement__grid">
    <p class="eyebrow">{{ $d['eyebrow'] ?? '' }}</p>
    <p class="statement__text split-words">{!! cms_html($d['text'] ?? '') !!}</p>
    <div class="statement__aside">
      @foreach ($d['paragraphs'] ?? [] as $p)
        <p>{{ $p['text'] ?? '' }}</p>
      @endforeach
    </div>
  </div>
</section>
