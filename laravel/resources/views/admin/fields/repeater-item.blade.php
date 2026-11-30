<div class="rep__item{{ $open ? ' is-open' : '' }}" data-rep-item data-index="{{ $index }}">
  <div class="rep__bar">
    <span class="rep__handle" title="Drag to reorder">@include('admin.partials.icon', ['name' => 'grip'])</span>
    <button type="button" class="rep__title" data-rep-toggle><small data-rep-n>{{ $n }}</small><span data-rep-title-text></span></button>
    <button type="button" class="icon-btn" data-rep-toggle title="Open / close">@include('admin.partials.icon', ['name' => 'chevron', 'class' => 'rep__chev'])</button>
    <button type="button" class="icon-btn" data-rep-dup title="Copy">@include('admin.partials.icon', ['name' => 'copy'])</button>
    <button type="button" class="icon-btn icon-btn--danger" data-rep-remove title="Remove">@include('admin.partials.icon', ['name' => 'trash'])</button>
  </div>
  <div class="rep__body">
    <div class="form-grid">
      @foreach ($sub as $sk => $sf)
        @include('admin.fields.field', ['f' => $sf, 'key' => $sk, 'name' => $name . '[' . $index . '][' . $sk . ']', 'value' => $row[$sk] ?? ($sf['default'] ?? ''), 'depth' => $depth + 1])
      @endforeach
    </div>
  </div>
</div>
