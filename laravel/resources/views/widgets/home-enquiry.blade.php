@php
  $fm = cms('forms', []);
  $L = fn ($k, $def) => ($fm[$k] ?? '') !== '' ? $fm[$k] : $def;
  $codes = $fm['country_codes'] ?? [['value' => '+880', 'label' => 'BD +880']];
@endphp
    <!-- ============ ENQUIRY ============ -->
    <section class="enquiry section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
      <div class="wrap enquiry__grid">
        <div class="enquiry__intro">
          <p class="eyebrow">{{ $d['eyebrow'] ?? '' }}</p>
          <h2 class="h2 reveal-up">{!! cms_html($d['title'] ?? '') !!}</h2>
          <p class="lede">{{ cms_t($d['lede'] ?? '') }}</p>

          <ul class="contact-list">
            @foreach ($d['contacts'] ?? [] as $ci)
            @php($text = cms_t($ci['text'] ?? ''))
            <li><span>{{ $ci['label'] ?? '' }}</span>@if (str_contains($text, "\n"))<address>{!! nl2br(e($text), false) !!}</address>@elseif (($ci['url'] ?? '') !== '')<a href="{{ cms_url($ci['url']) }}">{{ $text }}</a>@else<span>{{ $text }}</span>@endif</li>
            @endforeach
          </ul>
        </div>

        <form class="form" action="{{ route('enquiry.store') }}" method="post" novalidate>
          @csrf
          <input type="hidden" name="type" value="buyer">
          <input type="hidden" name="source" value="{{ '/' . ltrim(request()->path(), '/') }}">
          <div class="form__row">
            <label class="field">
              <input type="text" name="name" placeholder=" " required autocomplete="name">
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
                <input type="tel" name="phone" placeholder=" " required autocomplete="tel-national">
                <span>{{ $L('label_phone', 'Phone number') }}</span>
              </label>
            </div>
            <label class="field">
              <input type="email" name="email" placeholder=" " autocomplete="email">
              <span>{{ $L('label_email', 'Email (optional)') }}</span>
            </label>
          </div>
          <div class="form__row">
            <label class="field field--select">
              <select name="residence" required>
                <option value="" disabled selected hidden></option>
                @foreach ($residences as $r)
                <option>{{ $r['name'] }} · {{ trim(explode(',', (string) $r['location'])[0]) }}</option>
                @endforeach
                <option>{{ $L('label_not_sure', 'Not sure yet: advise me') }}</option>
              </select>
              <span>{{ $L('label_residence', 'Residence of interest') }}</span>
            </label>
          </div>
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
            <button type="submit" class="btn btn--dark"><span>{{ ($d['button'] ?? '') !== '' ? $d['button'] : $L('button', 'Request a Consultation') }}</span></button>
            <p class="form__note">{{ $L('note', 'By submitting, you agree to be contacted about HOME TECH residences. We never share your details.') }}</p>
          </div>
          <p class="form__error" role="alert" hidden style="margin-top: 16px; font-size: 13.5px; color: var(--ember-deep);">{{ str_replace('{phone}', cms('contact.phone', ''), $L('error', 'Something went wrong. Please try again, or call us on {phone}.')) }}</p>
          <div class="form__thanks" role="status" aria-live="polite">
            <div data-column="corinthian" aria-hidden="true"></div>
            <h3>{{ $L('thanks_title', 'Thank you.') }}</h3>
            <p>{{ $L('thanks_buyer', 'A residence advisor will be in touch shortly.') }}</p>
          </div>
        </form>
      </div>
    </section>
