@extends('admin.layout')
@section('title', 'Media Library')
@section('back', route('admin.dashboard'))

@section('content')
  <div class="adm-head">
    <div>
      <h1>Media Library</h1>
      <p>Upload, organise and reuse images, videos, GIFs and documents.</p>
    </div>
    <div class="adm-head__actions">
      <button type="button" class="btn btn--primary" onclick="document.querySelector('#main-drop input[type=file]').click()">@include('admin.partials.icon', ['name' => 'upload']) Upload media</button>
    </div>
  </div>

  <div class="stats stats--4">
    @foreach ([['Total files', $stats['total'], 'bag'], ['Storage used', $stats['storage'], 'database'], ['Images', $stats['images'], 'image'], ['Used on the site', $stats['used'], 'box']] as [$label, $n, $ico])
      <div class="stat stat--icon">
        <div class="stat__row"><p class="stat__label">{{ $label }}</p><span class="stat__ico">@include('admin.partials.icon', ['name' => $ico])</span></div>
        <p class="stat__n">{{ $n }}</p>
      </div>
    @endforeach
  </div>

  <div class="card">
    <div class="card__head">
      <h2 style="font: 500 16px/1.2 var(--f-body); letter-spacing: 0; text-transform: none">Upload to category</h2>
      <div class="chips" data-cat-chips>
        @foreach (\App\Models\Media::CATEGORIES as $k => $v)
          <button type="button" class="chip{{ $k === 'other' ? ' is-active' : '' }}" data-cat="{{ $k }}">{{ $v }}</button>
        @endforeach
      </div>
      <input type="hidden" value="other" data-upload-category>
    </div>
    <div class="card__body">
      <div class="dropzone" id="main-drop" data-dropzone="{{ route('admin.media.store') }}" data-list="#uploads" data-reload>
        <input type="file" multiple hidden accept="image/*,video/mp4,video/webm,video/quicktime,.pdf,.doc,.docx">
        <span class="dropzone__ico">@include('admin.partials.icon', ['name' => 'upload'])</span>
        <h3>Drag &amp; drop media here</h3>
        <p>or click to browse your device · goes to <b data-cat-label>Other</b></p>
        <button type="button" class="btn btn--outline btn--sm" data-browse>Choose files</button>
        <p class="muted small" style="margin: 14px 0 0">Images, GIFs, MP4/WebM video, PDF and Word · up to {{ $maxUpload }} per file on this server</p>
      </div>
      <div class="uploads" id="uploads"></div>
    </div>
  </div>

  <div class="card">
    <form class="card__head" method="get" action="{{ route('admin.media.index') }}">
      <h2>Library</h2>
      <div class="row" style="flex: 1; justify-content: flex-end">
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="input" placeholder="Search files…" style="max-width: 260px; height: 42px">
        <div style="width: 190px">
          <select name="category" aria-label="Category" data-sel-class="sel--sm" onchange="this.form.submit()">
            <option value="">All categories</option>
            @foreach (\App\Models\Media::CATEGORIES as $k => $v)<option value="{{ $k }}" @selected(($filters['category'] ?? '') === $k)>{{ $v }}</option>@endforeach
          </select>
        </div>
        <div style="width: 170px">
          <select name="kind" aria-label="Type" data-sel-class="sel--sm" onchange="this.form.submit()">
            <option value="">All types</option>
            <option value="image" @selected(($filters['kind'] ?? '') === 'image')>Images</option>
            <option value="video" @selected(($filters['kind'] ?? '') === 'video')>Videos</option>
            <option value="document" @selected(($filters['kind'] ?? '') === 'document')>Documents</option>
          </select>
        </div>
        <button type="submit" class="btn btn--outline btn--sm">Search</button>
      </div>
    </form>
    <div class="card__body">
      @if ($items->isEmpty())
        <div class="empty">@include('admin.partials.icon', ['name' => 'image'])No files found.</div>
      @else
        <div class="mgrid">
          @foreach ($items as $m)
            @php
              $short = str_starts_with($m->path, 'assets/img/') ? substr($m->path, 11) : null;
              $inUse = str_contains($used, $m->path) || ($short && preg_match('/(^|["\n])' . preg_quote($short, '/') . '(["\n]|$)/', $used));
            @endphp
            <div class="mcard">
              <div class="mcard__thumb">
                @if ($m->isImage())<img src="{{ $m->url() }}" alt="{{ $m->alt }}" loading="lazy">
                @elseif (str_starts_with((string) $m->mime, 'video/'))<video src="{{ $m->url() }}" muted preload="metadata"></video>
                @else @include('admin.partials.icon', ['name' => 'file'])
                @endif
                @if ($inUse)<span class="badge badge--ink mcard__used">In use</span>@endif
              </div>
              <div class="mcard__body">
                <div class="mcard__name" title="{{ $m->name }}">{{ $m->name }}</div>
                <div class="mcard__meta">{{ \App\Models\Media::CATEGORIES[$m->category] ?? $m->category }} · {{ $m->width ? $m->width . '×' . $m->height : $m->kind() }} · {{ $m->humanSize() }}</div>
                <div class="mcard__tools">
                  <div class="icon-row">
                    <button type="button" class="icon-btn" title="Copy link" data-copy="{{ $m->url() }}">@include('admin.partials.icon', ['name' => 'link'])</button>
                    <button type="button" class="icon-btn" title="Edit details" data-media-edit="{{ json_encode(['update' => route('admin.media.update', $m), 'alt' => $m->alt, 'category' => $m->category, 'url' => $m->url(), 'image' => $m->isImage()]) }}">@include('admin.partials.icon', ['name' => 'edit'])</button>
                    <a class="icon-btn" title="Open" href="{{ $m->url() }}" target="_blank" rel="noopener">@include('admin.partials.icon', ['name' => 'eye'])</a>
                  </div>
                  <button type="button" class="icon-btn icon-btn--danger" title="Delete" data-media-delete="{{ route('admin.media.destroy', $m) }}">@include('admin.partials.icon', ['name' => 'trash'])</button>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
    @include('admin.partials.pager', ['p' => $items])
  </div>
@endsection

@push('modals')
  <div class="modal" id="media-edit" hidden>
    <div class="modal__veil" data-close-modal></div>
    <form class="modal__box modal__box--sm" method="post" action="">
      @csrf @method('PATCH')
      <div class="modal__head"><h2>File details</h2><button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button></div>
      <div class="modal__body form-grid">
        <div class="fld" data-preview></div>
        <div class="fld"><label for="me-alt">Description (alt text)</label><input id="me-alt" type="text" name="alt"><p class="fld__help">Describes the image for search engines and screen readers.</p></div>
        <div class="fld">
          <label for="me-cat">Category</label>
          <select id="me-cat" name="category">@foreach (\App\Models\Media::CATEGORIES as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select>
        </div>
        <div class="fld"><label for="me-url">Link</label><input id="me-url" type="text" data-url readonly onclick="this.select()"></div>
      </div>
      <div class="modal__foot">
        <button type="button" class="btn btn--outline btn--sm" data-close-modal>Cancel</button>
        <button type="submit" class="btn btn--primary btn--sm">Save</button>
      </div>
    </form>
  </div>
@endpush
