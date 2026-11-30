{{--
  A list of items (repeater / buttons). Items can be added, opened, reordered by drag, copied and removed.
  New items are built from the <template>; its index token is replaced in admin.js.
--}}
@php
  $sub = $f['type'] === 'buttons' ? \App\Cms\Widgets::buttonFields() : ($f['fields'] ?? []);
  $itemLabel = $f['item_label'] ?? ($f['type'] === 'buttons' ? 'label' : array_key_first($sub));
  $singular = $f['singular'] ?? ($f['type'] === 'buttons' ? 'Button' : \Illuminate\Support\Str::singular($f['label'] ?? 'Item'));
  $token = '__R' . $depth . '__';
@endphp
<div class="fld__label"><span>{{ $f['label'] ?? $key }}</span><span class="muted small">{{ count($value) }} {{ \Illuminate\Support\Str::plural('item', count($value)) }}</span></div>
<div class="rep" data-repeater data-name="{{ $name }}" data-token="{{ $token }}" data-item-label="{{ $itemLabel }}" data-singular="{{ $singular }}" @if (! empty($f['max'])) data-max="{{ $f['max'] }}" @endif>
  <div class="rep__list">
    @foreach ($value as $i => $row)
      @include('admin.fields.repeater-item', ['sub' => $sub, 'name' => $name, 'index' => $i, 'row' => is_array($row) ? $row : [], 'n' => $loop->iteration, 'depth' => $depth, 'open' => $loop->first])
    @endforeach
  </div>
  <template data-rep-template>@include('admin.fields.repeater-item', ['sub' => $sub, 'name' => $name, 'index' => $token, 'row' => \App\Cms\Widgets::defaultsFor($sub), 'n' => '', 'depth' => $depth, 'open' => true])</template>
  <button type="button" class="rep__add" data-rep-add>+ Add {{ strtolower($singular) }}</button>
</div>
