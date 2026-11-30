@extends('admin.layout')
@section('title', 'My Security')
@section('back', route('admin.dashboard'))

@section('content')
  <div class="adm-head">
    <div>
      <h1>My Security</h1>
      <p>Your name, sign-in email and password.</p>
    </div>
  </div>

  <form class="card" method="post" action="{{ route('admin.security.update') }}" style="max-width: 760px">
    @csrf @method('PUT')
    <div class="card__body form-grid">
      <div class="fld fld--half"><label for="name">Name</label><input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required></div>
      <div class="fld fld--half"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
      <div class="fld fld--half"><label for="password">New password</label><input id="password" type="password" name="password" autocomplete="new-password"><p class="fld__help">Leave empty to keep your password. At least 8 characters.</p></div>
      <div class="fld fld--half"><label for="password_confirmation">Repeat new password</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"></div>
      <div class="fld"><hr class="hr" style="margin: 4px 0"></div>
      <div class="fld fld--half"><label for="current_password">Current password</label><input id="current_password" type="password" name="current_password" required autocomplete="current-password"><p class="fld__help">Needed to confirm any change.</p></div>
    </div>
    @include('admin.partials.savebar', ['label' => 'Save my account', 'note' => 'Your current password is needed to confirm any change.'])
  </form>

  <div class="card" style="max-width: 760px">
    <div class="card__body">
      <dl class="kv">
        <dt>Role</dt><dd>{{ $user->roleLabel() }}</dd>
        <dt>Last sign-in</dt><dd>{{ $user->last_login_at ? $user->last_login_at->format('j M Y, H:i') : '—' }}</dd>
        <dt>Account since</dt><dd>{{ $user->created_at?->format('j M Y') }}</dd>
      </dl>
    </div>
  </div>
@endsection
