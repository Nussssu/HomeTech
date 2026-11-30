@extends('admin.layout')
@section('title', 'User Management')
@section('back', route('admin.dashboard'))

@section('content')
  <div class="adm-head">
    <div>
      <h1>User Management</h1>
      <p>Who can sign in. Super Admins manage everything; Editors manage content and leads.</p>
    </div>
    <div class="adm-head__actions"><button type="button" class="btn btn--primary" data-open-modal="#user-new">@include('admin.partials.icon', ['name' => 'plus']) New user</button></div>
  </div>

  <div class="card">
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Last sign-in</th><th>Action</th></tr></thead>
        <tbody>
          @foreach ($users as $u)
            <tr data-open-row="#user-{{ $u->id }}" style="cursor: pointer">
              <td><button type="button" class="strong linkish" style="color: var(--ink)" data-open-modal="#user-{{ $u->id }}">{{ $u->name }}</button><span class="sub">{{ $u->email }}</span></td>
              <td><span class="badge {{ $u->isSuperAdmin() ? 'badge--ink' : 'badge--umber' }}">{{ $u->roleLabel() }}</span></td>
              <td><span class="badge {{ $u->is_active ? 'badge--live' : 'badge--muted' }}">{{ $u->is_active ? 'Active' : 'Deactivated' }}</span></td>
              <td class="muted">{{ $u->last_login_at ? $u->last_login_at->diffForHumans() : 'Never' }}</td>
              <td>
                <div class="icon-row">
                  <button type="button" class="icon-btn" title="Edit" data-open-modal="#user-{{ $u->id }}">@include('admin.partials.icon', ['name' => 'edit'])</button>
                  <form method="post" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Remove {{ $u->name }}?" data-confirm-text="They will no longer be able to sign in.">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon-btn icon-btn--danger{{ $u->is(auth()->user()) ? ' is-disabled' : '' }}" title="{{ $u->is(auth()->user()) ? 'You cannot delete yourself' : 'Delete' }}">@include('admin.partials.icon', ['name' => 'trash'])</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection

@push('modals')
  @include('admin.users.modal', ['user' => new \App\Models\User(['role' => 'editor', 'is_active' => true]), 'modalId' => 'user-new'])
  @foreach ($users as $u)
    @include('admin.users.modal', ['user' => $u, 'modalId' => 'user-' . $u->id])
  @endforeach
@endpush

@push('scripts')
<script>
(() => {
  // Click anywhere on a user's row to open its pop-up (buttons keep their own job).
  document.addEventListener('click', e => {
    const row = e.target.closest('[data-open-row]');
    if (!row || e.target.closest('button, a, form, input')) return;
    const m = document.querySelector(row.dataset.openRow);
    if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; }
  });
  // After a failed save, reopen the pop-up that was submitted so its errors show.
  const again = @json(old('_modal'));
  if (again) { const m = document.getElementById(again); if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; } }
})();
</script>
@endpush
