@extends('admin.layout')
@section('title', $def['label'] . ' · Pages')
@section('back', route('admin.pages.index'))

@section('content')
  <form method="post" action="{{ route('admin.settings.update', $group) }}" data-guard>
    @csrf @method('PUT')
    <div class="adm-head">
      <div>
        <p class="eyebrow">Pages · Shared on every page</p>
        <h1>{{ $def['label'] }}</h1>
        <p>{{ $def['description'] }}</p>
      </div>
    </div>

    <div class="tabs">
      @foreach ($parts as $k => $g)
        <a href="{{ route('admin.pages.shared', $k) }}" class="tab{{ $k === $group ? ' is-active' : '' }}">{{ $g['label'] }}</a>
      @endforeach
    </div>

    <div class="card">
      <div class="card__body">
        @include('admin.fields.form', ['fields' => $def['fields'], 'data' => $data, 'prefix' => 'data'])
      </div>
    </div>
    @include('admin.partials.savebar', ['label' => 'Save ' . strtolower($def['label']), 'note' => 'Shown on every page of the website. Changes go live as soon as you save.'])
  </form>
@endsection
