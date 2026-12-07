{{--
  Neighbourhoods managed inside a page section ("Neighbourhoods list"), not on a page of their own.
  The same list feeds every page that shows it, so a change here shows on all of them.
  @param \App\Models\Page    $page
  @param \App\Models\Section $section
--}}
@php
  $nbItems = \App\Models\Neighbourhood::with('residence')->orderBy('sort')->orderBy('id')->get();
  $nbReturn = route('admin.pages.edit', $page) . '#s' . $section->id;
@endphp
<div class="wsec__extra">
  <div class="nb-manage__head">
    <div>
      <b>Neighbourhoods</b>
      <span class="muted small">The list in this section. Shared with every page that shows it; changes save straight away. Drag the handle to change the order.</span>
    </div>
    <button type="button" class="btn btn--outline btn--sm" data-open-modal="#nb-new">@include('admin.partials.icon', ['name' => 'plus']) New neighbourhood</button>
  </div>
  @if ($nbItems->isEmpty())
    <div class="empty">@include('admin.partials.icon', ['name' => 'map'])No neighbourhoods yet.</div>
  @else
    <div class="builder" data-sort-url="{{ route('admin.neighbourhoods.reorder') }}" data-sort-handle=".nb-handle">
      @foreach ($nbItems as $n)
        <div class="wcard{{ $n->is_published ? '' : ' is-hidden' }}" data-id="{{ $n->id }}" data-toggle-row data-open-row="#nb-{{ $n->id }}" style="cursor: pointer">
          <span class="nb-handle" title="Drag to reorder">@include('admin.partials.icon', ['name' => 'grip'])</span>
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
            @php($nbLive = $n->residence && $n->residence->is_published)
            <a href="{{ $nbLive ? route('residences.show', $n->residence->slug) : route('residences') }}" target="_blank" rel="noopener" class="icon-btn{{ $n->is_published ? '' : ' is-disabled' }}" title="{{ $nbLive ? 'View ' . $n->residence->name . ' on the website' : 'View on the website' }}">@include('admin.partials.icon', ['name' => 'eye'])</a>
            <form method="post" action="{{ route('admin.neighbourhoods.duplicate', $n) }}">@csrf<input type="hidden" name="_return" value="{{ $nbReturn }}"><button type="submit" class="icon-btn" title="Copy">@include('admin.partials.icon', ['name' => 'copy'])</button></form>
            <form method="post" action="{{ route('admin.neighbourhoods.destroy', $n) }}" data-confirm="Delete {{ $n->name }}?">
              @csrf @method('DELETE')
              <input type="hidden" name="_return" value="{{ $nbReturn }}">
              <button type="submit" class="icon-btn icon-btn--danger" title="Delete">@include('admin.partials.icon', ['name' => 'trash'])</button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>

@once
  @push('modals')
    @include('admin.neighbourhoods.modal', ['item' => new \App\Models\Neighbourhood(['is_published' => true]), 'modalId' => 'nb-new', 'return' => $nbReturn])
    @foreach ($nbItems as $n)
      @include('admin.neighbourhoods.modal', ['item' => $n, 'modalId' => 'nb-' . $n->id, 'return' => $nbReturn])
    @endforeach
  @endpush
  @push('scripts')
  <script>
  (() => {
    // Click anywhere on a neighbourhood row to open its pop-up (switch, handle and buttons keep their own job).
    document.addEventListener('click', e => {
      const row = e.target.closest('[data-open-row]');
      if (!row || e.target.closest('button, a, form, input, label, .rep__handle, .nb-handle')) return;
      const m = document.querySelector(row.dataset.openRow);
      if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; }
    });
    // After a failed save or a copy, reopen that pop-up.
    const again = @json(old('_modal'));
    if (again) { const m = document.getElementById(again); if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; } }
  })();
  </script>
  @endpush
@endonce
