{{-- Image picker used by every image field. Opened by [data-image-pick]. --}}
<div class="modal" id="media-picker" hidden data-url="{{ route('admin.media.picker') }}">
  <div class="modal__veil" data-close-modal></div>
  <div class="modal__box" role="dialog" aria-modal="true" aria-labelledby="mp-title">
    <div class="modal__head">
      <h2 id="mp-title">Choose an image</h2>
      <button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button>
    </div>
    <div class="modal__body">
      <div class="row" style="margin-bottom: 18px">
        <input type="search" class="input" placeholder="Search by name…" data-pick-search style="flex: 1; min-width: 220px">
        <div style="width: 220px">
          <select data-pick-cat aria-label="Category">
            <option value="">All categories</option>
            @foreach (\App\Models\Media::CATEGORIES as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
          </select>
        </div>
      </div>
      <div class="dropzone" data-dropzone="{{ route('admin.media.store') }}" data-list="#mp-uploads" style="min-height: 0; padding: 22px; margin-bottom: 18px">
        <input type="file" multiple accept="image/*" hidden>
        <p style="margin: 0">Drag images here or <button type="button" class="linkish" data-browse>browse your device</button> to upload. They are added to the library.</p>
      </div>
      <div class="uploads" id="mp-uploads" style="margin: -6px 0 18px"></div>
      <div class="mgrid" data-pick-grid></div>
      <div style="text-align: center; margin-top: 18px"><button type="button" class="btn btn--outline btn--sm" data-pick-more hidden>Load more</button></div>
    </div>
    <div class="modal__foot">
      <button type="button" class="btn btn--outline btn--sm" data-close-modal>Cancel</button>
      <button type="button" class="btn btn--primary btn--sm" data-pick-use disabled>Use this image</button>
    </div>
  </div>
</div>
