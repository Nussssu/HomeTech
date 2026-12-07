@extends('admin.layout')
@section('title', $residence->exists ? $residence->name : 'New residence')
@section('back', route('admin.residences.index'))

@section('content')
  <form method="post" action="{{ $residence->exists ? route('admin.residences.update', $residence) : route('admin.residences.store') }}" data-guard>
    @csrf
    @if ($residence->exists) @method('PUT') @endif

    <div class="adm-head">
      <div>
        <p class="eyebrow">Residences</p>
        <h1>{{ $residence->exists ? $residence->name : 'New residence' }}</h1>
        <p>{{ $residence->exists ? 'Changes appear on every page that shows this residence.' : 'Fill in the details. Turn on “Published” when it is ready to go live.' }}</p>
      </div>
      <div class="adm-head__actions">
        @if ($residence->exists && $residence->is_published)
          <a href="{{ route('residences.show', $residence->slug) }}" target="_blank" rel="noopener" class="btn btn--outline">View page @include('admin.partials.icon', ['name' => 'external'])</a>
        @endif
      </div>
    </div>

    {{-- One card per part of the residence detail page, in the same order as the page --}}
    @foreach ($groups as [$gTitle, $gText, $gKeys])
      <div class="card" style="margin-bottom: 20px">
        <div class="card__head"><div><h2>{{ $gTitle }}</h2><p>{{ $gText }}</p></div></div>
        <div class="card__body">
          @include('admin.fields.form', ['fields' => array_intersect_key($fields, array_flip($gKeys)), 'data' => old('data', $data), 'prefix' => 'data'])
        </div>
      </div>
    @endforeach
    <p class="muted small" style="margin-bottom: 20px">7 · Closing call to action, 8 · Enquiry and 9 · Next residence use the details above (name, hero image, status, “Handover” fact). Their wording is shared by every residence: Pages → Residence detail.</p>
    @include('admin.partials.savebar', ['label' => $residence->exists ? 'Save residence' : 'Create residence'])
  </form>
@endsection
