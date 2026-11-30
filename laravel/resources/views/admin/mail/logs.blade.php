@extends('admin.layout')
@section('title', 'Email Logs')
@section('back', route('admin.dashboard'))

@section('content')
  <div class="adm-head">
    <div>
      <h1>Email &amp; SMTP</h1>
      <p>Every email the website has tried to send, and whether it went through.</p>
    </div>
    @if ($counts['all'])
      <div class="adm-head__actions">
        <form method="post" action="{{ route('admin.mail.logs.clear') }}" data-confirm="Clear all email logs?" data-confirm-text="The emails themselves are not affected, only this history.">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn--outline">Clear logs</button>
        </form>
      </div>
    @endif
  </div>

  @include('admin.mail.tabs')

  <form class="card filters" method="get" action="{{ route('admin.mail.logs') }}">
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search recipient or subject…" aria-label="Search">
    <select name="status" aria-label="Status">
      <option value="">All results ({{ $counts['all'] }})</option>
      <option value="sent" @selected(($filters['status'] ?? '') === 'sent')>Sent ({{ $counts['sent'] }})</option>
      <option value="failed" @selected(($filters['status'] ?? '') === 'failed')>Failed ({{ $counts['failed'] }})</option>
    </select>
    <select name="template" aria-label="Email type">
      <option value="">All emails</option>
      @foreach (\App\Models\EmailLog::TEMPLATES as $k => $v)<option value="{{ $k }}" @selected(($filters['template'] ?? '') === $k)>{{ $v }}</option>@endforeach
    </select>
    <div class="row" style="gap: 8px; flex-wrap: nowrap">
      <button type="submit" class="btn btn--outline">Search</button>
      @if (array_filter($filters))<a href="{{ route('admin.mail.logs') }}" class="btn btn--sm">Clear</a>@endif
    </div>
  </form>

  <div class="card">
    @if ($logs->isEmpty())
      <div class="empty">@include('admin.partials.icon', ['name' => 'mail'])No emails sent yet.</div>
    @else
      <div class="table-wrap">
        <table class="tbl">
          <thead><tr><th>Sent</th><th>Email</th><th>To</th><th>Subject</th><th>Result</th><th></th></tr></thead>
          <tbody>
            @foreach ($logs as $log)
              <tr>
                <td class="nowrap">{{ $log->created_at->format('j M Y, H:i') }}</td>
                <td>{{ \App\Models\EmailLog::TEMPLATES[$log->template] ?? $log->template }}@if ($log->lead)<span class="sub"><a class="linkish" href="{{ route('admin.leads.show', $log->lead) }}">{{ $log->lead->name }}</a></span>@endif</td>
                <td style="max-width: 220px; word-break: break-word">{{ $log->to }}</td>
                <td style="max-width: 280px">{{ \Illuminate\Support\Str::limit($log->subject, 70) }}</td>
                <td>
                  @if ($log->status === 'sent')<span class="badge badge--live">Sent</span>
                  @elseif ($log->status === 'failed')<span class="badge" style="border-color: rgba(179,38,30,.35); color: var(--danger)">Failed</span>
                  @else<span class="badge badge--muted">{{ ucfirst($log->status) }}</span>@endif
                </td>
                <td><button type="button" class="icon-btn" title="View" data-open-modal="#log-{{ $log->id }}">@include('admin.partials.icon', ['name' => 'eye'])</button></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @include('admin.partials.pager', ['p' => $logs])
    @endif
  </div>
@endsection

@push('modals')
  @foreach ($logs as $log)
    <div class="modal" id="log-{{ $log->id }}" hidden>
      <div class="modal__veil" data-close-modal></div>
      <div class="modal__box" style="width: min(720px, 100%)" role="dialog" aria-modal="true">
        <div class="modal__head"><h2>{{ $log->subject }}</h2><button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button></div>
        <div class="modal__body">
          <dl class="kv" style="margin-bottom: 18px">
            <dt>To</dt><dd>{{ $log->to }}</dd>
            <dt>Sent</dt><dd>{{ $log->created_at->format('j M Y, H:i:s') }}{{ $log->user ? ' by ' . $log->user->name : '' }}</dd>
            <dt>Result</dt><dd>{{ ucfirst($log->status) }}</dd>
          </dl>
          @if ($log->error)<p class="alert alert--error" style="word-break: break-word">{{ $log->error }}</p>@endif
          <div class="msg"><p class="msg__body">{{ $log->body }}</p></div>
        </div>
      </div>
    </div>
  @endforeach
@endpush
