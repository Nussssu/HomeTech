{{--
  One form field built from a schema entry.
  @param array  $f      field definition (type, label, help, options, width, placeholder …)
  @param string $key    field key
  @param string $name   input name, e.g. data[items][3][title]
  @param mixed  $value  current value
  @param int    $depth  repeater nesting depth
--}}
@php
  $type = $f['type'];
  $depth = $depth ?? 0;
  $id = 'f' . substr(md5($name . uniqid('', true)), 0, 12); // unique even when several forms share field names
  $cls = 'fld fld--' . $type . (! empty($f['width']) && ! in_array($type, ['repeater', 'buttons'], true) ? ' fld--' . $f['width'] : '');
  $errKey = str_replace(['[', ']'], ['.', ''], $name);
@endphp
<div class="{{ $cls }}">
  @switch($type)
    @case('toggle')
      <label class="switch" style="margin-top: {{ ! empty($f['width']) ? '30px' : '0' }}">
        <input type="checkbox" name="{{ $name }}" value="1" data-key="{{ $key }}" @checked((bool) $value)>
        <span class="switch__track"></span>
        <span>{{ $f['label'] ?? $key }}</span>
      </label>
      @break

    @case('repeater')
    @case('buttons')
      @include('admin.fields.repeater', ['f' => $f, 'key' => $key, 'name' => $name, 'value' => is_array($value) ? $value : [], 'depth' => $depth])
      @break

    @case('image')
      <label for="{{ $id }}">{{ $f['label'] ?? $key }}</label>
      @php($empty = view('admin.partials.icon', ['name' => 'image'])->render())
      <div class="img-field" data-image-field data-empty-icon="{{ $empty }}">
        <div class="img-field__thumb" data-image-thumb>@if ($value)<img src="{{ cms_img($value) }}" alt="">@else{!! $empty !!}@endif</div>
        <div class="img-field__meta">
          <span class="img-field__path" data-image-path>{{ $value ?: 'No image selected' }}</span>
          <input type="hidden" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" data-image-input data-key="{{ $key }}">
          <div class="img-field__btns">
            <button type="button" class="btn btn--outline btn--sm" data-image-pick>{{ $value ? 'Change' : 'Choose image' }}</button>
            <button type="button" class="btn btn--sm" style="color: var(--danger)" data-image-clear @if (! $value) hidden @endif>Remove</button>
          </div>
        </div>
      </div>
      @break

    @case('select')
      <label for="{{ $id }}">{{ $f['label'] ?? $key }}</label>
      <select id="{{ $id }}" name="{{ $name }}" data-key="{{ $key }}">
        @foreach ($f['options'] ?? [] as $ov => $ol)
          <option value="{{ $ov }}" @selected((string) $value === (string) $ov)>{{ $ol }}</option>
        @endforeach
      </select>
      @break

    @case('textarea')
    @case('htmlarea')
      <label for="{{ $id }}">{{ $f['label'] ?? $key }} @if ($type === 'htmlarea')<span class="muted small">italic: &lt;em&gt;…&lt;/em&gt;</span>@endif</label>
      <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 3 }}" data-key="{{ $key }}" placeholder="{{ $f['placeholder'] ?? '' }}" @if (! empty($f['code'])) class="code" spellcheck="false" @endif>{{ $value }}</textarea>
      @break

    @default
      <label for="{{ $id }}">{{ $f['label'] ?? $key }} @if ($type === 'html')<span class="muted small">italic: &lt;em&gt;…&lt;/em&gt;</span>@endif</label>
      <input id="{{ $id }}" type="{{ $type === 'number' ? 'number' : 'text' }}" @if ($type === 'number') step="any" @endif name="{{ $name }}" value="{{ $value }}" data-key="{{ $key }}"
        placeholder="{{ $f['placeholder'] ?? ($type === 'url' ? '/contact, #section, https://…' : '') }}" @if ($type === 'url') list="cms-links" autocomplete="off" @endif>
  @endswitch

  @if (! empty($f['help']))<p class="fld__help">{{ $f['help'] }}</p>@endif
  @error($errKey)<p class="fld__error">{{ $message }}</p>@enderror
</div>
