{{-- View + reply pop-ups for one lead. @param Lead $l, bool $mailReady --}}
@php
  $digits = preg_replace('/\D+/', '', ($l->cc ?: '') . $l->phone);
  $tpl = \App\Support\Mailer::template('lead_reply');
  $mine = old('_modal') === 'lead-reply-' . $l->id; // refill only the pop-up that was submitted
@endphp

{{-- View --}}
<div class="modal" id="lead-view-{{ $l->id }}" hidden data-lead-view @if ($l->status === 'new') data-mark-url="{{ route('admin.leads.update', $l) }}" data-lead-id="{{ $l->id }}" @endif>
  <div class="modal__veil" data-close-modal></div>
  <div class="modal__box" style="width: min(760px, 100%)" role="dialog" aria-modal="true" aria-labelledby="lead-view-{{ $l->id }}-title">
    <div class="modal__head">
      <div>
        <p class="eyebrow" style="margin-bottom: 6px">{{ \App\Models\Lead::TYPES[$l->type] ?? $l->type }} · {{ $l->created_at->format('j M Y, H:i') }}</p>
        <h2 id="lead-view-{{ $l->id }}-title">{{ $l->name }}</h2>
      </div>
      <button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button>
    </div>
    <div class="modal__body">
      <dl class="kv">
        <dt>Phone</dt><dd>{{ $l->fullPhone() ?: '—' }}</dd>
        <dt>Email</dt><dd>@if ($l->email)<a class="linkish" href="mailto:{{ $l->email }}">{{ $l->email }}</a>@else — @endif</dd>
        <dt>Prefers</dt><dd>{{ $l->pref ? ucfirst($l->pref) : '—' }}</dd>
        @if ($l->type === 'landowner')
          <dt>Land</dt><dd>{{ $l->land_location ?: '—' }}</dd>
          <dt>Plot size</dt><dd>{{ $l->land_size ? $l->land_size . ' katha' : '—' }}</dd>
          <dt>Road width</dt><dd>{{ $l->road_width ? $l->road_width . ' ft' : '—' }}</dd>
        @else
          <dt>Residence</dt><dd>{{ $l->residence ?: '—' }}</dd>
        @endif
        <dt>Page</dt><dd class="mono">@if ($l->source)<a class="linkish" href="{{ url($l->source) }}" target="_blank" rel="noopener">{{ $l->source }}</a>@else — @endif</dd>
        <dt>Status</dt><dd>{{ \App\Models\Lead::STATUSES[$l->status] ?? $l->status }}</dd>
      </dl>
      <hr class="hr">
      <p class="eyebrow">Message</p>
      <p class="msg__body">{{ $l->message ?: 'No message.' }}</p>
      @if ($l->notes)
        <hr class="hr">
        <p class="eyebrow">Private notes</p>
        <p class="msg__body">{{ $l->notes }}</p>
      @endif
      @if (! empty($l->replies))
        <hr class="hr">
        <p class="eyebrow">Replies sent</p>
        <div class="thread">
          @foreach ($l->replies as $r)
            <div class="msg msg--out">
              <p class="msg__meta">{{ \Illuminate\Support\Carbon::parse($r['at'])->format('j M Y, H:i') }} · {{ $r['by'] }} · <b>{{ $r['subject'] }}</b></p>
              <p class="msg__body">{{ $r['body'] }}</p>
            </div>
          @endforeach
        </div>
      @endif
    </div>
    <div class="modal__foot">
      @if ($l->phone)
        <a class="btn btn--outline btn--sm" href="tel:{{ '+' . ltrim($digits, '+') }}">@include('admin.partials.icon', ['name' => 'phone']) Call</a>
        <a class="btn btn--outline btn--sm" href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener">@include('admin.partials.icon', ['name' => 'whatsapp']) WhatsApp</a>
      @endif
      @if ($l->email)
        <button type="button" class="btn btn--primary btn--sm" data-close-modal data-open-modal="#lead-reply-{{ $l->id }}">@include('admin.partials.icon', ['name' => 'reply']) Reply</button>
      @endif
    </div>
  </div>
</div>

{{-- Reply --}}
<div class="modal" id="lead-reply-{{ $l->id }}" hidden>
  <div class="modal__veil" data-close-modal></div>
  <form class="modal__box" style="width: min(760px, 100%)" method="post" action="{{ route('admin.leads.reply', $l) }}" role="dialog" aria-modal="true" aria-labelledby="lead-reply-{{ $l->id }}-title">
    @csrf
    <input type="hidden" name="_modal" value="lead-reply-{{ $l->id }}">
    <div class="modal__head">
      <div>
        <h2 id="lead-reply-{{ $l->id }}-title">Reply to {{ $l->name }}</h2>
        <p class="muted small" style="margin-top: 4px">{{ $l->email ? 'Sent from your SMTP account to ' . $l->email . ', in the branded email design.' : 'This person left no email address.' }}</p>
      </div>
      <button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button>
    </div>
    <div class="modal__body">
      @if ($mine && $errors->any())
        <div class="alert alert--error">@foreach ($errors->all() as $err)<div>{{ $err }}</div>@endforeach</div>
      @endif
      @if (! $l->email)
        <p class="note">No email address was given. Use Call or WhatsApp instead.</p>
      @else
        @unless ($mailReady)
          <p class="note note--warn" style="margin-bottom: 18px">Email is not set up yet. @if (auth()->user()->isSuperAdmin())<a class="linkish" href="{{ route('admin.mail.edit') }}">Add SMTP details</a>@else Ask a Super Admin to add SMTP details.@endif</p>
        @endunless
        <div class="form-grid">
          <div class="fld"><label for="rs-{{ $l->id }}">Subject</label><input id="rs-{{ $l->id }}" type="text" name="subject" value="{{ $mine ? old('subject') : \App\Support\Mailer::fill($tpl['subject'], $l) }}" required></div>
          <div class="fld"><label for="rb-{{ $l->id }}">Message</label><textarea id="rb-{{ $l->id }}" name="body" rows="9" required>{{ $mine ? old('body') : \App\Support\Mailer::fill($tpl['reply_text'] ?? '', $l) }}</textarea><p class="fld__help">Starting text comes from Email &amp; SMTP → Email Templates.</p></div>
        </div>
      @endif
    </div>
    <div class="modal__foot">
      <button type="button" class="btn btn--outline btn--sm" data-close-modal>Cancel</button>
      @if ($l->email)<button type="submit" class="btn btn--primary btn--sm" @disabled(! $mailReady)>Send reply @include('admin.partials.icon', ['name' => 'reply'])</button>@endif
    </div>
  </form>
</div>
