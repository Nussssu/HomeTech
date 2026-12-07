@include('widgets.partials.open', ['d' => $d])
  <div class="wrap">
    <div class="split">
      <div class="split__media archwrap">
        <div class="arch-frame"><div class="arch-frame__reveal" data-reveal-img>@if (($d['image_mobile'] ?? '') !== '')<picture><source media="(max-width: 960px)" srcset="{{ cms_img($d['image_mobile']) }}">@endif<img src="{{ cms_img($d['image'] ?? '') }}" alt="{{ $d['alt'] ?? '' }}" loading="lazy">@if (($d['image_mobile'] ?? '') !== '')</picture>@endif</div></div>
        @if (($d['caption_left'] ?? '') !== '' || ($d['caption_right'] ?? '') !== '')
          <p class="archwrap__caption"><span>{{ $d['caption_left'] ?? '' }}</span><span>{{ $d['caption_right'] ?? '' }}</span></p>
        @endif
      </div>
      <div class="split__copy">
        <p class="split__kicker"><span>{{ $d['number'] ?? '' }}</span>{{ $d['kicker'] ?? '' }}</p>
        <h2 class="h3 reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
        <div class="prose">
          @foreach ($d['paragraphs'] ?? [] as $p)
            <p>{{ $p['text'] ?? '' }}</p>
          @endforeach
        </div>
        @if (!empty($d['pills']))
          <ul class="pills">
            @foreach ($d['pills'] as $pill)
              <li>{{ $pill['text'] ?? '' }}</li>
            @endforeach
          </ul>
        @endif
      </div>
    </div>

    @if (!empty($d['list']) || ($d['list_title'] ?? '') !== '')
      <div style="margin-top: clamp(96px, 11vw, 168px)">
        <div class="section-head section-head--split">
          <div>
            @if (($d['list_eyebrow'] ?? '') !== '')<p class="eyebrow">{{ $d['list_eyebrow'] }}</p>@endif
            <h2 class="h2 reveal-up">{!! cms_html($d['list_title'] ?? '') !!}</h2>
          </div>
        </div>
        <ul class="checklist">
          @foreach ($d['list'] ?? [] as $li)
            <li><span>{{ $li['title'] ?? '' }}@if (($li['note'] ?? '') !== '')<small>{{ $li['note'] }}</small>@endif</span></li>
          @endforeach
        </ul>
      </div>
    @endif
  </div>
</section>
