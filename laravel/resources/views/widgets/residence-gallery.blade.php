@php
  $rt = ['{residence}' => $residence['name'], '{area}' => (string) $residence['area'], '{location}' => (string) $residence['location']];
  // Captions are matched on the image file name, so one list serves every residence.
  $captions = [];
  foreach ($d['captions'] ?? [] as $c) {
    if (($c['image'] ?? '') !== '') {
      $captions[basename($c['image'])] = $c['caption'] ?? '';
    }
  }
  $fallback = ($d['default_caption'] ?? '') !== '' ? $d['default_caption'] : 'Interior';
@endphp
<section class="hgallery" data-header="dark">
  <div class="hgallery__pin">
    <div class="hgallery__head wrap">
      <div>
        <p class="eyebrow eyebrow--light">{{ strtr((string) ($d['eyebrow'] ?? ''), $rt) }}</p>
        <h2 class="h2 h2--light reveal-up">{!! strtr(cms_html($d['title'] ?? ''), array_map('e', $rt)) !!}</h2>
      </div>
      @if (($d['lede'] ?? '') !== '')<p class="lede lede--light">{{ strtr((string) $d['lede'], $rt) }}</p>@endif
    </div>
    <div class="hgallery__track">
      @foreach ($residence['gallery'] as $img)
        @php($cap = $captions[basename((string) $img)] ?? null)
        <figure class="hgallery__item">
          <div class="hgallery__media"><img src="{{ cms_img($img) }}" alt="{{ $cap ?? '' }}" loading="lazy"></div>
          <figcaption><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>{{ $cap ?? $fallback }}</figcaption>
        </figure>
      @endforeach
    </div>
    <div class="hgallery__progress" aria-hidden="true"><span></span></div>
  </div>
</section>
