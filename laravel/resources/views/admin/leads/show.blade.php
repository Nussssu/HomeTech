@extends('admin.layout')
@section('title', $lead->name)
@section('back', route('admin.leads.index'))

@section('content')
  <div class="adm-head">
    <div>
      <p class="eyebrow">{{ \App\Models\Lead::TYPES[$lead->type] ?? $lead->type }} · {{ $lead->created_at->format('j M Y, H:i') }}</p>
      <h1>{{ $lead->name }}</h1>
      <p>{{ $lead->interest() }}</p>
    </div>
    <div class="adm-head__actions">
      @if ($prev)<a href="{{ route('admin.leads.show', $prev) }}" class="btn btn--outline btn--sm">‹ Newer</a>@endif
      @if ($next)<a href="{{ route('admin.leads.show', $next) }}" class="btn btn--outline btn--sm">Older ›</a>@endif
      <form method="post" action="{{ route('admin.leads.destroy', $lead) }}" data-confirm="Delete this lead?" data-confirm-text="This cannot be undone.">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn--danger btn--sm">Delete</button>
      </form>
    </div>
  </div>

  <div class="grid-2">
    <div class="stack">
      <div class="card">
        <div class="card__head"><h2>Enquiry</h2></div>
        <div class="card__body">
          <dl class="kv">
            <dt>Phone</dt><dd>{{ $lead->fullPhone() ?: '—' }}</dd>
            <dt>Email</dt><dd>@if ($lead->email)<a class="linkish" href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>@else — @endif</dd>
            <dt>Prefers</dt><dd>{{ $lead->pref ? ucfirst($lead->pref) : '—' }}</dd>
            @if ($lead->type === 'landowner')
              <dt>Land</dt><dd>{{ $lead->land_location ?: '—' }}</dd>
              <dt>Plot size</dt><dd>{{ $lead->land_size ? $lead->land_size . ' katha' : '—' }}</dd>
              <dt>Road width</dt><dd>{{ $lead->road_width ? $lead->road_width . ' ft' : '—' }}</dd>
            @else
              <dt>Residence</dt><dd>{{ $lead->residence ?: '—' }}</dd>
            @endif
            <dt>Page</dt><dd class="mono">@if ($lead->source)<a class="linkish" href="{{ url($lead->source) }}" target="_blank" rel="noopener">{{ $lead->source }}</a>@else — @endif</dd>
          </dl>
          <hr class="hr">
          <p class="eyebrow">Message</p>
          <p class="msg__body">{{ $lead->message ?: 'No message.' }}</p>
        </div>
      </div>

      <div class="card" id="reply">
        <div class="card__head">
          <div><h2>Reply</h2><p>{{ $lead->email ? 'Sent from your SMTP account to ' . $lead->email . '.' : 'This person left no email. Use the call or WhatsApp buttons.' }}</p></div>
        </div>
        <div class="card__body">
          @if (! empty($lead->replies))
            <div class="thread" style="margin-bottom: 22px">
              @foreach ($lead->replies as $r)
                <div class="msg msg--out">
                  <p class="msg__meta">{{ \Illuminate\Support\Carbon::parse($r['at'])->format('j M Y, H:i') }} · {{ $r['by'] }} · <b>{{ $r['subject'] }}</b></p>
                  <p class="msg__body">{{ $r['body'] }}</p>
                </div>
              @endforeach
            </div>
          @endif

          @if ($lead->email)
            @unless ($mailReady)
              <p class="note note--warn" style="margin-bottom: 18px">Email is not set up yet. @if (auth()->user()->isSuperAdmin())<a class="linkish" href="{{ route('admin.mail.edit') }}">Add SMTP details</a>@else Ask a Super Admin to add SMTP details.@endif</p>
            @endunless
            <form method="post" action="{{ route('admin.leads.reply', $lead) }}" class="form-grid">
              @csrf
              @php($tpl = \App\Support\Mailer::template('lead_reply'))
              <div class="fld"><label for="subject">Subject</label><input id="subject" type="text" name="subject" value="{{ old('subject', \App\Support\Mailer::fill($tpl['subject'], $lead)) }}" required></div>
              <div class="fld"><label for="body">Message</label><textarea id="body" name="body" rows="8" required>{{ old('body', \App\Support\Mailer::fill($tpl['reply_text'] ?? '', $lead)) }}</textarea><p class="fld__help">Starting text comes from Email &amp; SMTP → Email Templates.</p></div>
              <div class="fld"><button type="submit" class="btn btn--primary" @disabled(! $mailReady)>Send reply @include('admin.partials.icon', ['name' => 'reply'])</button></div>
            </form>
          @endif
        </div>
      </div>
    </div>

    <div class="stack sticky">
      <div class="card">
        <div class="card__head"><h2>Status</h2></div>
        <form class="card__body form-grid" method="post" action="{{ route('admin.leads.update', $lead) }}">
          @csrf @method('PATCH')
          <div class="fld">
            <label for="status">Status</label>
            <select id="status" name="status">
              @foreach (\App\Models\Lead::STATUSES as $k => $label)<option value="{{ $k }}" @selected($lead->status === $k)>{{ $label }}</option>@endforeach
            </select>
          </div>
          <div class="fld">
            <label for="notes">Private notes</label>
            <textarea id="notes" name="notes" rows="5" placeholder="Only your team sees this.">{{ $lead->notes }}</textarea>
          </div>
          <div class="fld"><button type="submit" class="btn btn--dark btn--block">Save</button></div>
        </form>
      </div>
      <div class="card">
        <div class="card__head"><h2>Quick contact</h2></div>
        <div class="card__body" style="display: grid; gap: 10px">
          @php($digits = preg_replace('/\D+/', '', ($lead->cc ?: '') . $lead->phone))
          @if ($lead->phone)
            <a class="btn btn--outline btn--block" href="tel:{{ '+' . ltrim($digits, '+') }}">@include('admin.partials.icon', ['name' => 'phone']) Call</a>
            <a class="btn btn--outline btn--block" href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener">@include('admin.partials.icon', ['name' => 'whatsapp']) WhatsApp</a>
          @endif
          @if ($lead->email)<a class="btn btn--outline btn--block" href="mailto:{{ $lead->email }}">@include('admin.partials.icon', ['name' => 'mail']) Email app</a>@endif
          <p class="muted small" style="margin-top: 6px">Sent from {{ $lead->ip ?: 'unknown IP' }}</p>
        </div>
      </div>
    </div>
  </div>
@endsection
