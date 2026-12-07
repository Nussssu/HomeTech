@php
  $words = explode(' ', $residence['name']);
  if (($d['italic_last_word'] ?? true) === false) {
    $titleLines = [e($residence['name'])];
  } else {
    $last = array_pop($words);
    $titleLines = count($words) ? [e(implode(' ', $words)), '<em>' . e($last) . '</em>'] : ['<em>' . e($last) . '</em>'];
  }
  $buttons = cms_buttons($d['buttons'] ?? []);
@endphp
<section class="page-hero" data-header="dark">
  <div class="page-hero__media"><img src="{{ cms_img($residence['hero_image'] ?? $residence['image']) }}" alt="{{ str_replace('{residence}', $residence['name'], (string) ($d['alt'] ?? '{residence} residential tower')) }}" fetchpriority="high"></div>
  <div class="page-hero__veil" aria-hidden="true"></div>

  <div class="page-hero__inner wrap">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">{{ cms('header.home_crumb', 'Home') }}</a>
      <span aria-hidden="true"></span>
      @if (($d['parent_label'] ?? '') !== '')
        <a href="{{ cms_url($d['parent_url'] ?? '/residences') }}">{{ $d['parent_label'] }}</a>
        <span aria-hidden="true"></span>
      @endif
      <span aria-current="page">{{ $residence['name'] }}</span>
    </nav>

    <h1 class="page-hero__title">
      @foreach ($titleLines as $line)
        <span class="line"><span>{!! $line !!}</span></span>
      @endforeach
    </h1>

    <div class="page-hero__row">
      <p class="page-hero__lede">{{ $residence['tagline'] }}</p>
      @if ($buttons !== '')
        <div class="page-hero__ctas">{!! $buttons !!}</div>
      @endif
    </div>

    <div class="page-hero__foot">
      <a href="{{ cms_url($d['scroll_target'] ?? '#intro') }}" class="scroll-cue" aria-label="{{ $d['scroll_label'] ?? 'Scroll to discover' }}">
        <span class="scroll-cue__line"></span><span>{{ $d['scroll_label'] ?? 'Scroll to discover' }}</span>
      </a>
      <p class="chapter"><b>{{ $residence['status'] }}</b>{{ $residence['location'] }}</p>
    </div>
  </div>
</section>
