{{--
  Renders a whole field list.
  @param array  $fields  [key => field]
  @param array  $data    current values
  @param string $prefix  input name prefix, e.g. "data"
--}}
<div class="form-grid">
  @foreach ($fields as $key => $f)
    @include('admin.fields.field', [
      'f' => $f,
      'key' => $key,
      'name' => $prefix . '[' . $key . ']',
      'value' => array_key_exists($key, $data) ? $data[$key] : ($f['default'] ?? (in_array($f['type'], ['repeater', 'buttons'], true) ? [] : '')),
      'depth' => 0,
    ])
  @endforeach
</div>
