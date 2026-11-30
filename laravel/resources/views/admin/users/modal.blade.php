{{-- New / edit user pop-up. @param User $user, string $modalId --}}
@php
  $self = $user->exists && $user->is(auth()->user());
  $mine = old('_modal') === $modalId; // only refill old input into the pop-up that was submitted
  $val = fn ($k, $d) => $mine ? old($k, $d) : $d;
@endphp
<div class="modal" id="{{ $modalId }}" hidden>
  <div class="modal__veil" data-close-modal></div>
  <form class="modal__box" style="width: min(720px, 100%)" method="post" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" role="dialog" aria-modal="true" aria-labelledby="{{ $modalId }}-title">
    @csrf
    @if ($user->exists) @method('PUT') @endif
    <input type="hidden" name="_modal" value="{{ $modalId }}">
    <div class="modal__head">
      <div>
        <h2 id="{{ $modalId }}-title">{{ $user->exists ? 'Edit ' . $user->name : 'New user' }}</h2>
        @if ($self)<p class="muted small" style="margin-top: 4px">This is your account. Your role and status can’t be changed here.</p>@endif
      </div>
      <button type="button" class="icon-btn" data-close-modal aria-label="Close">✕</button>
    </div>
    <div class="modal__body">
      @if ($mine && $errors->any())
        <div class="alert alert--error">@foreach ($errors->all() as $err)<div>{{ $err }}</div>@endforeach</div>
      @endif
      <div class="form-grid">
        <div class="fld fld--half"><label for="{{ $modalId }}-name">Name</label><input id="{{ $modalId }}-name" type="text" name="name" value="{{ $val('name', $user->name) }}" required></div>
        <div class="fld fld--half"><label for="{{ $modalId }}-email">Email</label><input id="{{ $modalId }}-email" type="email" name="email" value="{{ $val('email', $user->email) }}" required autocomplete="off"></div>
        <div class="fld fld--half">
          <label for="{{ $modalId }}-role">Role</label>
          <select id="{{ $modalId }}-role" name="role" @disabled($self)>
            @foreach (\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected($val('role', $user->role) === $k)>{{ $v }}</option>@endforeach
          </select>
          @if ($self)<input type="hidden" name="role" value="{{ $user->role }}">@endif
          <p class="fld__help">Editors cannot manage users or email settings.</p>
        </div>
        <div class="fld fld--half">
          <label class="switch{{ $self ? ' is-locked' : '' }}" style="margin-top: 32px"><input type="checkbox" name="is_active" value="1" @checked($mine ? old('is_active') : ($user->is_active ?? true))><span class="switch__track"></span><span>Can sign in</span></label>
        </div>
        <div class="fld fld--half"><label for="{{ $modalId }}-pw">{{ $user->exists ? 'New password' : 'Password' }}</label><input id="{{ $modalId }}-pw" type="password" name="password" autocomplete="new-password" @if (! $user->exists) required @endif><p class="fld__help">{{ $user->exists ? 'Leave empty to keep the current password.' : 'At least 8 characters.' }}</p></div>
        <div class="fld fld--half"><label for="{{ $modalId }}-pw2">Repeat password</label><input id="{{ $modalId }}-pw2" type="password" name="password_confirmation" autocomplete="new-password"></div>
      </div>
    </div>
    <div class="modal__foot">
      <button type="button" class="btn btn--outline btn--sm" data-close-modal>Cancel</button>
      <button type="submit" class="btn btn--primary btn--sm">{{ $user->exists ? 'Save user' : 'Create user' }}</button>
    </div>
  </form>
</div>
