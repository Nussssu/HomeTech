@extends('admin.layout')
@section('title', 'Email & SMTP')
@section('back', route('admin.dashboard'))

@section('content')
  <div class="adm-head">
    <div>
      <h1>Email &amp; SMTP</h1>
      <p>The account used to email your team about new enquiries and to reply to leads.</p>
    </div>
  </div>

  @include('admin.mail.tabs')

  <div class="grid-2">
    <form class="card" method="post" action="{{ route('admin.mail.update') }}" data-guard>
      @csrf @method('PUT')
      <div class="card__head"><div><h2>SMTP account</h2><p>Your email provider (Gmail, Outlook, Zoho, cPanel…) lists these details.</p></div></div>
      <div class="card__body form-grid">
        <div class="fld"><label class="switch"><input type="checkbox" name="enabled" value="1" @checked(old('enabled', $m['enabled'] ?? false))><span class="switch__track"></span><span>Send email from the website</span></label></div>
        <div class="fld fld--half"><label for="host">SMTP host</label><input id="host" type="text" name="host" value="{{ old('host', $m['host'] ?? '') }}" placeholder="smtp.gmail.com"></div>
        <div class="fld fld--third"><label for="port">Port</label><input id="port" type="number" name="port" value="{{ old('port', $m['port'] ?? 587) }}"></div>
        <div class="fld fld--third">
          <label for="encryption">Security</label>
          <select id="encryption" name="encryption">
            @foreach (['tls' => 'TLS (port 587)', 'ssl' => 'SSL (port 465)', 'none' => 'None'] as $k => $v)<option value="{{ $k }}" @selected(old('encryption', $m['encryption'] ?? 'tls') === $k)>{{ $v }}</option>@endforeach
          </select>
        </div>
        <div class="fld fld--half"><label for="username">Username</label><input id="username" type="text" name="username" value="{{ old('username', $m['username'] ?? '') }}" autocomplete="off"></div>
        <div class="fld fld--half">
          <label for="password">Password</label>
          <input id="password" type="password" name="password" autocomplete="new-password" placeholder="{{ $hasPassword ? '•••••••• (saved, type to change)' : '' }}">
          @if ($hasPassword)<label class="switch small" style="margin-top: 10px"><input type="checkbox" name="clear_password" value="1"><span class="switch__track"></span><span>Remove the saved password</span></label>@endif
        </div>
        <div class="fld fld--half"><label for="from_address">From address</label><input id="from_address" type="email" name="from_address" value="{{ old('from_address', $m['from_address'] ?? '') }}" placeholder="name@yourcompany.com"></div>
        <div class="fld fld--half"><label for="from_name">From name</label><input id="from_name" type="text" name="from_name" value="{{ old('from_name', $m['from_name'] ?? '') }}"></div>
        <div class="fld"><hr class="hr" style="margin: 6px 0"></div>
        <div class="fld"><label class="switch"><input type="checkbox" name="notify_leads" value="1" @checked(old('notify_leads', $m['notify_leads'] ?? true))><span class="switch__track"></span><span>Email the team when a new enquiry arrives</span></label></div>
        <div class="fld"><label for="notify_to">Send new-enquiry emails to</label><input id="notify_to" type="text" name="notify_to" value="{{ old('notify_to', $m['notify_to'] ?? '') }}" placeholder="sales@yourcompany.com, manager@yourcompany.com"><p class="fld__help">Separate several addresses with commas.</p></div>
      </div>
      @include('admin.partials.savebar', ['label' => 'Save email settings'])
    </form>

    <form class="card sticky" method="post" action="{{ route('admin.mail.test') }}">
      @csrf
      <div class="card__head"><div><h2>Send a test</h2><p>Save first, then check the settings work.</p></div></div>
      <div class="card__body form-grid">
        <div class="fld"><label for="to">Send to</label><input id="to" type="email" name="to" value="{{ old('to', auth()->user()->email) }}" required></div>
      </div>
      <div class="card__foot"><button type="submit" class="btn btn--dark btn--block">Send test email</button></div>
    </form>
  </div>
@endsection
