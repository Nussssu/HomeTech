    <!-- ============ ADDRESSES ============ -->
    <section class="addresses section" data-header="light">
      <div class="wrap">
        @include('widgets.partials.head', ['d' => $d])

        <ul class="addr-list">
          @foreach ($addresses as $a)
          <li class="addr" data-img="{{ cms_img($a['img']) }}" @if (!empty($d['link']) && $a['slug']) data-href="{{ route('residences.show', $a['slug']) }}" tabindex="0" role="link" @endif>
            <span class="addr__n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="addr__name">{{ $a['name'] }}</span><span class="addr__info">{{ $a['info'] }}</span><span class="addr__arrow">→</span>
          </li>
          @endforeach
        </ul>
      </div>
      <div class="addr-float" aria-hidden="true" hidden><img src="" alt=""></div>
    </section>
