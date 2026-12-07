@php($buttons = cms_buttons($d['buttons'] ?? []))
<section class="page-hero{{ !empty($d['short']) ? ' page-hero--short' : '' }}" data-header="dark">
  <div class="page-hero__media">@if (($d['image_mobile'] ?? '') !== '')<picture><source media="(max-width: 960px)" srcset="{{ cms_img($d['image_mobile']) }}">@endif<img src="{{ cms_img($d['image'] ?? '') }}" alt="{{ $d['alt'] ?? '' }}" fetchpriority="high">@if (($d['image_mobile'] ?? '') !== '')</picture>@endif</div>
  <div class="page-hero__veil" aria-hidden="true"></div>

  <div class="page-hero__inner wrap">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">{{ cms('header.home_crumb', 'Home') }}</a>
      <span aria-hidden="true"></span>
      @if (($d['parent_label'] ?? '') !== '')
        <a href="{{ cms_url($d['parent_url'] ?? '#') }}">{{ $d['parent_label'] }}</a>
        <span aria-hidden="true"></span>
      @endif
      <span aria-current="page">{{ $d['crumb'] ?? $page->title }}</span>
    </nav>

    <h1 class="page-hero__title">
      @foreach ($d['lines'] ?? [] as $line)
        <span class="line"><span>{!! cms_html($line['text'] ?? '') !!}</span></span>
      @endforeach
    </h1>

    <div class="page-hero__row">
      <p class="page-hero__lede">{{ $d['lede'] ?? '' }}</p>
      @if ($buttons !== '')
        <div class="page-hero__ctas">{!! $buttons !!}</div>
      @endif
    </div>

    <div class="page-hero__foot">
      <a href="{{ cms_url($d['scroll_target'] ?? '#intro') }}" class="scroll-cue" aria-label="{{ $d['scroll_label'] ?? 'Scroll to discover' }}">
        <span class="scroll-cue__line"></span><span>{{ $d['scroll_label'] ?? 'Scroll to discover' }}</span>
      </a>
      <p class="chapter"><b>{{ $d['numeral'] ?? '' }}</b>{{ ($d['chapter'] ?? '') !== '' ? $d['chapter'] : ($d['crumb'] ?? '') }}</p>
    </div>
  </div>
</section>
