@extends('admin.layout')
@section('title', 'Menus · ' . ucfirst($tab))
@section('back', route('admin.dashboard'))

@section('content')
  <form method="post" action="{{ route('admin.menus.update', $tab) }}" data-guard>
    @csrf @method('PUT')
    <div class="adm-head">
      <div>
        <h1>Menus</h1>
        <p>Header navigation and footer links. Drag items to reorder.</p>
      </div>
    </div>

    <div class="tabs">
      <a href="{{ route('admin.menus.edit', 'header') }}" class="tab{{ $tab === 'header' ? ' is-active' : '' }}">Header</a>
      <a href="{{ route('admin.menus.edit', 'footer') }}" class="tab{{ $tab === 'footer' ? ' is-active' : '' }}">Footer</a>
    </div>

    <div>
      <div class="card" style="max-width: 1000px">
        @if ($tab === 'header')
          <div class="card__head"><div><h2>Main menu</h2><p>Shown in the header on every page and in the full-screen menu.</p></div></div>
        @else
          <div class="card__head"><div><h2>Footer links</h2><p>The residences in column 2 are added automatically from Residences.</p></div></div>
        @endif
        <div class="card__body">@include('admin.fields.form', ['fields' => $fields, 'data' => $data, 'prefix' => $group])</div>
      </div>
    </div>
    @include('admin.partials.savebar', ['label' => 'Save ' . $tab . ' menu'])
  </form>
@endsection
