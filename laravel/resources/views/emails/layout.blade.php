{{--
  Branded HTML email shell: logo, accent bar and footer around the template body.
  The body HTML and every word come from Admin → Email & SMTP → Email Templates.
  Styles for the body (emails/content-css) are inlined before sending, for Gmail and Outlook.
--}}
@php
  $sans = "Jost, 'Helvetica Neue', Helvetica, Arial, sans-serif";
  $line = '#EBE3D6';
@endphp
<!doctype html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="color-scheme" content="light only">
  <title>{{ $subject }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Jost:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body { margin: 0; padding: 0; width: 100% !important; -webkit-text-size-adjust: 100%; }
    @media (max-width: 620px) {
      .wrap { padding: 16px 10px !important; }
      .pad { padding-left: 24px !important; padding-right: 24px !important; }
      .content h1 { font-size: 30px !important; }
      .content th, .content td { display: block !important; width: 100% !important; padding-left: 0 !important; padding-right: 0 !important; }
      .content th { padding-top: 12px !important; padding-bottom: 2px !important; border-bottom: 0 !important; }
      .content td { padding-top: 0 !important; padding-bottom: 12px !important; }
    }
  </style>
</head>
<body style="margin:0; padding:0; background:{{ $bg }};">
  {{-- Inbox preview line --}}
  <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">{{ $preheader }}</div>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:{{ $bg }};">
    <tr>
      <td align="center" class="wrap" style="padding:40px 16px;">
        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background:#FFFFFF; border-radius:14px; overflow:hidden; border:1px solid {{ $line }};">
          <tr><td style="height:4px; line-height:4px; font-size:0; background:{{ $accent }};">&nbsp;</td></tr>

          @if ($logoSrc)
            <tr>
              <td class="pad" style="padding:30px 44px 26px; border-bottom:1px solid {{ $line }};">
                <img src="{{ $logoSrc }}" width="{{ $logoWidth }}" alt="{{ $site }}" style="display:block; width:{{ $logoWidth }}px; max-width:100%; height:auto; border:0;">
              </td>
            </tr>
          @endif

          <tr>
            <td class="pad content" style="padding:38px 44px 18px;">
              {!! $content !!}
            </td>
          </tr>

          @if ($footer !== '')
            <tr>
              <td class="pad" style="padding:22px 44px 28px; background:#FBF8F3; border-top:1px solid {{ $line }};">
                <p style="margin:0; font-family:{{ $sans }}; font-size:13px; line-height:1.7; color:#8A8580;">{!! nl2br(e($footer)) !!}</p>
              </td>
            </tr>
          @endif
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
