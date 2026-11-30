@extends('admin.layout')
@section('title', 'Pages')
@section('back', route('admin.dashboard'))

@section('content')
  <div class="adm-head">
    <div>
      <h1>Pages</h1>
      <p>Every page on the site. Build each one from widgets, and set its SEO.</p>
    </div>
    <div class="adm-head__actions">
      <a href="{{ route('admin.pages.create') }}" class="btn btn--primary">@include('admin.partials.icon', ['name' => 'plus']) New page</a>
    </div>
  </div>

  <div class="stats stats--4">
    <div class="stat stat--top"><p class="stat__label">Total pages</p><p class="stat__n">{{ $stats['total'] }}</p></div>
    <div class="stat stat--top"><p class="stat__label">Published</p><p class="stat__n">{{ $stats['published'] }}</p></div>
    <div class="stat stat--top"><p class="stat__label">Hidden</p><p class="stat__n">{{ $stats['hidden'] }}</p></div>
    <div class="stat stat--top">
      <p class="stat__label">Last edited</p>
      <p class="stat__n" style="font-size: 28px">{{ $last ? $last->updated_at->diffForHumans() : '—' }}</p>
      @if ($last)<p class="stat__sub">{{ $last->title }} · {{ $last->updated_at->format('j M Y, H:i') }}</p>@endif
    </div>
  </div>

  <div class="card">
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Page</th><th>URL</th><th>Sections</th><th>Status</th><th>Visibility</th><th>Action</th></tr></thead>
        <tbody>
          @foreach ($pages as $p)
            <tr data-toggle-row data-href="{{ route('admin.pages.edit', $p) }}">
              <td>
                <a href="{{ route('admin.pages.edit', $p) }}" class="strong">{{ $p->title }}</a>
                @if ($p->template !== 'page')<span class="sub">{{ \App\Models\Page::TEMPLATES[$p->template] }} layout</span>@endif
              </td>
              <td class="mono">{{ $p->path() }}</td>
              <td>{{ $p->sections_count }}</td>
              <td><span class="badge {{ $p->is_published ? 'badge--live' : 'badge--muted' }}" data-status-badge>{{ $p->is_published ? 'Published' : 'Hidden' }}</span></td>
              <td>
                <label class="switch{{ $p->key === 'home' ? ' is-locked' : '' }}" title="{{ $p->key === 'home' ? 'The home page is always live' : 'Show or hide this page on the website' }}">
                  <input type="checkbox" data-toggle-url="{{ route('admin.pages.toggle', $p) }}" @checked($p->is_published) @disabled($p->key === 'home') aria-label="Visible on the website">
                  <span class="switch__track"></span>
                </label>
              </td>
              <td>
                <div class="icon-row">
                  <a href="{{ route('admin.pages.edit', $p) }}" class="icon-btn" title="Edit">@include('admin.partials.icon', ['name' => 'edit'])</a>
                  <a href="{{ $p->url() }}" target="_blank" rel="noopener" class="icon-btn" title="View on the website">@include('admin.partials.icon', ['name' => 'eye'])</a>
                  <form method="post" action="{{ route('admin.pages.duplicate', $p) }}">
                    @csrf
                    <button type="submit" class="icon-btn{{ $p->template !== 'page' ? ' is-disabled' : '' }}" title="{{ $p->template !== 'page' ? 'This layout cannot be copied' : 'Copy' }}">@include('admin.partials.icon', ['name' => 'copy'])</button>
                  </form>
                  <form method="post" action="{{ route('admin.pages.destroy', $p) }}" data-confirm="Delete “{{ $p->title }}”?" data-confirm-text="The page and all its widgets are removed permanently.">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon-btn icon-btn--danger{{ $p->is_system ? ' is-disabled' : '' }}" title="{{ $p->is_system ? 'Built-in pages cannot be deleted' : 'Delete' }}">@include('admin.partials.icon', ['name' => 'trash'])</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
