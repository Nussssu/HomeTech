@extends('admin.layout')
@section('title', 'Settings · ' . $def['label'])
@section('back', route('admin.dashboard'))

@section('content')
  <form method="post" action="{{ route('admin.settings.update', $group) }}" data-guard>
    @csrf @method('PUT')
    <div class="adm-head">
      <div>
        <h1>Settings</h1>
        <p>Site-wide setup: logos, contact details and SEO. Page content (header, footer, forms) is edited under Pages.</p>
      </div>
    </div>

    <div class="tabs">
      @foreach ($groups as $k => $g)
        <a href="{{ route('admin.settings.edit', $k) }}" class="tab{{ $k === $group ? ' is-active' : '' }}">{{ $g['label'] }}</a>
      @endforeach
    </div>

    <div class="card">
      <div class="card__head"><div><h2>{{ $def['label'] }}</h2><p>{{ $def['description'] }}</p></div></div>
      <div class="card__body">
        @include('admin.fields.form', ['fields' => $def['fields'], 'data' => $data, 'prefix' => 'data'])
      </div>
    </div>
    @include('admin.partials.savebar', ['label' => 'Save ' . strtolower($def['label'])])
  </form>
@endsection
