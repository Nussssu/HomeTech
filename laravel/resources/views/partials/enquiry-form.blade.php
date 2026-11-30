{{--
  Enquiry form (homepage design), posts to Laravel → admin Leads inbox.
  @param string $type       buyer | landowner | all  (all = one form for everyone, with an "I am a" choice)
  @param string $selected   preselected residence name (optional)
  @param string $button     submit label
  All labels and messages come from Admin → Settings → Forms.
--}}
@php
  $type = $type ?? 'buyer';
  $all = $type === 'all';
  $residences = \App\Models\Residence::forViews();
  $fm = cms('forms', []);
  $L = fn ($k, $d) => ($fm[$k] ?? '') !== '' ? $fm[$k] : $d;
  $thanks = [
    'buyer' => $L('thanks_buyer', 'A residence advisor will be in touch shortly.'),
    'landowner' => $L('thanks_landowner', 'Our land acquisition team will be in touch within two business days.'),
    'general' => $L('thanks_general', 'Our team will be in touch within one business day.'),
  ];
  $codes = $fm['country_codes'] ?? [['value' => '+880', 'label' => 'BD +880'], ['value' => '+971', 'label' => 'AE +971'], ['value' => '+966', 'label' => 'SA +966'], ['value' => '+44', 'label' => 'UK +44'], ['value' => '+1', 'label' => 'US +1'], ['value' => '+61', 'label' => 'AU +61']];
@endphp
<form class="form" action="{{ route('enquiry.store') }}" method="post" novalidate data-enquiry>
  @csrf
  <input type="hidden" name="source" value="{{ '/' . ltrim(request()->path(), '/') }}">

  @if ($all)
    <fieldset class="form__row pref" data-enquiry-type>
      <legend>{{ $L('label_iam', 'I am a') }}</legend>
      <label><input type="radio" name="type" value="buyer" checked><span>{{ $L('label_buyer', 'Home buyer') }}</span></label>
      <label><input type="radio" name="type" value="landowner"><span>{{ $L('label_landowner', 'Landowner') }}</span></label>
      <label><input type="radio" name="type" value="general"><span>{{ $L('label_other', 'Other') }}</span></label>
    </fieldset>
  @else
    <input type="hidden" name="type" value="{{ $type }}">
  @endif

  <div class="form__row">
    <label class="field">
      <input type="text" name="name" placeholder=" " required data-required autocomplete="name">
      <span>{{ $L('label_name', 'Full name') }}</span>
    </label>
  </div>
  <div class="form__row form__row--2">
    <div class="field field--phone">
      <select name="cc" aria-label="Country code">
        @foreach ($codes as $i => $cc)
          <option value="{{ $cc['value'] ?? '' }}" @selected($i === 0)>{{ $cc['label'] ?? '' }}</option>
        @endforeach
      </select>
      <label>
        <input type="tel" name="phone" placeholder=" " required data-required autocomplete="tel-national">
        <span>{{ $L('label_phone', 'Phone number') }}</span>
      </label>
    </div>
    <label class="field">
      <input type="email" name="email" placeholder=" " autocomplete="email">
      <span>{{ $L('label_email', 'Email (optional)') }}</span>
    </label>
  </div>

  @if ($all || $type === 'landowner')
    <div data-for="landowner" @if ($all) hidden @endif>
      <div class="form__row">
        <label class="field">
          <input type="text" name="land_location" placeholder=" " required data-required @if ($all) disabled @endif>
          <span>{{ $L('label_land_location', 'Land location (area, road)') }}</span>
        </label>
      </div>
      <div class="form__row form__row--2">
        <label class="field">
          <input type="text" name="land_size" placeholder=" " inputmode="decimal" @if ($all) disabled @endif>
          <span>{{ $L('label_land_size', 'Plot size (katha)') }}</span>
        </label>
        <label class="field">
          <input type="text" name="road_width" placeholder=" " @if ($all) disabled @endif>
          <span>{{ $L('label_road_width', 'Front road width (ft)') }}</span>
        </label>
      </div>
    </div>
  @endif

  @if ($all || $type !== 'landowner')
    <div data-for="buyer">
      <div class="form__row">
        <label class="field field--select">
          <select name="residence" required data-required>
            <option value="" disabled @selected(empty($selected)) hidden></option>
            @foreach ($residences as $r)
              @php($label = $r['name'] . ' · ' . explode(',', (string) $r['location'])[0])
              <option @selected(($selected ?? null) === $r['name'])>{{ $label }}</option>
            @endforeach
            <option>{{ $L('label_not_sure', 'Not sure yet: advise me') }}</option>
          </select>
          <span>{{ $L('label_residence', 'Residence of interest') }}</span>
        </label>
      </div>
    </div>
  @endif

  <fieldset class="form__row pref">
    <legend>{{ $L('label_pref', 'Preferred contact') }}</legend>
    <label><input type="radio" name="pref" value="call" checked><span>{{ $L('label_call', 'Call') }}</span></label>
    <label><input type="radio" name="pref" value="whatsapp"><span>{{ $L('label_whatsapp', 'WhatsApp') }}</span></label>
    <label><input type="radio" name="pref" value="email"><span>{{ $L('label_email_pref', 'Email') }}</span></label>
  </fieldset>
  <div class="form__row">
    <label class="field">
      <textarea name="message" rows="3" placeholder=" "></textarea>
      <span>{{ $L('label_message', 'Message (optional)') }}</span>
    </label>
  </div>
  <div class="form__submit">
    <button type="submit" class="btn btn--dark"><span>{{ ($button ?? '') !== '' ? $button : $L('button', 'Request a Consultation') }}</span></button>
    <p class="form__note">{{ $L('note', 'By submitting, you agree to be contacted about HOME TECH residences. We never share your details.') }}</p>
  </div>
  <p class="form__error" role="alert">{{ str_replace('{phone}', cms('contact.phone', ''), $L('error', 'Something went wrong. Please try again, or call us on {phone}.')) }}</p>
  <div class="form__thanks" role="status" aria-live="polite">
    <div data-column="{{ $type === 'landowner' ? 'doric' : 'corinthian' }}" aria-hidden="true"></div>
    <h3>{{ $L('thanks_title', 'Thank you.') }}</h3>
    <p @if ($all) data-buyer="{{ $thanks['buyer'] }}" data-landowner="{{ $thanks['landowner'] }}" data-general="{{ $thanks['general'] }}" @endif>{{ $thanks[$type === 'landowner' ? 'landowner' : 'buyer'] }}</p>
  </div>
</form>
