{{-- Pagination: count on the left, page links in the bottom-right corner. --}}
@if ($p->total() > 0)
  <div class="pager">
    <span>Showing {{ $p->firstItem() ?? 0 }}–{{ $p->lastItem() ?? 0 }} of {{ $p->total() }}</span>
    <div class="pager__links">
      @if ($p->onFirstPage())<span class="is-disabled" aria-hidden="true">‹</span>@else<a href="{{ $p->previousPageUrl() }}" aria-label="Previous page">‹</a>@endif
      @php
        $from = max(1, $p->currentPage() - 2);
        $to = min($p->lastPage(), $p->currentPage() + 2);
      @endphp
      @if ($from > 1)<a href="{{ $p->url(1) }}">1</a>@if ($from > 2)<span class="is-gap">…</span>@endif @endif
      @foreach ($p->getUrlRange($from, $to) as $num => $url)
        @if ($num === $p->currentPage())<span class="is-current" aria-current="page">{{ $num }}</span>@else<a href="{{ $url }}">{{ $num }}</a>@endif
      @endforeach
      @if ($to < $p->lastPage())@if ($to < $p->lastPage() - 1)<span class="is-gap">…</span>@endif<a href="{{ $p->url($p->lastPage()) }}">{{ $p->lastPage() }}</a>@endif
      @if ($p->hasMorePages())<a href="{{ $p->nextPageUrl() }}" aria-label="Next page">›</a>@else<span class="is-disabled" aria-hidden="true">›</span>@endif
    </div>
  </div>
@endif
