@extends('admin.layout')
@section('title', 'Email Templates')
@section('back', route('admin.dashboard'))

@section('content')
  @php
    $info = [
      'lead_alert' => 'Sent to your team (the addresses under SMTP Settings) when someone submits a form.',
      'auto_reply' => 'Sent to the visitor straight after they submit a form, if they gave an email address.',
      'lead_reply' => 'The layout and starting text for replies you send from a lead. You can change the message before sending.',
      'test' => 'Sent by the “Send test email” button under SMTP Settings.',
    ];
  @endphp
  <form method="post" action="{{ route('admin.mail.templates.update') }}" data-guard id="tpl-form">
    @csrf @method('PUT')
    <div class="adm-head">
      <div>
        <h1>Email &amp; SMTP</h1>
        <p>The design and wording of every email the website sends.</p>
      </div>
    </div>

    @include('admin.mail.tabs')

    <div class="grid-2">
      <div class="stack">
        @foreach ($tpls as $k => $t)
          <div class="card tplcard{{ $loop->first ? ' is-open' : '' }}" data-tpl="{{ $k }}">
            <div class="tplcard__row">
              <button type="button" class="tplcard__head" data-tpl-fold aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                <span class="tplcard__chev">@include('admin.partials.icon', ['name' => 'chevron'])</span>
                <span><h2>{{ $k === 'lead_alert' ? 'Admin: ' : ($k === 'test' ? 'System: ' : 'Visitor: ') }}{{ \App\Support\Mailer::TEMPLATE_NAMES[$k] }}</h2><p>{{ $info[$k] ?? '' }}</p></span>
              </button>
              <button type="button" class="btn btn--outline btn--sm" data-tpl-preview>@include('admin.partials.icon', ['name' => 'eye']) Preview</button>
            </div>
            <div class="card__body tplcard__body">@include('admin.fields.form', ['fields' => \App\Support\Mailer::templateFields($k), 'data' => $t, 'prefix' => 't[' . $k . ']'])</div>
          </div>
        @endforeach
      </div>

      <div class="card sticky">
        <div class="card__head"><h2>Placeholders</h2></div>
        <div class="card__body">
          <p class="muted small" style="margin-bottom: 14px">Type these in a subject or body; they are replaced when the email is sent. Click one to copy it.</p>
          <dl class="kv" style="grid-template-columns: 150px 1fr; font-size: 14px">
            @foreach ([
              'name' => 'Visitor’s name', 'email' => 'Visitor’s email', 'phone' => 'Visitor’s phone', 'type' => 'Buyer, landowner…',
              'interest' => 'Residence or land details', 'residence' => 'Residence chosen', 'about' => '“ about Aurelia” or nothing', 'pref' => 'Preferred contact',
              'message' => 'Their message', 'page' => 'Page the form was on', 'date' => 'Date and time', 'admin_link' => 'Link to the lead in admin',
              'reply' => 'Your typed reply (Reply to lead)', 'sender' => 'Your name (replies)', 'site' => 'Company name', 'site_url' => 'Website address',
              'admin_url' => 'Admin address', 'company_phone' => 'Your phone (Settings)', 'company_email' => 'Your email (Settings)', 'company_address' => 'Your address (Settings)',
            ] as $ph => $desc)
              <dt><button type="button" class="linkish mono" data-copy="{!! e('{' . '{ ' . $ph . ' }' . '}') !!}" title="Copy" style="letter-spacing: 0; text-transform: none; font: 400 13px/1.6 ui-monospace, Consolas, monospace">{!! e('{' . '{ ' . $ph . ' }' . '}') !!}</button></dt><dd>{{ $desc }}</dd>
            @endforeach
          </dl>
        </div>
      </div>
    </div>

    {{-- Sticky save bar --}}
    @include('admin.partials.savebar', ['label' => 'Save templates', 'note' => 'No unsaved changes.'])
  </form>
@endsection

@push('modals')
  <div class="modal mailpv" id="tpl-preview" hidden data-preview-url="{{ route('admin.mail.templates.preview') }}" data-send-url="{{ route('admin.mail.templates.send') }}">
    <div class="modal__veil" data-close-modal></div>
    <div class="mailpv__box" role="dialog" aria-modal="true" aria-labelledby="pv-subject">
      <div class="mailpv__bar">
        <span class="mailpv__dots" aria-hidden="true"><i></i><i></i><i></i></span>
        <span class="mailpv__title">Mail client · <span data-pv-name></span></span>
        <div class="mailpv__seg" role="group" aria-label="Preview size">
          <button type="button" class="is-on" data-pv-size="desktop">Desktop</button>
          <button type="button" data-pv-size="mobile">Mobile</button>
        </div>
        <button type="button" class="mailpv__x" data-close-modal aria-label="Close">✕</button>
      </div>
      <div class="mailpv__meta">
        <div class="mailpv__row"><h2 id="pv-subject" data-pv-subject></h2><time data-pv-date></time></div>
        <dl><dt>From</dt><dd data-pv-from></dd><dt>To</dt><dd data-pv-to></dd></dl>
      </div>
      <div class="mailpv__stage"><iframe title="Email preview" data-pv-frame></iframe></div>
      <div class="mailpv__foot">
        <span>Rendered by the server with sample values for every placeholder. Unsaved changes are included.</span>
        <div class="mailpv__send">
          <input type="email" value="{{ $sendTo }}" data-pv-to-input aria-label="Send the preview to">
          <button type="button" class="btn btn--primary btn--sm" data-pv-send>Send preview</button>
          <button type="button" class="btn btn--sm mailpv__close" data-close-modal>Close preview</button>
        </div>
      </div>
    </div>
  </div>
@endpush

@push('scripts')
<script>
(() => {
  document.addEventListener('click', e => {
    const h = e.target.closest('[data-tpl-fold]');
    if (!h) return;
    const card = h.closest('.tplcard');
    card.classList.toggle('is-open');
    h.setAttribute('aria-expanded', card.classList.contains('is-open'));
  });
  const form = document.getElementById('tpl-form'), state = document.querySelector('[data-save-state]');
  const dirty = () => { state.classList.add('is-dirty'); state.querySelector('span').textContent = 'You have unsaved changes.'; };
  form.addEventListener('input', dirty);
  form.addEventListener('change', dirty);
  form.addEventListener('click', e => { if (e.target.closest('[data-rep-add], [data-rep-remove], [data-rep-dup], [data-image-clear]')) setTimeout(dirty, 0); });
})();
(() => {
  const modal = document.getElementById('tpl-preview');
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const frame = modal.querySelector('[data-pv-frame]');
  let current = null;

  // Send this card's fields plus the design fields, so unsaved edits show.
  const body = card => {
    const fd = new FormData();
    fd.append('key', card.dataset.tpl);
    [card, document.querySelector('[data-design]')].filter(Boolean).forEach(box => box.querySelectorAll('input[name], textarea[name], select[name]').forEach(el => {
      if (el.type === 'checkbox' && !el.checked) return;
      fd.append(el.name, el.value);
    }));
    return fd;
  };
  const post = async (url, fd) => {
    const res = await fetch(url, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Something went wrong.'));
    return data;
  };
  const set = (sel, v) => { modal.querySelector(sel).textContent = v; };

  document.addEventListener('click', async e => {
    const b = e.target.closest('[data-tpl-preview]');
    if (b) {
      current = b.closest('[data-tpl]');
      try {
        const d = await post(modal.dataset.previewUrl, body(current));
        set('[data-pv-name]', d.name); set('[data-pv-subject]', d.subject); set('[data-pv-date]', d.date);
        set('[data-pv-from]', d.from); set('[data-pv-to]', d.to);
        frame.srcdoc = d.html;
        modal.hidden = false; document.body.style.overflow = 'hidden';
      } catch (err) { window.admToast(err.message, 'error'); }
      return;
    }
    const sz = e.target.closest('[data-pv-size]');
    if (sz) {
      modal.querySelectorAll('[data-pv-size]').forEach(x => x.classList.toggle('is-on', x === sz));
      modal.classList.toggle('is-mobile', sz.dataset.pvSize === 'mobile');
      return;
    }
    const s = e.target.closest('[data-pv-send]');
    if (s && current) {
      const fd = body(current);
      fd.append('send_to', modal.querySelector('[data-pv-to-input]').value);
      s.classList.add('is-busy');
      try { window.admToast((await post(modal.dataset.sendUrl, fd)).message); }
      catch (err) { window.admToast(err.message, 'error'); }
      s.classList.remove('is-busy');
    }
  });
})();
</script>
@endpush
