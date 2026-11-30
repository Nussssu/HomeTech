@extends('admin.layout')
@section('title', 'Audit logs')
@section('back', route('admin.dashboard'))

@section('content')
  @php
    $tone = fn ($a) => match ($a) {
      'created', 'received', 'sent', 'imported' => 'badge--live',
      'deleted', 'failed', 'failed_sign_in' => 'badge--danger',
      'signed_in', 'signed_out' => 'badge--umber',
      default => 'badge--muted',
    };
  @endphp
  <div class="adm-head">
    <div>
      <h1>Audit logs</h1>
      <p>Chronological audit trail of customer inquiries, emails, sign-ins and every change made in the admin.</p>
    </div>
    <div class="adm-head__actions">
      <form method="post" action="{{ route('admin.audit.clear') }}" data-confirm="Clear all audit logs?" data-confirm-text="Every recorded event is deleted permanently. This cannot be undone.">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn--danger" @disabled(! $stats[0][1])>@include('admin.partials.icon', ['name' => 'trash']) Clear all</button>
      </form>
    </div>
  </div>

  <div class="stats stats--4">
    @foreach ($stats as [$label, $n, $color])
      <div class="stat stat--top stat--plain"><p class="stat__label">{{ $label }}</p><p class="stat__n stat__n--{{ $color }}">{{ $n }}</p></div>
    @endforeach
  </div>

  <div class="audit-bar">
    <nav class="seg" aria-label="Filter by area">
      <a href="{{ route('admin.audit.index', array_filter(['q' => $q])) }}" class="{{ ! $category ? 'is-on' : '' }}">All activity</a>
      @foreach (\App\Models\AuditLog::CATEGORIES as $k => $v)
        <a href="{{ route('admin.audit.index', array_filter(['category' => $k, 'q' => $q])) }}" class="{{ $category === $k ? 'is-on' : '' }}">{{ $v }}</a>
      @endforeach
    </nav>
    <form method="get" action="{{ route('admin.audit.index') }}" class="audit-search">
      @if ($category)<input type="hidden" name="category" value="{{ $category }}">@endif
      <input type="search" name="q" value="{{ $q }}" class="input" placeholder="Filter audit logs…" aria-label="Filter audit logs">
      <button type="submit" class="btn btn--outline btn--sm">Search</button>
      <a href="{{ route('admin.audit.index') }}" class="btn btn--sm audit-clear">Clear</a>
    </form>
  </div>

  <div class="card">
    <div class="card__head"><div><h2>Event stream</h2><p>Live events recorded by the admin, the website forms and the mail system.</p></div></div>
    @if ($logs->isEmpty())
      <div class="empty">@include('admin.partials.icon', ['name' => 'shield'])No events {{ $q || $category ? 'match this filter' : 'recorded yet' }}.</div>
    @else
      <div class="table-wrap">
        <table class="tbl">
          <thead><tr><th>User</th><th>Action</th><th>Module</th><th>Description</th><th>IP</th><th>When</th><th></th></tr></thead>
          <tbody>
            @foreach ($logs as $log)
              <tr data-open-row="#ev-{{ $log->id }}" style="cursor: pointer">
                <td class="nowrap"><span class="avatar">{{ $log->initials() }}</span>{{ $log->user_name }}</td>
                <td><span class="badge {{ $tone($log->action) }}">{{ str_replace('_', ' ', $log->action) }}</span></td>
                <td><span class="strong" style="font-size: 15px">{{ $log->module }}</span><span class="sub caps">{{ \App\Models\AuditLog::CATEGORIES[$log->category] ?? $log->category }}</span></td>
                <td style="max-width: 360px"><span style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap">{{ $log->description }}</span><span class="sub" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap">{{ $log->detailLine() }}</span></td>
                <td class="mono">{{ $log->ip ?: '—' }}</td>
                <td class="nowrap">{{ $log->created_at?->diffForHumans() }}<span class="sub mono">{{ $log->created_at?->format('Y-m-d H:i:s') }}</span></td>
                <td><button type="button" class="icon-btn" title="Details" data-open-modal="#ev-{{ $log->id }}">@include('admin.partials.icon', ['name' => 'eye'])</button></td>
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
    <div class="modal" id="ev-{{ $log->id }}" hidden>
      <div class="modal__veil" data-close-modal></div>
      <div class="modal__box" style="width: min(680px, 100%)" role="dialog" aria-modal="true">
        <div class="modal__head"><h2>{{ $log->description }}</h2><button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button></div>
        <div class="modal__body">
          <dl class="kv">
            <dt>User</dt><dd>{{ $log->user_name }}</dd>
            <dt>Action</dt><dd>{{ ucfirst(str_replace('_', ' ', $log->action)) }}</dd>
            <dt>Module</dt><dd>{{ $log->module }} · {{ \App\Models\AuditLog::CATEGORIES[$log->category] ?? $log->category }}</dd>
            <dt>When</dt><dd>{{ $log->created_at?->format('j M Y, H:i:s') }}</dd>
            <dt>IP address</dt><dd class="mono">{{ $log->ip ?: '—' }}</dd>
            @if ($log->user_agent)<dt>Browser</dt><dd class="small muted">{{ $log->user_agent }}</dd>@endif
          </dl>
          @if (! empty($log->details))
            <hr class="hr">
            <p class="eyebrow">Details</p>
            <dl class="kv">
              @foreach ($log->details as $k => $v)
                <dt>{{ str_replace('_', ' ', $k) }}</dt>
                <dd>@if (is_array($v) && array_key_exists('from', $v)){{ \App\Models\AuditLog::short($v['from']) }} <span class="muted">→</span> <b>{{ \App\Models\AuditLog::short($v['to']) }}</b>@else{{ is_array($v) ? json_encode($v) : (is_bool($v) ? ($v ? 'on' : 'off') : $v) }}@endif</dd>
              @endforeach
            </dl>
          @endif
        </div>
      </div>
    </div>
  @endforeach
@endpush

@push('scripts')
<script>
  document.addEventListener('click', e => {
    const row = e.target.closest('[data-open-row]');
    if (!row || e.target.closest('button, a, form')) return;
    const m = document.querySelector(row.dataset.openRow);
    if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; }
  });
</script>
@endpush
