    <!-- ============ MODERN INTELLIGENCE ============ -->
    <section class="smart section" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="light">
      <div class="wrap">
        @include('widgets.partials.head', ['d' => $d])

        <div class="hub">
          <div class="hub__stage">
            <div class="hub__scene">
              @if (($d['image_mobile'] ?? '') !== '')<picture><source media="(max-width: 960px)" srcset="{{ cms_img($d['image_mobile']) }}">@endif<img src="{{ cms_img($d['image'] ?? '') }}" alt="{{ $d['alt'] ?? '' }}" loading="lazy">@if (($d['image_mobile'] ?? '') !== '')</picture>@endif
              <div class="hub__tint" aria-hidden="true"></div>
              <div class="hub__vignette" aria-hidden="true"></div>
            </div>

            <div class="hub__status" aria-hidden="true">
              <span class="hub__live"></span>
              <span>{{ $d['status'] ?? '' }}</span>
              <span class="hub__clock">--:--</span>
            </div>

            <div class="hub__panel" aria-live="polite">
              <!-- Lighting -->
              <div class="ctl" id="ctl-lighting" role="tabpanel" aria-labelledby="tab-lighting">
                <p class="ctl__label">{{ $d['lighting_label'] ?? '' }}</p>
                <div class="seg" role="group" aria-label="Lighting scene">
                  <button type="button" data-scene="morning">Morning</button>
                  <button type="button" data-scene="evening" class="is-on">Evening</button>
                  <button type="button" data-scene="night">Night</button>
                  <button type="button" data-scene="entertain">Entertain</button>
                </div>
                <div class="ctl__read"><span class="ctl__big" data-kelvin>2700</span><span class="ctl__unit">K</span><span class="ctl__sep">·</span><span data-dim-out>70</span><span class="ctl__unit">%</span></div>
                <label class="range"><span>Brightness</span><input type="range" min="10" max="100" value="70" data-dim aria-label="Brightness"></label>
              </div>

              <!-- Climate -->
              <div class="ctl" id="ctl-climate" role="tabpanel" aria-labelledby="tab-climate" hidden>
                <p class="ctl__label">{{ $d['climate_label'] ?? '' }}</p>
                <div class="temp">
                  <button type="button" class="temp__btn" data-temp-step="-0.5" aria-label="Cooler">−</button>
                  <div class="ctl__read"><span class="ctl__big" data-temp>23.5</span><span class="ctl__unit">°C</span></div>
                  <button type="button" class="temp__btn" data-temp-step="0.5" aria-label="Warmer">+</button>
                </div>
                <div class="seg" role="group" aria-label="Climate mode">
                  <button type="button" data-mode="Cool">Cool</button>
                  <button type="button" data-mode="Auto" class="is-on">Auto</button>
                  <button type="button" data-mode="Dry">Dry</button>
                </div>
                <p class="ctl__note"><span class="dot dot--ok"></span>{{ $d['climate_note'] ?? '' }} <b data-pm>8</b> µg/m³</p>
              </div>

              <!-- Access -->
              <div class="ctl" id="ctl-access" role="tabpanel" aria-labelledby="tab-access" hidden>
                <p class="ctl__label">{{ $d['access_label'] ?? '' }}</p>
                <button type="button" class="lockbtn" data-lock aria-pressed="false">
                  <svg viewBox="0 0 32 32" aria-hidden="true"><rect x="7" y="14" width="18" height="14" rx="2"/><path class="lockbtn__shackle" d="M11 14V10a5 5 0 0 1 10 0v4"/><circle cx="16" cy="21" r="1.6"/></svg>
                  <span><small>Front door</small><b data-lock-text>Locked</b></span>
                </button>
                <p class="ctl__note" data-access-note>{{ $d['access_note'] ?? '' }}</p>
                <button type="button" class="ctl__link" data-pass>{{ $d['access_pass'] ?? '' }} <i>→</i></button>
              </div>

              <!-- Security -->
              <div class="ctl" id="ctl-security" role="tabpanel" aria-labelledby="tab-security" hidden>
                <p class="ctl__label">{{ $d['security_label'] ?? '' }}</p>
                <label class="switch">
                  <input type="checkbox" data-arm checked>
                  <span class="switch__track"><span class="switch__thumb"></span></span>
                  <span data-arm-text>Armed · Away mode</span>
                </label>
                <ul class="cams">
                  @foreach ($d['cams'] ?? [] as $cam)
                  <li><span class="dot dot--live"></span>{{ $cam['text'] ?? '' }}<em>Live</em></li>
                  @endforeach
                </ul>
                <p class="ctl__note">{{ $d['security_note'] ?? '' }}</p>
              </div>

              <!-- Energy -->
              <div class="ctl" id="ctl-energy" role="tabpanel" aria-labelledby="tab-energy" hidden>
                <p class="ctl__label">{{ $d['energy_label'] ?? '' }}</p>
                <div class="sources">
                  <span data-src="grid" class="is-on">Grid</span>
                  <span data-src="gen">Generator</span>
                  <span data-src="solar" class="is-on">Solar</span>
                </div>
                <div class="meter"><span data-meter style="width:72%"></span></div>
                <p class="ctl__note" data-energy-note>{{ $d['energy_note'] ?? '' }}</p>
                <button type="button" class="ctl__link" data-outage>{{ $d['energy_button'] ?? '' }} <i>→</i></button>
              </div>

              <!-- Concierge -->
              <div class="ctl" id="ctl-concierge" role="tabpanel" aria-labelledby="tab-concierge" hidden>
                <p class="ctl__label">{{ $d['concierge_label'] ?? '' }}</p>
                <div class="seg seg--wrap" role="group" aria-label="Request a service">
                  <button type="button" data-req="Valet" data-eta="6 min">Valet</button>
                  <button type="button" data-req="Housekeeping" data-eta="20 min">Housekeeping</button>
                  <button type="button" data-req="Maintenance" data-eta="35 min">Maintenance</button>
                  <button type="button" data-req="Florist" data-eta="today, 5 pm">Florist</button>
                </div>
                <ul class="reqs" data-reqs><li class="reqs__empty">{{ $d['concierge_empty'] ?? '' }}</li></ul>
              </div>
            </div>
          </div>

          <div class="hub__tabs" role="tablist" aria-label="Smart home features" aria-orientation="vertical">
            <button type="button" class="hub__tab" role="tab" id="tab-lighting" aria-controls="ctl-lighting" aria-selected="true" data-key="lighting">
              <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M12 24h8M13 28h6M16 4a8 8 0 0 0-5 14.3c.7.6 1 1.4 1 2.2V22h8v-1.5c0-.8.4-1.6 1-2.2A8 8 0 0 0 16 4z"/></svg>
              <span class="hub__tab-body"><span class="hub__tab-title">{{ $d['lighting_title'] ?? '' }}</span><span class="hub__tab-desc"><span>{{ $d['lighting_desc'] ?? '' }}</span></span></span>
            </button>
            <button type="button" class="hub__tab" role="tab" id="tab-climate" aria-controls="ctl-climate" aria-selected="false" tabindex="-1" data-key="climate">
              <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 4v6M16 22v6M4 16h6M22 16h6"/><circle cx="16" cy="16" r="5"/></svg>
              <span class="hub__tab-body"><span class="hub__tab-title">{{ $d['climate_title'] ?? '' }}</span><span class="hub__tab-desc"><span>{{ $d['climate_desc'] ?? '' }}</span></span></span>
            </button>
            <button type="button" class="hub__tab" role="tab" id="tab-access" aria-controls="ctl-access" aria-selected="false" tabindex="-1" data-key="access">
              <svg viewBox="0 0 32 32" aria-hidden="true"><rect x="9" y="4" width="14" height="24" rx="2"/><circle cx="16" cy="15" r="4"/><path d="M14 23h4"/></svg>
              <span class="hub__tab-body"><span class="hub__tab-title">{{ $d['access_title'] ?? '' }}</span><span class="hub__tab-desc"><span>{{ $d['access_desc'] ?? '' }}</span></span></span>
            </button>
            <button type="button" class="hub__tab" role="tab" id="tab-security" aria-controls="ctl-security" aria-selected="false" tabindex="-1" data-key="security">
              <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3l10 4v8c0 7-4.5 11.5-10 14-5.5-2.5-10-7-10-14V7z"/><path d="M11.5 16l3 3 6-6"/></svg>
              <span class="hub__tab-body"><span class="hub__tab-title">{{ $d['security_title'] ?? '' }}</span><span class="hub__tab-desc"><span>{{ $d['security_desc'] ?? '' }}</span></span></span>
            </button>
            <button type="button" class="hub__tab" role="tab" id="tab-energy" aria-controls="ctl-energy" aria-selected="false" tabindex="-1" data-key="energy">
              <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M18 3L7 18h8l-2 11 12-16h-8z"/></svg>
              <span class="hub__tab-body"><span class="hub__tab-title">{{ $d['energy_title'] ?? '' }}</span><span class="hub__tab-desc"><span>{{ $d['energy_desc'] ?? '' }}</span></span></span>
            </button>
            <button type="button" class="hub__tab" role="tab" id="tab-concierge" aria-controls="ctl-concierge" aria-selected="false" tabindex="-1" data-key="concierge">
              <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M6 22h20M8 22a8 8 0 0 1 16 0M16 11V9M4 26h24"/></svg>
              <span class="hub__tab-body"><span class="hub__tab-title">{{ $d['concierge_title'] ?? '' }}</span><span class="hub__tab-desc"><span>{{ $d['concierge_desc'] ?? '' }}</span></span></span>
            </button>
          </div>
          <button type="button" class="hub__more" aria-label="More features" tabindex="-1"><span>→</span></button>
          <button type="button" class="hub__more hub__more--prev is-hidden" aria-label="Previous features" tabindex="-1"><span>←</span></button>
        </div>
      </div>
    </section>
