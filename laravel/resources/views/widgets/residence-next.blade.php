<a href="{{ route('residences.show', $nextSlug) }}" class="next-res" data-header="dark" data-cursor="Next">
  <span class="next-res__media"><img src="{{ cms_img($next['image']) }}" alt="" loading="lazy"></span>
  <span class="wrap" style="display:block">
    <span class="eyebrow eyebrow--light">{{ $d['eyebrow'] ?? '' }}</span>
    <span class="next-res__title">{{ $next['name'] }} <i aria-hidden="true">→</i></span>
    <span class="next-res__loc" style="display:block">{{ $next['location'] }} · {{ $next['status'] }}</span>
  </span>
</a>
