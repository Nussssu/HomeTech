@extends('layouts.app')

@section('body_class', 'is-loading')

@push('head')
  <noscript><style>.curtain { display: none !important; } body.is-loading { overflow: auto !important; }</style></noscript>
@endpush

@section('preloader')
  <!-- ============ PAGE CURTAIN (intro + page transitions) ============ -->
  <div class="preloader curtain" aria-hidden="true">
    <div class="preloader__inner">
      <div class="preloader__art" style="width: 150px"><img src="{{ asset('assets/logo/logo-mark.png') }}" alt="" width="480" height="426"></div>
      <p class="preloader__word">{{ cms('brand.preloader_word', 'Home Tech') }}</p>
    </div>
  </div>
@endsection

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}?v=17">
@endpush

@push('scripts')
  <script src="{{ asset('assets/js/pages.js') }}?v=14"></script>
@endpush
