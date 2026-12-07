@extends('admin.layout')
@section('title', $page->title)
@section('back', route('admin.pages.index'))

@section('content')
  @php
    $isResidence = $page->template === 'residence';
  @endphp
  <div class="adm-head">
    <div>
      <p class="eyebrow">{{ \App\Models\Page::TEMPLATES[$page->template] }} · <span class="mono">{{ $page->path() }}</span></p>
      <h1>{{ $page->title }}</h1>
      <p>{{ $isResidence ? 'This layout is used by every residence page. Residence details (name, facts, gallery…) are edited under Residences.' : 'Drag sections to reorder them. Click a section to open it and edit its text, images and buttons right here.' }}</p>
    </div>
    <div class="adm-head__actions">
      <a href="{{ $page->url() }}" target="_blank" rel="noopener" class="btn btn--outline">View page @include('admin.partials.icon', ['name' => 'external'])</a>
      <button type="button" class="btn btn--primary" data-open-modal="#widget-library" data-after="-1">@include('admin.partials.icon', ['name' => 'plus']) Add section</button>
    </div>
  </div>

  <div class="tabs" data-tabs>
    <a href="#sections" class="tab" data-tab="sections">Sections <b>{{ $page->sections->count() }}</b></a>
    <a href="#seo" class="tab" data-tab="seo">SEO</a>
    <a href="#settings" class="tab" data-tab="settings">Page settings</a>
  </div>

  <div data-panel="sections">
    @if ($page->sections->isEmpty())
      <div class="card"><div class="empty">@include('admin.partials.icon', ['name' => 'widgets'])This page has no sections yet. <br><button type="button" class="linkish" data-open-modal="#widget-library" data-after="-1">Add the first section</button></div></div>
    @else
      <div class="builder" data-sort-url="{{ route('admin.sections.reorder', $page) }}">
        @foreach ($page->sections as $s)
          @php
            $def = \App\Cms\Widgets::get($s->type);
            $name = $s->label ?: ($def['label'] ?? $s->type);
          @endphp
          <div class="wsec" id="s{{ $s->id }}" data-id="{{ $s->id }}" data-wsec>
            <div class="wcard{{ $s->is_visible ? '' : ' is-hidden' }}" data-toggle-row data-wsec-toggle>
              <span class="rep__handle" title="Drag to reorder">@include('admin.partials.icon', ['name' => 'grip'])</span>
              <span class="wcard__n" data-n>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              <div class="wcard__main">
                <b>{{ $name }}</b>
                <span>{{ $def['label'] ?? 'Unknown section' }}{{ ! empty($s->data['title']) ? ' · ' . strip_tags(str_replace('<br>', ' ', $s->data['title'])) : (! empty($s->data['eyebrow']) ? ' · ' . $s->data['eyebrow'] : '') }}</span>
              </div>
              <label class="switch" title="Show or hide on the page">
                <input type="checkbox" data-toggle-url="{{ route('admin.sections.toggle', $s) }}" @checked($s->is_visible) aria-label="Visible">
                <span class="switch__track"></span>
              </label>
              <div class="icon-row">
                @if (! empty($def['source']))
                  @php($isNb = $def['source'] === 'neighbourhoods')
                  <a class="btn btn--outline btn--sm" href="{{ route($isNb ? 'admin.neighbourhoods.index' : 'admin.residences.index') }}" title="{{ $isNb ? 'Add, edit or reorder neighbourhoods' : 'Add, edit or reorder residences' }}">Manage {{ $isNb ? 'neighbourhoods' : 'residences' }}</a>
                @endif
                <button type="button" class="icon-btn" title="Open / close" data-wsec-toggle>@include('admin.partials.icon', ['name' => 'edit'])</button>
                <button type="button" class="icon-btn" title="Add a section below" data-open-modal="#widget-library" data-after="{{ $s->sort }}">@include('admin.partials.icon', ['name' => 'plus'])</button>
                <form method="post" action="{{ route('admin.sections.duplicate', $s) }}">@csrf<button type="submit" class="icon-btn" title="Copy">@include('admin.partials.icon', ['name' => 'copy'])</button></form>
                <form method="post" action="{{ route('admin.sections.destroy', $s) }}" data-confirm="Remove this section?" data-confirm-text="“{{ $name }}” will be removed from the page.">
                  @csrf @method('DELETE')
                  <button type="submit" class="icon-btn icon-btn--danger" title="Delete">@include('admin.partials.icon', ['name' => 'trash'])</button>
                </form>
              </div>
            </div>

            @if ($def)
              <form class="wsec__body" method="post" action="{{ route('admin.sections.update', $s) }}#s{{ $s->id }}" data-guard>
                @csrf @method('PUT')
                @if (! empty($def['description']))<p class="muted small" style="margin-bottom: 18px">{{ $def['description'] }}</p>@endif
                <div class="form-grid" style="margin-bottom: 18px">
                  <div class="fld fld--half">
                    <label for="label-{{ $s->id }}">Section name (only in the admin)</label>
                    <input id="label-{{ $s->id }}" type="text" name="label" value="{{ $s->label }}" placeholder="{{ $def['label'] }}">
                  </div>
                </div>
                @include('admin.fields.form', ['fields' => $def['fields'], 'data' => array_replace(\App\Cms\Widgets::defaults($s->type), $s->data ?? []), 'prefix' => 'data'])
                <div class="wsec__foot">
                  <button type="button" class="btn btn--outline btn--sm" data-wsec-toggle>Close</button>
                </div>
              </form>
              {{-- Neighbourhoods are managed right here (no separate admin page) --}}
              @if (in_array($s->type, \App\Http\Controllers\Admin\NeighbourhoodController::SECTION_TYPES, true))
                @include('admin.neighbourhoods.manage', ['page' => $page, 'section' => $s])
              @endif
            @endif
          </div>
        @endforeach
      </div>
    @endif
  </div>

  <form method="post" action="{{ route('admin.pages.update', $page) }}" data-guard>
    @csrf @method('PUT')

    {{-- SEO --}}
    <div class="card" data-panel="seo" hidden style="max-width: 900px">
      <div class="card__head"><div><h2>SEO</h2><p>How this page appears in Google and when it is shared on Facebook, WhatsApp and other apps.</p></div></div>
      <div class="card__body form-grid">
        <div class="fld">
          <label for="meta_title">SEO title</label>
          <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" placeholder="{{ $page->title }} — {{ cms('seo.site_name', 'HOME TECH Development Ltd') }}">
          @if ($isResidence)<p class="fld__help">Tokens: {residence} {area} {location}</p>@endif
        </div>
        <div class="fld">
          <label for="meta_description">SEO description</label>
          <textarea id="meta_description" name="meta_description" rows="4">{{ old('meta_description', $page->meta_description) }}</textarea>
          @if ($isResidence)<p class="fld__help">Empty = the residence tagline and summary. Tokens: {residence} {tagline} {summary}</p>@endif
        </div>
        @include('admin.fields.field', ['f' => ['type' => 'image', 'label' => $isResidence ? 'Share image (empty = residence image)' : 'Share image (Facebook, WhatsApp…)'], 'key' => 'og_image', 'name' => 'og_image', 'value' => old('og_image', $page->og_image)])
      </div>
    </div>

    {{-- Page settings --}}
    <div class="card" data-panel="settings" hidden style="max-width: 900px">
      <div class="card__head"><div><h2>Page settings</h2><p>Name, address, visibility and the header button for this page.</p></div></div>
      <div class="card__body form-grid">
        <div class="fld">
          <label class="switch{{ $page->key === 'home' ? ' is-locked' : '' }}">
            <input type="checkbox" name="is_published" value="1" @checked($page->is_published)>
            <span class="switch__track"></span><span>{{ $page->key === 'home' ? 'Live (the home page is always live)' : 'Live on the website' }}</span>
          </label>
        </div>
        <div class="fld">
          <label for="title">Page name</label>
          <input id="title" type="text" name="title" value="{{ old('title', $page->title) }}" required>
        </div>
        @unless ($page->is_system)
          <div class="fld">
            <label for="slug">Web address</label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $page->slug) }}">
            <p class="fld__help">{{ rtrim(url('/'), '/') }}/{{ $page->slug }}</p>
          </div>
        @endunless
        <div class="fld">
          <label for="enquire_href">Header “Enquire” button link</label>
          <input id="enquire_href" type="text" name="enquire_href" value="{{ old('enquire_href', $page->enquire_href) }}" list="cms-links" placeholder="{{ cms('header.enquire_href', '/contact') }} (site default)">
        </div>
      </div>
    </div>
  </form>

  @include('admin.partials.savebar', ['label' => 'Save all changes', 'all' => true, 'note' => 'One save updates every section, the SEO and the page settings on the live page.'])
@endsection

@push('modals')
  <div class="modal" id="widget-library" hidden>
    <div class="modal__veil" data-close-modal></div>
    <div class="modal__box" role="dialog" aria-modal="true" aria-labelledby="wl-title">
      <div class="modal__head">
        <h2 id="wl-title">Add a section</h2>
        <button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button>
      </div>
      <form class="modal__body" method="post" action="{{ route('admin.sections.store', $page) }}">
        @csrf
        <input type="hidden" name="after" value="-1">
        @foreach (collect($library)->groupBy(fn ($w) => $w['group'] ?? 'Other', true) as $group => $items)
          <div class="lib-group">
            <h3>{{ $group }}</h3>
            <div class="lib-grid">
              @foreach ($items as $type => $w)
                <button type="submit" name="type" value="{{ $type }}" class="lib-item">
                  <b>{{ $w['label'] }}</b>
                  <span>{{ $w['description'] ?? '' }}</span>
                </button>
              @endforeach
            </div>
          </div>
        @endforeach
      </form>
    </div>
  </div>
@endpush
