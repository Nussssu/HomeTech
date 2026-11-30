{{--
  Section heading shared by widgets.
  @param array $d       widget data (eyebrow, title, lede, head_layout)
  @param bool  $dark    light text on dark background
  @param string $extra  extra class on .section-head
--}}
@php
  $layout = $d['head_layout'] ?? 'split';
  $dark = $dark ?? false;
  $hasHead = trim(($d['eyebrow'] ?? '') . ($d['title'] ?? '') . ($d['lede'] ?? '')) !== '';
@endphp
@if ($hasHead)
  @if ($layout === 'center')
    <div class="section-head section-head--center">
      @if (($d['eyebrow'] ?? '') !== '')<p class="eyebrow eyebrow--center{{ $dark ? ' eyebrow--light' : '' }}">{{ $d['eyebrow'] }}</p>@endif
      @if (($d['title'] ?? '') !== '')<h2 class="h2{{ $dark ? ' h2--light' : '' }} reveal-up">{!! cms_html($d['title']) !!}</h2>@endif
      @if (($d['lede'] ?? '') !== '')<p class="lede{{ $dark ? ' lede--light' : '' }}">{{ $d['lede'] }}</p>@endif
    </div>
  @elseif ($layout === 'plain')
    <div class="section-head">
      @if (($d['eyebrow'] ?? '') !== '')<p class="eyebrow{{ $dark ? ' eyebrow--light' : '' }}">{{ $d['eyebrow'] }}</p>@endif
      @if (($d['title'] ?? '') !== '')<h2 class="h2{{ $dark ? ' h2--light' : '' }} reveal-up">{!! cms_html($d['title']) !!}</h2>@endif
      @if (($d['lede'] ?? '') !== '')<p class="lede{{ $dark ? ' lede--light' : '' }}" style="margin-top: 28px">{{ $d['lede'] }}</p>@endif
    </div>
  @else
    <div class="section-head section-head--split">
      <div>
        @if (($d['eyebrow'] ?? '') !== '')<p class="eyebrow{{ $dark ? ' eyebrow--light' : '' }}">{{ $d['eyebrow'] }}</p>@endif
        @if (($d['title'] ?? '') !== '')<h2 class="h2{{ $dark ? ' h2--light' : '' }} reveal-up">{!! cms_html($d['title']) !!}</h2>@endif
      </div>
      @if (($d['lede'] ?? '') !== '')<p class="lede{{ $dark ? ' lede--light' : '' }}">{{ $d['lede'] }}</p>@endif
    </div>
  @endif
@endif
