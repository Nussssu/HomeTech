@extends('admin.layout')
@section('title', 'Leads')
@section('back', route('admin.dashboard'))

@section('content')
  @php($active = $filters['status'] ?? 'all')
  <div class="adm-head">
    <div>
      <h1>Leads</h1>
      <p>{{ $counts['all'] }} {{ \Illuminate\Support\Str::plural('submission', $counts['all']) }} from the website forms.</p>
    </div>
    <div class="adm-head__actions">
      <button type="button" class="btn btn--outline" data-open-modal="#lead-import">Import CSV</button>
      <a href="{{ route('admin.leads.export', request()->query()) }}" class="btn btn--outline">Export CSV</a>
    </div>
  </div>

  <div class="stats">
    @foreach ($stats as $s)
      <a href="{{ $s['url'] }}" class="stat stat--{{ $s['tone'] }}">
        <p class="stat__n">{{ $s['n'] }}</p>
        <p class="stat__label">{{ $s['label'] }}</p>
        <span class="stat__bar"></span>
      </a>
    @endforeach
  </div>

  <div class="ftabs">
    <a href="{{ route('admin.leads.index', array_merge(request()->except('status', 'page'), [])) }}" class="ftab{{ $active === 'all' ? ' is-active' : '' }}"><span class="dot dot--all"></span>Total <b>{{ $counts['all'] }}</b></a>
    @foreach (\App\Models\Lead::STATUSES as $k => $label)
      <a href="{{ route('admin.leads.index', array_merge(request()->except('page'), ['status' => $k])) }}" class="ftab{{ $active === $k ? ' is-active' : '' }}"><span class="dot dot--{{ $k }}"></span>{{ $label }} <b>{{ $counts[$k] }}</b></a>
    @endforeach
  </div>

  <form class="card filters" method="get" action="{{ route('admin.leads.index') }}">
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, email, phone or residence…" aria-label="Search">
    <select name="status" aria-label="Status" data-sel-class="sel--sm">
      <option value="">All statuses</option>
      @foreach (\App\Models\Lead::STATUSES as $k => $label)<option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $label }}</option>@endforeach
    </select>
    <select name="type" aria-label="Type">
      <option value="">All types</option>
      @foreach (\App\Models\Lead::TYPES as $k => $label)<option value="{{ $k }}" @selected(($filters['type'] ?? '') === $k)>{{ $label }}</option>@endforeach
    </select>
    <span class="filters__lbl">From</span>
    <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" aria-label="From date">
    <span class="filters__lbl">To</span>
    <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" aria-label="To date">
    <div class="row" style="gap: 8px; flex-wrap: nowrap">
      <button type="submit" class="btn btn--outline">Search</button>
      @if (array_filter($filters))<a href="{{ route('admin.leads.index') }}" class="btn btn--sm" title="Clear filters">Clear</a>@endif
    </div>
  </form>

  <div class="card">
    @if ($leads->isEmpty())
      <div class="empty">@include('admin.partials.icon', ['name' => 'inbox'])No leads match these filters.</div>
    @else
      <div class="table-wrap">
        <table class="tbl">
          <thead>
            <tr>
              <th class="w-check"><input type="checkbox" class="check" data-bulk-all aria-label="Select all"></th>
              <th>Name</th><th>Type</th><th>Interest</th><th>Source</th><th>Status</th><th>Submitted</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($leads as $l)
              <tr class="{{ $l->status === 'new' ? 'is-unread' : '' }}">
                <td class="w-check"><input type="checkbox" class="check" value="{{ $l->id }}" data-bulk-item aria-label="Select {{ $l->name }}"></td>
                <td>
                  <a href="{{ route('admin.leads.show', $l) }}" class="strong">{{ $l->name }}</a>
                  @if ($l->email)<span class="sub">{{ $l->email }}</span>@endif
                  <span class="sub">{{ $l->fullPhone() }}</span>
                </td>
                <td>{{ \App\Models\Lead::TYPES[$l->type] ?? $l->type }}</td>
                <td style="max-width: 220px">{{ \Illuminate\Support\Str::limit($l->interest(), 60) }}</td>
                <td class="mono">{{ $l->source ?: '—' }}</td>
                <td style="min-width: 170px">
                  <select data-lead-status="{{ route('admin.leads.update', $l) }}" data-sel-class="sel--status" data-status-sync aria-label="Status">
                    @foreach (\App\Models\Lead::STATUSES as $k => $label)<option value="{{ $k }}" @selected($l->status === $k)>{{ $label }}</option>@endforeach
                  </select>
                </td>
                <td class="nowrap">{{ $l->created_at->format('j M Y, H:i') }}</td>
                <td>
                  <div class="icon-row">
                    <button type="button" class="icon-btn" title="View" data-open-modal="#lead-view-{{ $l->id }}">@include('admin.partials.icon', ['name' => 'eye'])</button>
                    <button type="button" class="icon-btn" title="Reply" data-open-modal="#lead-reply-{{ $l->id }}">@include('admin.partials.icon', ['name' => 'reply'])</button>
                    <form method="post" action="{{ route('admin.leads.destroy', $l) }}" data-confirm="Delete this lead?" data-confirm-text="{{ $l->name }}’s enquiry will be removed permanently.">
                      @csrf @method('DELETE')
                      <button type="submit" class="icon-btn icon-btn--danger" title="Delete">@include('admin.partials.icon', ['name' => 'trash'])</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @include('admin.partials.pager', ['p' => $leads])
    @endif
  </div>

  <div class="bulk" data-bulk hidden>
    <form method="post" action="{{ route('admin.leads.bulk') }}" class="row" style="width: 100%">
      @csrf
      <span data-bulk-ids></span>
      <b><span data-bulk-count>0</span> selected</b>
      <select name="action" aria-label="Bulk action" data-sel-class="sel--sm">
        <option value="">Choose an action…</option>
        @foreach (\App\Models\Lead::STATUSES as $k => $label)<option value="{{ $k }}">Mark as {{ strtolower($label) }}</option>@endforeach
        <option value="delete">Delete</option>
      </select>
      <button type="submit" class="btn btn--primary btn--sm">Apply</button>
    </form>
  </div>
@endsection

@push('modals')
  @foreach ($leads as $l)
    @include('admin.leads.modals', ['l' => $l, 'mailReady' => $mailReady])
  @endforeach
  <div class="modal" id="lead-import" hidden>
    <div class="modal__veil" data-close-modal></div>
    <form class="modal__box modal__box--sm" method="post" action="{{ route('admin.leads.import') }}" enctype="multipart/form-data">
      @csrf
      <div class="modal__head"><h2>Import leads</h2><button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button></div>
      <div class="modal__body">
        <p class="muted" style="margin-bottom: 16px">Upload a CSV with a header row. Use the same columns as an export (only <b>name</b> is required).</p>
        <div class="fld"><input type="file" name="file" accept=".csv,text/csv" required class="input" style="padding-top: 11px"></div>
      </div>
      <div class="modal__foot">
        <button type="button" class="btn btn--outline btn--sm" data-close-modal>Cancel</button>
        <button type="submit" class="btn btn--primary btn--sm">Import</button>
      </div>
    </form>
  </div>
@endpush

@push('scripts')
<script>
(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-open-modal]');
    if (!b) return;
    // "Reply" inside the view pop-up: close the view first.
    const from = b.closest('.modal');
    if (from) from.hidden = true;
    // Opening a new lead marks it "In progress", like opening its page did.
    const m = document.querySelector(b.dataset.openModal);
    if (m && m.dataset.markUrl) {
      const fd = new FormData(); fd.append('_method', 'PATCH'); fd.append('status', 'in_progress');
      fetch(m.dataset.markUrl, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } }).then(r => {
        if (!r.ok) return;
        const sel = document.querySelector(`select[data-lead-status="${m.dataset.markUrl}"]`);
        if (sel) { sel.value = 'in_progress'; sel.dispatchEvent(new Event('cms:rebuild')); sel.closest('tr')?.classList.remove('is-unread'); }
        delete m.dataset.markUrl;
      });
    }
  }, true);
  // After a failed reply, reopen that pop-up so its errors show.
  const again = @json(old('_modal'));
  if (again) { const m = document.getElementById(again); if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; } }
})();
</script>
@endpush
