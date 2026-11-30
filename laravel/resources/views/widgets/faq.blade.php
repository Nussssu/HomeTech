@php($dark = ($d['background'] ?? '') === 'bg-obsidian')
@include('widgets.partials.open', ['d' => $d])
  <div class="wrap faq-grid">
    <div class="section-head">
      @if (($d['eyebrow'] ?? '') !== '')<p class="eyebrow{{ $dark ? ' eyebrow--light' : '' }}">{{ $d['eyebrow'] }}</p>@endif
      @if (($d['title'] ?? '') !== '')<h2 class="h2{{ $dark ? ' h2--light' : '' }} reveal-up">{!! cms_html($d['title']) !!}</h2>@endif
      @if (($d['lede'] ?? '') !== '')<p class="lede{{ $dark ? ' lede--light' : '' }}" style="margin-top: 28px">{{ cms_t($d['lede']) }}</p>@endif
    </div>
    <div class="faq">
      @foreach ($d['items'] ?? [] as $q)
        <details>
          <summary>{{ $q['q'] ?? '' }}<span class="faq__icon" aria-hidden="true"></span></summary>
          <div class="faq__body">{{ cms_t($q['a'] ?? '') }}</div>
        </details>
      @endforeach
    </div>
  </div>
</section>
