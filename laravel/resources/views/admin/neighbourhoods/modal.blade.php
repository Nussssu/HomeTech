{{-- New / edit neighbourhood pop-up. @param Neighbourhood $item, string $modalId --}}
@php
  $nbFields = \App\Http\Controllers\Admin\NeighbourhoodController::fields();
  $mine = old('_modal') === $modalId; // only refill old input into the pop-up that was submitted
  $nbData = $mine ? (array) old('data', []) : ($item->exists ? $item->only(array_keys($nbFields)) : \App\Cms\Widgets::defaultsFor($nbFields));
@endphp
<div class="modal" id="{{ $modalId }}" hidden>
  <div class="modal__veil" data-close-modal></div>
  <form class="modal__box" style="width: min(820px, 100%)" method="post" action="{{ $item->exists ? route('admin.neighbourhoods.update', $item) : route('admin.neighbourhoods.store') }}" role="dialog" aria-modal="true" aria-labelledby="{{ $modalId }}-title">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <input type="hidden" name="_modal" value="{{ $modalId }}">
    @if (! empty($return))<input type="hidden" name="_return" value="{{ $return }}">@endif
    <div class="modal__head">
      <h2 id="{{ $modalId }}-title">{{ $item->exists ? 'Edit ' . $item->name : 'New neighbourhood' }}</h2>
      <button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button>
    </div>
    <div class="modal__body">
      @if ($mine && $errors->any())
        <div class="alert alert--error">@foreach ($errors->all() as $err)<div>{{ $err }}</div>@endforeach</div>
      @endif
      @include('admin.fields.form', ['fields' => $nbFields, 'data' => $nbData, 'prefix' => 'data'])
    </div>
    <div class="modal__foot">
      <button type="button" class="btn btn--outline btn--sm" data-close-modal>Cancel</button>
      <button type="submit" class="btn btn--primary btn--sm">{{ $item->exists ? 'Save neighbourhood' : 'Create neighbourhood' }}</button>
    </div>
  </form>
</div>
