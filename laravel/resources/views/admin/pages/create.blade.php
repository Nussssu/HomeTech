@extends('admin.layout')
@section('title', 'New page')
@section('back', route('admin.pages.index'))

@section('content')
  <div class="adm-head">
    <div>
      <h1>New page</h1>
      <p>Give it a name. You’ll add widgets on the next screen; it stays hidden until you switch it on.</p>
    </div>
  </div>

  <form class="card" method="post" action="{{ route('admin.pages.store') }}" style="max-width: 720px">
    @csrf
    <div class="card__body form-grid">
      <div class="fld">
        <label for="title">Page name</label>
        <input id="title" type="text" name="title" value="{{ old('title') }}" required autofocus placeholder="e.g. Careers">
      </div>
      <div class="fld">
        <label for="slug">Web address</label>
        <div class="row" style="flex-wrap: nowrap; gap: 8px">
          <span class="muted nowrap">{{ rtrim(url('/'), '/') }}/</span>
          <input id="slug" type="text" name="slug" value="{{ old('slug') }}" data-slug-from="#title" placeholder="careers">
        </div>
        <p class="fld__help">Lowercase words joined by dashes. Leave empty to make it from the name.</p>
      </div>
    </div>
    <div class="card__foot">
      <a href="{{ route('admin.pages.index') }}" class="btn btn--outline">Cancel</a>
      <button type="submit" class="btn btn--primary">Create page</button>
    </div>
  </form>
@endsection
