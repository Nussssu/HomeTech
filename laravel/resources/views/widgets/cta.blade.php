@php
  $rn = isset($residence) ? $residence['name'] : '';
  $title = str_replace('{residence}', e($rn), cms_html($d['title'] ?? ''));
  $lede = str_replace('{residence}', $rn, (string) ($d['lede'] ?? ''));
@endphp
<section class="cta" data-header="dark">
  <div class="cta__media"><img src="{{ cms_img(($d['image'] ?? '') !== '' ? $d['image'] : ($residence['image'] ?? '')) }}" alt="" loading="lazy"></div>
  <div class="cta__veil" aria-hidden="true"></div>
  <div class="wrap">
    <p class="eyebrow eyebrow--light eyebrow--center">{{ $d['eyebrow'] ?? '' }}</p>
    <h2 class="cta__title reveal-up">{!! $title !!}</h2>
    <p class="lede lede--light">{{ $lede }}</p>
    <div class="cta__ctas">{!! cms_buttons($d['buttons'] ?? []) !!}</div>
  </div>
</section>
