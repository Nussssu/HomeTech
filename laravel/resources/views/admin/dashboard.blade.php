@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
  <div class="adm-head">
    <div>
      <h1>Dashboard</h1>
      <p>What’s live and what needs a reply.</p>
    </div>
    <div class="adm-head__actions">
      <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn--outline">View website @include('admin.partials.icon', ['name' => 'external'])</a>
    </div>
  </div>

  <div class="stats">
    @foreach ($stats as $s)
      <a href="{{ $s['url'] }}" class="stat stat--{{ $s['tone'] }}">
        <p class="stat__n">{{ $s['n'] }}</p>
        <p class="stat__label">{{ $s['label'] }}</p>
        <span class="stat__bar"></span>
      </a>
    @endforeach
  </div>

  <div class="card">
    <div class="card__head">
      <div>
        <h2>Latest inquiries</h2>
        <p>{{ $week }} in the last 7 days</p>
      </div>
      <a href="{{ route('admin.leads.index') }}" class="more">View all →</a>
    </div>
    @if ($leads->isEmpty())
      <div class="empty">@include('admin.partials.icon', ['name' => 'inbox'])No inquiries yet.</div>
    @else
      <div class="table-wrap">
        <table class="tbl">
          <thead><tr><th>Name</th><th>Type</th><th>Interest</th><th>Status</th><th>Submitted</th></tr></thead>
          <tbody>
            @foreach ($leads as $l)
              <tr class="{{ $l->status === 'new' ? 'is-unread' : '' }}">
                <td><a href="{{ route('admin.leads.show', $l) }}" class="strong">{{ $l->name }}</a><span class="sub">{{ $l->email ?: $l->fullPhone() }}</span></td>
                <td>{{ \App\Models\Lead::TYPES[$l->type] ?? $l->type }}</td>
                <td>{{ \Illuminate\Support\Str::limit($l->interest(), 40) }}</td>
                <td><span class="badge"><span class="dot dot--{{ $l->status }}"></span>{{ \App\Models\Lead::STATUSES[$l->status] ?? $l->status }}</span></td>
                <td class="nowrap">{{ $l->created_at->format('j M Y, H:i') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
@endsection
