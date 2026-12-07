@include('widgets.partials.open', ['d' => $d])
  <div class="wrap">
    @foreach ($d['blocks'] ?? [] as $b)
      <div class="split{{ !empty($b['reverse']) ? ' split--reverse' : '' }}">
        <div class="split__media archwrap">
          <div class="arch-frame"><div class="arch-frame__reveal" data-reveal-img>@if (($b['image_mobile'] ?? '') !== '')<picture><source media="(max-width: 960px)" srcset="{{ cms_img($b['image_mobile']) }}">@endif<img src="{{ cms_img($b['image'] ?? '') }}" alt="{{ $b['alt'] ?? '' }}" loading="lazy">@if (($b['image_mobile'] ?? '') !== '')</picture>@endif</div></div>
          @if (($b['caption_left'] ?? '') !== '' || ($b['caption_right'] ?? '') !== '')
            <p class="archwrap__caption"><span>{{ $b['caption_left'] ?? '' }}</span><span>{{ $b['caption_right'] ?? '' }}</span></p>
          @endif
        </div>
        <div class="split__copy">
          <p class="split__kicker"><span>{{ $b['number'] ?? '' }}</span>{{ $b['kicker'] ?? '' }}</p>
          <h2 class="h3 reveal-up">{!! cms_html($b['title'] ?? '') !!}</h2>
          <div class="prose">
            @foreach ($b['paragraphs'] ?? [] as $p)
              <p>{{ $p['text'] ?? '' }}</p>
            @endforeach
          </div>
          @if (!empty($b['pills']))
            <ul class="pills">
              @foreach ($b['pills'] as $pill)
                <li>{{ $pill['text'] ?? '' }}</li>
              @endforeach
            </ul>
          @endif
          @if (($b['link_label'] ?? '') !== '')
            <a href="{{ cms_url($b['link_url'] ?? '#') }}" class="link-arrow">{{ $b['link_label'] }} <i>→</i></a>
          @endif
        </div>
      </div>
    @endforeach
  </div>
</section>
