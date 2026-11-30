@extends('layouts.app')

@section('body_class', 'is-loading')

@section('preloader')
  <!-- ============ PRELOADER ============ -->
  <div class="preloader" aria-hidden="true">
    <div class="preloader__inner">
      <div class="preloader__art" style="width: 150px"><img src="{{ asset('assets/logo/logo-mark.png') }}" alt="" width="480" height="426"></div>
      <p class="preloader__word">{{ cms('brand.preloader_word', 'Home Tech') }}</p>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('assets/js/main.js') }}?v=16"></script>
@endpush
