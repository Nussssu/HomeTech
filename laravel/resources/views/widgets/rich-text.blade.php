@php($dark = ($d['background'] ?? '') === 'bg-obsidian')
@include('widgets.partials.open', ['d' => $d])
  <div class="wrap">
    @include('widgets.partials.head', ['d' => $d, 'dark' => $dark])
    <div class="prose" style="max-width: 760px">
      @foreach (preg_split('/\n\s*\n/', trim((string) ($d['body'] ?? ''))) as $para)
        @if (trim($para) !== '')<p @if ($dark) style="color: rgba(243,233,218,.8)" @endif>{!! nl2br(cms_html(trim($para)), false) !!}</p>@endif
      @endforeach
    </div>
  </div>
</section>
