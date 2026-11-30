{{--
  404 screen: full-screen, centred number, emblem divider and title over the night facade.
  Self-contained styles so it renders the same on the standalone 404 page (no header/footer).
--}}
@php
  $sky = preg_match('/^#[0-9a-f]{3}([0-9a-f]{3})?$/i', trim((string) ($d['sky_color'] ?? ''))) ? trim($d['sky_color']) : '#141110';
  $top = max(20, min(90, (int) (($d['image_top'] ?? '') === '' ? 58 : $d['image_top'])));
  $buttons = cms_buttons($d['buttons'] ?? []);
@endphp
<style>
  .nf404 { position: relative; min-height: 100vh; min-height: 100svh; overflow: hidden; background: {{ $sky }}; color: #F3E9DA; isolation: isolate; }
  .nf404__sky { position: absolute; inset: 0; z-index: -2; background:
      radial-gradient(60% 45% at 50% 32%, rgba(167, 140, 106, .16), transparent 70%),
      linear-gradient(180deg, rgba(0,0,0,.35) 0%, transparent 35%, rgba(0,0,0,.25) 100%); }
  .nf404__facade { position: absolute; z-index: -1; left: 50%; top: {{ $top }}vh; width: max(100%, 1200px); height: auto; transform: translateX(-50%); pointer-events: none; user-select: none;
      -webkit-mask-image: linear-gradient(180deg, #000 0%, #000 55%, transparent 92%); mask-image: linear-gradient(180deg, #000 0%, #000 55%, transparent 92%);
      animation: nf404-rise 2.2s cubic-bezier(.16, 1, .3, 1) both; }
  .nf404__inner { position: relative; display: flex; flex-direction: column; align-items: center; text-align: center; padding: 15vh 24px 0; }
  .nf404__num { margin: 0; font: 400 clamp(120px, 17vw, 250px)/.9 'Cormorant Garamond', Georgia, 'Times New Roman', serif; letter-spacing: -.01em; color: #F3E9DA; text-shadow: 0 0 60px rgba(243, 233, 218, .12); font-variant-numeric: lining-nums; animation: nf404-up 1.6s cubic-bezier(.16, 1, .3, 1) .1s both; }
  .nf404__rule { display: flex; align-items: center; gap: 18px; margin: clamp(18px, 3vh, 30px) 0 clamp(14px, 2.4vh, 24px); animation: nf404-fade 1.6s ease .5s both; }
  .nf404__rule span { width: clamp(70px, 9vw, 130px); height: 1px; background: linear-gradient(90deg, transparent, #A78C6A); }
  .nf404__rule span:last-child { background: linear-gradient(90deg, #A78C6A, transparent); }
  .nf404__rule img { width: 40px; height: auto; opacity: .95; }
  .nf404__title { margin: 0; font: 400 clamp(42px, 5.2vw, 82px)/1.05 'Cormorant Garamond', Georgia, 'Times New Roman', serif; color: #EDE0CC; animation: nf404-up 1.6s cubic-bezier(.16, 1, .3, 1) .35s both; }
  .nf404__title em { font-style: italic; color: #D8C2A0; }
  .nf404__text { max-width: 520px; margin: 22px auto 0; font: 300 16px/1.75 Jost, 'Helvetica Neue', Arial, sans-serif; color: rgba(243, 233, 218, .75); animation: nf404-fade 1.6s ease .7s both; }
  .nf404__ctas { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; margin-top: 30px; animation: nf404-fade 1.6s ease .85s both; }
  .nf404__ctas .btn { display: inline-flex; align-items: center; height: 52px; padding: 0 30px; border: 1px solid rgba(243, 233, 218, .7); color: #F3E9DA; font: 500 12px/1 Jost, sans-serif; letter-spacing: .22em; text-transform: uppercase; text-decoration: none; transition: background .3s, color .3s, border-color .3s; }
  .nf404__ctas .btn--light, .nf404__ctas .btn--dark { background: #F3E9DA; color: #221F1F; }
  .nf404__ctas .btn:hover { background: #F26E21; border-color: #F26E21; color: #fff; }
  @keyframes nf404-up { from { opacity: 0; transform: translateY(26px); } }
  @keyframes nf404-fade { from { opacity: 0; } }
  @keyframes nf404-rise { from { opacity: 0; transform: translate(-50%, 40px); } }
  @media (prefers-reduced-motion: reduce) { .nf404 * { animation: none !important; } }
  @media (max-width: 640px) { .nf404__inner { padding-top: 18vh; } .nf404__facade { width: 1100px; } }
</style>
<section class="nf404" data-header="dark">
  <div class="nf404__sky" aria-hidden="true"></div>
  @if (($d['image'] ?? '') !== '')
    <img class="nf404__facade" src="{{ cms_img($d['image']) }}" alt="{{ $d['alt'] ?? '' }}">
  @endif
  <div class="nf404__inner">
    <h1 class="nf404__num">{{ ($d['number'] ?? '') !== '' ? $d['number'] : '404' }}</h1>
    <div class="nf404__rule" aria-hidden="true">
      <span></span>
      @if (($d['emblem'] ?? '') !== '')<img src="{{ cms_img($d['emblem']) }}" alt="">@endif
      <span></span>
    </div>
    <p class="nf404__title">{!! cms_html(($d['title'] ?? '') !== '' ? $d['title'] : 'Page Not Found') !!}</p>
    @if (trim((string) ($d['text'] ?? '')) !== '')<p class="nf404__text">{{ cms_t($d['text']) }}</p>@endif
    @if ($buttons !== '')<div class="nf404__ctas">{!! $buttons !!}</div>@endif
  </div>
</section>
