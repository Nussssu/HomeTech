@extends('admin.layout')
@section('title', 'Residences')
@section('back', route('admin.dashboard'))

@section('content')
  <div class="adm-head">
    <div>
      <h1>Residences</h1>
      <p>Your projects. They appear on the home page, the Residences page, the footer and the enquiry forms.</p>
    </div>
    <div class="adm-head__actions">
      <a href="{{ route('admin.residences.create') }}" class="btn btn--primary">@include('admin.partials.icon', ['name' => 'plus']) New residence</a>
    </div>
  </div>

  <div class="stats stats--4">
    <div class="stat stat--top"><p class="stat__label">Total</p><p class="stat__n">{{ $stats['total'] }}</p></div>
    <div class="stat stat--top"><p class="stat__label">Published</p><p class="stat__n">{{ $stats['published'] }}</p></div>
    <div class="stat stat--top"><p class="stat__label">Ongoing</p><p class="stat__n">{{ $stats['ongoing'] }}</p></div>
    <div class="stat stat--top"><p class="stat__label">Upcoming</p><p class="stat__n">{{ $stats['upcoming'] }}</p></div>
  </div>

  <div class="card">
    @if ($residences->isEmpty())
      <div class="empty">@include('admin.partials.icon', ['name' => 'building'])No residences yet.</div>
    @else
      <div class="card__head"><p>Drag the handle to change the order they appear in on the website.</p></div>
      <div class="builder" style="padding: 16px" data-sort-url="{{ route('admin.residences.reorder') }}">
        @foreach ($residences as $r)
          <div class="wcard{{ $r->is_published ? '' : ' is-hidden' }}" data-id="{{ $r->id }}" data-toggle-row>
            <span class="rep__handle" title="Drag to reorder">@include('admin.partials.icon', ['name' => 'grip'])</span>
            <img class="tbl-thumb" src="{{ cms_img($r->image) }}" alt="">
            <div class="wcard__main">
              <a href="{{ route('admin.residences.edit', $r) }}">{{ $r->name }}</a>
              <span>{{ $r->location }} · <span class="mono">/residences/{{ $r->slug }}</span></span>
            </div>
            <span class="badge {{ $r->status === 'Ongoing' ? 'badge--live' : 'badge--umber' }}">{{ $r->status }}</span>
            <span class="badge {{ $r->is_published ? 'badge--live' : 'badge--muted' }}" data-status-badge data-on="Published" data-off="Draft">{{ $r->is_published ? 'Published' : 'Draft' }}</span>
            <label class="switch switch--labelled" title="Featured in the home page residences slider">
              <input type="checkbox" data-toggle-url="{{ route('admin.residences.feature', $r) }}" data-no-row @checked($r->is_featured) aria-label="Featured on the home page">
              <span class="switch__track"></span><span class="switch__text">Home</span>
            </label>
            <label class="switch switch--labelled" title="Published on the website">
              <input type="checkbox" data-toggle-url="{{ route('admin.residences.toggle', $r) }}" @checked($r->is_published) aria-label="Published">
              <span class="switch__track"></span><span class="switch__text">Live</span>
            </label>
            <div class="icon-row">
              <a href="{{ route('admin.residences.edit', $r) }}" class="icon-btn" title="Edit">@include('admin.partials.icon', ['name' => 'edit'])</a>
              <a href="{{ route('residences.show', $r->slug) }}" target="_blank" rel="noopener" class="icon-btn{{ $r->is_published ? '' : ' is-disabled' }}" title="View on the website">@include('admin.partials.icon', ['name' => 'eye'])</a>
              <form method="post" action="{{ route('admin.residences.duplicate', $r) }}">@csrf<button type="submit" class="icon-btn" title="Copy">@include('admin.partials.icon', ['name' => 'copy'])</button></form>
              <form method="post" action="{{ route('admin.residences.destroy', $r) }}" data-confirm="Delete {{ $r->name }}?" data-confirm-text="It disappears from every page, the footer and the forms. Neighbourhoods linked to it lose their link.">
                @csrf @method('DELETE')
                <button type="submit" class="icon-btn icon-btn--danger" title="Delete">@include('admin.partials.icon', ['name' => 'trash'])</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
@endsection
