@php
  $rn = isset($residence) ? $residence['name'] : '';
  $status = isset($residence) ? trim($residence['status'] . (isset($residence['facts']['Handover']) ? ' · Handover ' . $residence['facts']['Handover'] : '')) : '';
  $fill = fn ($s) => str_replace(['{residence}', '{status}'], [$rn, $status], cms_t((string) $s));
  $title = str_replace('{residence}', e($rn), cms_html($d['title'] ?? ''));
@endphp
<section class="enquiry section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
  <div class="wrap enquiry__grid" @if (($d['form_anchor'] ?? '') !== '') id="{{ $d['form_anchor'] }}" @endif>
    <div class="enquiry__intro">
      <p class="eyebrow">{{ $d['eyebrow'] ?? '' }}</p>
      <h2 class="h2 reveal-up">{!! $title !!}</h2>
      @if (($d['lede'] ?? '') !== '')<p class="lede">{{ $fill($d['lede']) }}</p>@endif

      @if (!empty($d['contacts']))
        <ul class="contact-list">
          @foreach ($d['contacts'] as $ci)
            @php($text = $fill($ci['text'] ?? ''))
            <li><span>{{ $ci['label'] ?? '' }}</span>@if (($ci['url'] ?? '') !== '')<a href="{{ cms_url($fill($ci['url'])) }}">{{ $text }}</a>@elseif (str_contains($text, "\n"))<address>{!! nl2br(e($text)) !!}</address>@else<span style="font-size:16px;letter-spacing:0;text-transform:none;color:var(--obsidian);padding:0">{{ $text }}</span>@endif</li>
          @endforeach
        </ul>
      @endif
    </div>

    @include('partials.enquiry-form', [
      'type' => $d['form_type'] ?? 'buyer',
      'button' => $d['button'] ?? '',
      'selected' => !empty($d['preselect']) && $rn !== '' ? $rn : null,
    ])
  </div>
</section>
