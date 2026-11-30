@extends('admin.layout')
@section('title', 'Neighbourhoods')
@section('back', route('admin.dashboard'))

@section('content')
  <div class="adm-head">
    <div>
      <h1>Neighbourhoods</h1>
      <p>The “Dhaka’s most coveted neighbourhoods” list on the home and Residences pages.</p>
    </div>
    <div class="adm-head__actions">
      <button type="button" class="btn btn--primary" data-open-modal="#nb-new">@include('admin.partials.icon', ['name' => 'plus']) New neighbourhood</button>
    </div>
  </div>

  <div class="card">
    @if ($items->isEmpty())
      <div class="empty">@include('admin.partials.icon', ['name' => 'map'])No neighbourhoods yet.</div>
    @else
      <div class="card__head"><p>Drag the handle to change the order.</p></div>
      <div class="builder" style="padding: 16px" data-sort-url="{{ route('admin.neighbourhoods.reorder') }}">
        @foreach ($items as $n)
          <div class="wcard{{ $n->is_published ? '' : ' is-hidden' }}" data-id="{{ $n->id }}" data-toggle-row data-open-row="#nb-{{ $n->id }}" style="cursor: pointer">
            <span class="rep__handle" title="Drag to reorder">@include('admin.partials.icon', ['name' => 'grip'])</span>
            <span class="wcard__n" data-n>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            <img class="tbl-thumb" src="{{ cms_img($n->image) }}" alt="">
            <div class="wcard__main">
              <button type="button" class="linkish" style="color: var(--ink); font-weight: 500; font-size: 15.5px" data-open-modal="#nb-{{ $n->id }}">{{ $n->name }}</button>
              <span>{{ $n->info }}{{ $n->residence ? ' · links to ' . $n->residence->name : '' }}</span>
            </div>
            <label class="switch" title="Shown on the website">
              <input type="checkbox" data-toggle-url="{{ route('admin.neighbourhoods.toggle', $n) }}" @checked($n->is_published) aria-label="Shown">
              <span class="switch__track"></span>
            </label>
            <div class="icon-row">
              <button type="button" class="icon-btn" title="Edit" data-open-modal="#nb-{{ $n->id }}">@include('admin.partials.icon', ['name' => 'edit'])</button>
              <form method="post" action="{{ route('admin.neighbourhoods.destroy', $n) }}" data-confirm="Delete {{ $n->name }}?">
                @csrf @method('DELETE')
                <button type="submit" class="icon-btn icon-btn--danger" title="Delete">@include('admin.partials.icon', ['name' => 'trash'])</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
@endsection

@push('modals')
  @include('admin.neighbourhoods.modal', ['item' => new \App\Models\Neighbourhood(['is_published' => true]), 'modalId' => 'nb-new'])
  @foreach ($items as $n)
    @include('admin.neighbourhoods.modal', ['item' => $n, 'modalId' => 'nb-' . $n->id])
  @endforeach
@endpush

@push('scripts')
<script>
(() => {
  // Click anywhere on a card to open its pop-up (switch, handle and buttons keep their own job).
  document.addEventListener('click', e => {
    const row = e.target.closest('[data-open-row]');
    if (!row || e.target.closest('button, a, form, input, label, .rep__handle')) return;
    const m = document.querySelector(row.dataset.openRow);
    if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; }
  });
  // After a failed save, reopen the pop-up that was submitted so its errors show.
  const again = @json(old('_modal'));
  if (again) { const m = document.getElementById(again); if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; } }
})();
</script>
@endpush
