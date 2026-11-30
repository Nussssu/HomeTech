<div class="tabs">
  <a href="{{ route('admin.mail.edit') }}" class="tab{{ request()->routeIs('admin.mail.edit') ? ' is-active' : '' }}">SMTP Settings</a>
  <a href="{{ route('admin.mail.templates') }}" class="tab{{ request()->routeIs('admin.mail.templates') ? ' is-active' : '' }}">Email Templates</a>
  <a href="{{ route('admin.mail.logs') }}" class="tab{{ request()->routeIs('admin.mail.logs') ? ' is-active' : '' }}">Email Logs</a>
</div>
