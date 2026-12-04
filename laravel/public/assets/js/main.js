/* HOME TECH Development Ltd — homepage interactions */
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;
  const hasGSAP = typeof window.gsap !== 'undefined';
  const body = document.body;

  /* ---------- Split manifesto into words ---------- */
  $$('.split-words').forEach(el => {
    el.innerHTML = el.textContent.trim().split(/\s+/).map(w => `<span class="w">${w}</span>`).join(' ');
  });

  /* ---------- Smooth scroll ---------- */
  let lenis = null;
  if (!reduce && typeof window.Lenis !== 'undefined') {
    lenis = new Lenis({ duration: 1.15, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true });
    lenis.stop();
    if (hasGSAP) {
      gsap.registerPlugin(ScrollTrigger);
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add(t => lenis.raf(t * 1000));
      gsap.ticker.lagSmoothing(0);
    } else {
      const raf = t => { lenis.raf(t); requestAnimationFrame(raf); };
      requestAnimationFrame(raf);
    }
  } else if (hasGSAP) {
    gsap.registerPlugin(ScrollTrigger);
  }

  // Anchor links
  $$('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const id = a.getAttribute('href');
      if (id.length < 2) { e.preventDefault(); return; }
      const target = $(id);
      if (!target) return;
      e.preventDefault();
      closeMenu();
      if (lenis) lenis.scrollTo(target, { offset: 0, duration: 1.6 });
      else target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' });
    });
  });

  /* ---------- Menu ---------- */
  const burger = $('.burger');
  const menu = $('#menu');
  function closeMenu() {
    if (!body.classList.contains('menu-open')) return;
    body.classList.remove('menu-open');
    burger.setAttribute('aria-expanded', 'false');
    menu.setAttribute('aria-hidden', 'true');
    lenis && lenis.start();
  }
  burger.addEventListener('click', () => {
    const open = !body.classList.contains('menu-open');
    if (!open) return closeMenu();
    body.classList.add('menu-open');
    burger.setAttribute('aria-expanded', 'true');
    menu.setAttribute('aria-hidden', 'false');
    lenis && lenis.stop();
    if (hasGSAP && !reduce) gsap.fromTo('.menu__nav a', { yPercent: 60, opacity: 0 }, { yPercent: 0, opacity: 1, stagger: .06, duration: 1, ease: 'expo.out', delay: .25 });
  });
  addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });

  /* ---------- Header: theme + hide on scroll ---------- */
  const header = $('.header');
  const waFloat = $('.wa-float');
  const mobileBar = $('.mobile-bar');
  let lastY = 0;
  function onScroll() {
    const y = window.scrollY;
    header.classList.toggle('is-scrolled', y > 40);
    header.classList.toggle('is-hidden', y > 400 && y > lastY + 2 && !body.classList.contains('menu-open'));
    if (y < lastY - 2) header.classList.remove('is-hidden');
    lastY = y;
    const past = y > window.innerHeight * .8;
    waFloat.classList.toggle('is-on', past);
    mobileBar.classList.toggle('is-on', past);

    // Theme from the section under the header
    const probe = header.offsetHeight / 2;
    const sections = $$('[data-header]');
    for (const s of sections) {
      const r = s.getBoundingClientRect();
      if (r.top <= probe && r.bottom > probe) { header.dataset.theme = s.dataset.header; break; }
    }
  }
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Cursor ---------- */
  if (finePointer) {
    const cursor = $('.cursor');
    const label = $('.cursor__label');
    let cx = innerWidth / 2, cy = innerHeight / 2, tx = cx, ty = cy;
    addEventListener('mousemove', e => { tx = e.clientX; ty = e.clientY; cursor.style.opacity = 1; });
    document.addEventListener('mouseleave', () => cursor.style.opacity = 0);
    (function loop() {
      cx += (tx - cx) * .2; cy += (ty - cy) * .2;
      cursor.style.transform = `translate3d(${cx}px, ${cy}px, 0)`;
      requestAnimationFrame(loop);
    })();
    $$('a, button, .addr, label').forEach(el => {
      el.addEventListener('mouseenter', () => cursor.classList.add('is-hover'));
      el.addEventListener('mouseleave', () => cursor.classList.remove('is-hover'));
    });
    $$('[data-cursor]').forEach(el => {
      el.addEventListener('mouseenter', () => { label.textContent = el.dataset.cursor; cursor.classList.add('is-view'); });
      el.addEventListener('mouseleave', () => cursor.classList.remove('is-view'));
    });

  }

  /* ---------- Address hover image ---------- */
  const float = $('.addr-float');
  const floatImg = $('img', float);
  if (finePointer) {
    let fx = 0, fy = 0, px = 0, py = 0, on = false;
    $$('.addr').forEach(a => {
      a.addEventListener('mouseenter', () => { floatImg.src = a.dataset.img; float.classList.add('is-on'); on = true; });
      a.addEventListener('mouseleave', () => { float.classList.remove('is-on'); on = false; });
    });
    addEventListener('mousemove', e => { fx = e.clientX + 40; fy = e.clientY - 150; });
    (function loop() {
      px += (fx - px) * .12; py += (fy - py) * .12;
      float.style.left = px + 'px'; float.style.top = py + 'px';
      requestAnimationFrame(loop);
    })();
  }

  /* ---------- Smart home hub (interactive demo) ---------- */
  const hub = $('.hub');
  if (hub) {
    const scene = $('.hub__scene', hub);
    const tabs = $$('.hub__tab', hub);
    const panels = $$('.ctl', hub);
    const setVars = vars => Object.entries(vars).forEach(([k, v]) => scene.style.setProperty(k, v));

    // Lighting scenes: tint colour, base brightness, saturation, colour temperature
    const scenes = {
      morning:   { tint: 'rgba(255, 238, 205, .12)', bright: 1.08, sat: 1.02, k: 4000 },
      evening:   { tint: 'rgba(242, 140, 60, .22)',  bright: .95,  sat: 1.05, k: 2700 },
      night:     { tint: 'rgba(28, 34, 70, .55)',    bright: .62,  sat: .8,   k: 2200 },
      entertain: { tint: 'rgba(214, 150, 70, .3)',   bright: 1,    sat: 1.15, k: 3000 }
    };
    const state = { tab: 'lighting', scene: 'evening', dim: 70, temp: 23.5, armed: true, outage: false };

    function render() {
      const s = scenes[state.scene];
      let bright = s.bright * (0.55 + state.dim / 220);
      let tint = s.tint;
      let vig = .45;
      if (state.tab === 'climate') {
        // cooler set-points read slightly blue, warmer ones amber
        const t = (state.temp - 23.5) / 5;
        tint = t < 0 ? `rgba(120, 170, 220, ${Math.min(.35, -t * .4)})` : `rgba(242, 150, 70, ${Math.min(.35, .12 + t * .3)})`;
        bright = .98;
      }
      if (state.tab === 'security') vig = state.armed ? .9 : .35;
      if (state.tab === 'energy' && state.outage) bright *= .9;
      setVars({ '--tint': tint, '--bright': bright.toFixed(3), '--sat': s.sat, '--vig': vig });
    }

    function activate(i, focus) {
      tabs.forEach((t, j) => {
        const on = i === j;
        t.setAttribute('aria-selected', on);
        t.tabIndex = on ? 0 : -1;
        panels[j].hidden = !on;
      });
      state.tab = tabs[i].dataset.key;
      if (focus) tabs[i].focus();
      render();
    }
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => activate(i));
      t.addEventListener('keydown', e => {
        const map = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 };
        if (map[e.key]) { e.preventDefault(); activate((i + map[e.key] + tabs.length) % tabs.length, true); }
        if (e.key === 'Home') { e.preventDefault(); activate(0, true); }
        if (e.key === 'End') { e.preventDefault(); activate(tabs.length - 1, true); }
      });
    });

    const segSelect = (btn) => { $$('button', btn.parentElement).forEach(b => b.classList.toggle('is-on', b === btn)); };

    // Lighting
    const kelvinOut = $('[data-kelvin]', hub), dimOut = $('[data-dim-out]', hub), dim = $('[data-dim]', hub);
    $$('[data-scene]', hub).forEach(b => b.addEventListener('click', () => {
      segSelect(b); state.scene = b.dataset.scene;
      const preset = { morning: 90, evening: 70, night: 25, entertain: 85 }[state.scene];
      state.dim = preset; dim.value = preset; dimOut.textContent = preset;
      kelvinOut.textContent = scenes[state.scene].k;
      render();
    }));
    dim.addEventListener('input', () => { state.dim = +dim.value; dimOut.textContent = dim.value; render(); });

    // Climate
    const tempOut = $('[data-temp]', hub), pm = $('[data-pm]', hub);
    $$('[data-temp-step]', hub).forEach(b => b.addEventListener('click', () => {
      state.temp = Math.min(28, Math.max(18, state.temp + parseFloat(b.dataset.tempStep)));
      tempOut.textContent = state.temp.toFixed(1);
      render();
    }));
    $$('[data-mode]', hub).forEach(b => b.addEventListener('click', () => {
      segSelect(b);
      pm.textContent = { Cool: 7, Auto: 8, Dry: 6 }[b.dataset.mode];
    }));

    // Access
    const lock = $('[data-lock]', hub), lockText = $('[data-lock-text]', hub), accessNote = $('[data-access-note]', hub);
    let relock;
    lock.addEventListener('click', () => {
      const open = lock.getAttribute('aria-pressed') !== 'true';
      lock.setAttribute('aria-pressed', open);
      lockText.textContent = open ? 'Unlocked' : 'Locked';
      accessNote.textContent = open ? 'Welcome home. The door will re-lock in 10 seconds.' : 'Face recognition and app entry are active.';
      clearTimeout(relock);
      if (open) relock = setTimeout(() => lock.click(), 10000);
    });
    $('[data-pass]', hub).addEventListener('click', () => {
      const code = 'HT-' + Math.floor(1000 + Math.random() * 9000);
      accessNote.innerHTML = `Visitor pass <b>${code}</b> sent. Valid until 9:00 pm today.`;
    });

    // Security
    const arm = $('[data-arm]', hub), armText = $('[data-arm-text]', hub);
    arm.addEventListener('change', () => {
      state.armed = arm.checked;
      armText.textContent = arm.checked ? 'Armed · Away mode' : 'Disarmed · Home mode';
      hub.classList.toggle('is-disarmed', !arm.checked);
      render();
    });

    // Energy
    const outageBtn = $('[data-outage]', hub), energyNote = $('[data-energy-note]', hub), meter = $('[data-meter]', hub);
    const src = k => $(`[data-src="${k}"]`, hub);
    let outageTimer;
    outageBtn.addEventListener('click', () => {
      clearTimeout(outageTimer);
      if (!state.outage) {
        state.outage = true;
        hub.classList.remove('is-flicker'); void hub.offsetWidth; hub.classList.add('is-flicker');
        src('grid').classList.remove('is-on'); src('grid').classList.add('is-off');
        energyNote.textContent = 'Grid outage detected. Switching to back-up…';
        meter.style.width = '12%';
        outageTimer = setTimeout(() => {
          src('gen').classList.add('is-on');
          energyNote.innerHTML = 'Generator online in <b>0.8 s</b>. Lifts, lights and climate uninterrupted.';
          meter.style.width = '68%';
        }, 1100);
        outageBtn.innerHTML = 'Restore the grid <i>→</i>';
      } else {
        state.outage = false;
        src('grid').classList.remove('is-off'); src('grid').classList.add('is-on'); src('gen').classList.remove('is-on');
        energyNote.textContent = 'All systems normal. Solar is covering 28% of common areas.';
        meter.style.width = '72%';
        outageBtn.innerHTML = 'Simulate a power cut <i>→</i>';
      }
      render();
    });

    // Concierge
    const reqs = $('[data-reqs]', hub);
    $$('[data-req]', hub).forEach(b => b.addEventListener('click', () => {
      const empty = $('.reqs__empty', reqs); if (empty) empty.remove();
      const li = document.createElement('li');
      li.innerHTML = `<span class="dot dot--ok"></span>${b.dataset.req} requested<span>${/\d+ min$/.test(b.dataset.eta) ? 'arriving in ' : ''}${b.dataset.eta}</span>`;
      reqs.prepend(li);
      while (reqs.children.length > 3) reqs.lastElementChild.remove();
      b.classList.add('is-on'); setTimeout(() => b.classList.remove('is-on'), 600);
    }));

    // Live clock (Dhaka time)
    const clock = $('.hub__clock', hub);
    const tick = () => { clock.textContent = new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Dhaka' }).format(new Date()) + ' Dhaka'; };
    tick(); setInterval(tick, 30000);

    render();
  }

  /* ---------- Orders: active state ---------- */
  const numerals = ['I', 'II', 'III'];
  const arts = $$('.orders__art');
  const current = $('.orders__current');
  const orders = $$('.order');
  const io = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (!en.isIntersecting) return;
      const i = +en.target.dataset.index;
      orders.forEach(o => o.classList.toggle('is-active', o === en.target));
      arts.forEach((a, k) => a.classList.toggle('is-active', k === i));
      current.textContent = numerals[i];
    });
  }, { rootMargin: '-45% 0px -45% 0px' });
  orders.forEach(o => io.observe(o));

  /* ---------- Orders (mobile): one-at-a-time slider ---------- */
  const ordersList = $('.orders__list');
  if (ordersList && orders.length) {
    const oPrev = $('.orders__arrow--prev');
    const oNext = $('.orders__arrow--next');
    const oDots = $$('.orders__dot');
    const idx = () => Math.round(ordersList.scrollLeft / (ordersList.clientWidth || 1));
    const go = i => {
      i = Math.max(0, Math.min(orders.length - 1, i));
      ordersList.scrollTo({ left: orders[i].offsetLeft - orders[0].offsetLeft, behavior: 'smooth' });
    };
    const sync = () => {
      const i = idx();
      oDots.forEach((d, k) => d.classList.toggle('is-active', k === i));
      if (oPrev) oPrev.disabled = i <= 0;
      if (oNext) oNext.disabled = i >= orders.length - 1;
    };
    oPrev && oPrev.addEventListener('click', () => go(idx() - 1));
    oNext && oNext.addEventListener('click', () => go(idx() + 1));
    oDots.forEach(d => d.addEventListener('click', () => go(+d.dataset.index)));
    ordersList.addEventListener('scroll', sync, { passive: true });
    addEventListener('resize', sync);
    sync();
  }

  /* ---------- Smart (mobile): "more tabs" arrow ---------- */
  const hubTabs = $('.hub__tabs');
  const hubMore = $('.hub__more:not(.hub__more--prev)');
  const hubBack = $('.hub__more--prev');
  if (hubTabs && hubMore) {
    const hubSync = () => {
      const atEnd = hubTabs.scrollLeft >= hubTabs.scrollWidth - hubTabs.clientWidth - 4;
      hubMore.classList.toggle('is-hidden', atEnd);
      hubBack && hubBack.classList.toggle('is-hidden', !atEnd);
    };
    hubMore.addEventListener('click', () => hubTabs.scrollBy({ left: hubTabs.clientWidth * .6, behavior: 'smooth' }));
    hubBack && hubBack.addEventListener('click', () => hubTabs.scrollBy({ left: -hubTabs.clientWidth * .6, behavior: 'smooth' }));
    hubTabs.addEventListener('scroll', hubSync, { passive: true });
    addEventListener('resize', hubSync);
    hubSync();
  }

  /* ---------- Journey (mobile): side-by-side slider ---------- */
  const jTrack = $('.journey .steps');
  if (jTrack) {
    const jSteps = $$('.step', jTrack);
    const jPrev = $('.journey__arrow--prev');
    const jNext = $('.journey__arrow--next');
    const jDots = $$('.journey__dot');
    const pos = k => jSteps[k].offsetLeft - jSteps[0].offsetLeft;
    const jIdx = () => {
      if (jTrack.scrollLeft >= jTrack.scrollWidth - jTrack.clientWidth - 4) return jSteps.length - 1;
      return jSteps.reduce((b, _, k) => Math.abs(pos(k) - jTrack.scrollLeft) < Math.abs(pos(b) - jTrack.scrollLeft) ? k : b, 0);
    };
    const jGo = k => {
      k = Math.max(0, Math.min(jSteps.length - 1, k));
      jTrack.scrollTo({ left: pos(k), behavior: 'smooth' });
    };
    const jSync = () => {
      const i = jIdx();
      jDots.forEach((d, k) => d.classList.toggle('is-active', k === i));
      if (jPrev) jPrev.disabled = i <= 0;
      if (jNext) jNext.disabled = i >= jSteps.length - 1;
    };
    jPrev && jPrev.addEventListener('click', () => jGo(jIdx() - 1));
    jNext && jNext.addEventListener('click', () => jGo(jIdx() + 1));
    jDots.forEach(d => d.addEventListener('click', () => jGo(+d.dataset.index)));
    jTrack.addEventListener('scroll', jSync, { passive: true });
    addEventListener('resize', jSync);
    jSync();
  }

  /* ---------- Form ---------- */
  const form = $('.form');
  form.addEventListener('submit', e => {
    e.preventDefault();
    let ok = true;
    const name = form.elements.name, phone = form.elements.phone, res = form.elements.residence;
    [[name, name.closest('.field')], [phone, phone.closest('.field--phone')], [res, res.closest('.field')]].forEach(([inp, wrap]) => {
      const bad = !inp.value.trim() || (inp === phone && inp.value.replace(/\D/g, '').length < 7);
      wrap.classList.toggle('is-invalid', bad);
      if (bad) ok = false;
    });
    if (!ok) return;
    const err = $('.form__error', form);
    const btn = $('button[type="submit"]', form);
    if (err) err.hidden = true;
    form.classList.remove('is-error');
    if (btn) { btn.disabled = true; btn.style.opacity = '.6'; }
    const token = form.elements._token ? form.elements._token.value : ($('meta[name="csrf-token"]') || {}).content;
    fetch(form.action, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': token || '' },
      body: new FormData(form)
    }).then(res => {
      if (!res.ok) throw new Error('HTTP ' + res.status);
      form.classList.add('is-sent');
    }).catch(() => {
      form.classList.add('is-error');
      if (err) err.hidden = false;
    }).finally(() => {
      if (btn) { btn.disabled = false; btn.style.opacity = ''; }
    });
  });
  form.addEventListener('input', e => {
    const w = e.target.closest('.field, .field--phone');
    w && w.classList.remove('is-invalid');
  });

  /* ---------- Residences (mobile): mouse drag + arrows ---------- */
  const resTrack = $('.residences__track');
  if (resTrack) {
    const mobile = matchMedia('(max-width: 960px)');
    const prev = $('.residences__arrow--prev');
    const next = $('.residences__arrow--next');
    const cards = () => $$('.res-card', resTrack);
    const step = () => { const c = cards(); return c.length > 1 ? c[1].offsetLeft - c[0].offsetLeft : resTrack.clientWidth * .8; };
    const update = () => {
      const max = resTrack.scrollWidth - resTrack.clientWidth - 4;
      const firstCard = cards()[0];
      const start = firstCard ? firstCard.getBoundingClientRect().left - resTrack.getBoundingClientRect().left + resTrack.scrollLeft : 0;
      prev && prev.classList.toggle('is-hidden', resTrack.scrollLeft <= start + 4);
      next && next.classList.toggle('is-hidden', resTrack.scrollLeft >= max);
    };
    const dotsWrap = $('.residences__dots');
    if (dotsWrap) {
      cards().forEach((c, k) => {
        const d = document.createElement('button');
        d.type = 'button'; d.className = 'residences__dot' + (k === 0 ? ' is-active' : '');
        d.setAttribute('aria-label', 'Go to slide ' + (k + 1));
        d.addEventListener('click', () => resTrack.scrollTo({ left: c.offsetLeft - cards()[0].offsetLeft, behavior: 'smooth' }));
        dotsWrap.appendChild(d);
      });
      const syncDots = () => {
        const c = cards(), dots = $$('.residences__dot', dotsWrap);
        const max = resTrack.scrollWidth - resTrack.clientWidth - 4;
        let i = resTrack.scrollLeft >= max ? c.length - 1
          : c.reduce((b, el, k) => Math.abs(el.offsetLeft - c[0].offsetLeft - resTrack.scrollLeft) < Math.abs(c[b].offsetLeft - c[0].offsetLeft - resTrack.scrollLeft) ? k : b, 0);
        dots.forEach((d, k) => d.classList.toggle('is-active', k === i));
      };
      resTrack.addEventListener('scroll', syncDots, { passive: true });
      addEventListener('resize', syncDots);
    }
    prev && prev.addEventListener('click', () => resTrack.scrollBy({ left: -step(), behavior: 'smooth' }));
    next && next.addEventListener('click', () => resTrack.scrollBy({ left: step(), behavior: 'smooth' }));
    resTrack.addEventListener('scroll', update, { passive: true });
    addEventListener('resize', update);
    update();

    let down = false, moved = false, startX = 0, startLeft = 0;
    resTrack.addEventListener('pointerdown', e => {
      if (!mobile.matches || e.pointerType !== 'mouse' || e.button !== 0) return;
      down = true; moved = false; startX = e.clientX; startLeft = resTrack.scrollLeft;
    });
    addEventListener('pointermove', e => {
      if (!down) return;
      const dx = e.clientX - startX;
      if (!moved && Math.abs(dx) > 5) { moved = true; resTrack.classList.add('is-dragging'); }
      if (moved) resTrack.scrollLeft = startLeft - dx;
    });
    addEventListener('pointerup', () => {
      if (!down) return;
      down = false;
      if (!moved) return;
      // Settle on the nearest card, then hand back to CSS scroll-snap
      const base = resTrack.getBoundingClientRect().left - resTrack.scrollLeft;
      const max = resTrack.scrollWidth - resTrack.clientWidth;
      const points = cards().map(c => Math.min(max, c.getBoundingClientRect().left - base));
      const target = points.reduce((a, b) => Math.abs(b - resTrack.scrollLeft) < Math.abs(a - resTrack.scrollLeft) ? b : a, points[0] ?? 0);
      resTrack.scrollTo({ left: target, behavior: 'smooth' });
      setTimeout(() => resTrack.classList.remove('is-dragging'), 450);
      setTimeout(() => { moved = false; }, 0);
    });
    resTrack.addEventListener('click', e => { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);
    resTrack.addEventListener('dragstart', e => { if (mobile.matches) e.preventDefault(); });
  }

  /* ---------- Intro + scroll animations ---------- */
  const preloader = $('.preloader');

  function finishLoad() {
    body.classList.remove('is-loading');
    lenis && lenis.start();
  }

  if (!hasGSAP || reduce) {
    preloader.remove();
    finishLoad();
    $$('.manifesto__text .w').forEach(w => w.style.opacity = 1);
    return;
  }

  const intro = gsap.timeline({ defaults: { ease: 'expo.out' } });
  intro
    .to('.preloader__art img', { clipPath: 'inset(0% 0 0 0)', duration: 1.8, ease: 'power2.inOut' })
    .to('.preloader__word', { opacity: 1, letterSpacing: '.36em', duration: 1.2 }, '-=.9')
    .to('.preloader__inner', { opacity: 0, y: -20, duration: .6, ease: 'power2.in' }, '+=.15')
    .to(preloader, { yPercent: -100, duration: 1.1, ease: 'expo.inOut' }, '-=.1')
    .from('.hero__building img', { yPercent: 14, opacity: 0, duration: 2.4, ease: 'expo.out' }, '-=.9')
    .from('.hero__title .line > span', { yPercent: 110, duration: 1.4, stagger: .12 }, '-=2.1')
    .from(['.hero__lede', '.hero__ctas', '.hero__foot'], { y: 30, opacity: 0, duration: 1.2, stagger: .1 }, '-=1.2')
    .from('.header > *', { y: -24, opacity: 0, duration: 1.2, stagger: .08, clearProps: 'transform,opacity' }, '-=1.4')
    .add(() => { preloader.remove(); finishLoad(); ScrollTrigger.refresh(); });

  // Hero: the camera tilts down the facade and the building rises over the headline
  const hero = $('.hero');
  const building = $('.hero__building');
  const heroTl = gsap.timeline({ defaults: { ease: 'none' } })
    .to(building, { y: () => -(building.offsetHeight - hero.offsetHeight * .45) }, 0)
    .fromTo('.hero__building img', { scale: 1.06 }, { scale: 1 }, 0)
    .to('.hero__mark', { y: () => -hero.offsetHeight * .1 }, 0)
    .to('.hero__sky', { yPercent: -8 }, 0);
  ScrollTrigger.create({
    animation: heroTl,
    trigger: hero,
    start: 'top top',
    end: () => '+=' + hero.offsetHeight * 1.1,
    pin: true,
    scrub: 1,
    invalidateOnRefresh: true
  });

  // Manifesto word reveal
  gsap.to('.manifesto__text .w', {
    opacity: 1, stagger: .1, ease: 'none',
    scrollTrigger: { trigger: '.manifesto__text', start: 'top 80%', end: 'bottom 45%', scrub: true }
  });
  gsap.from('.manifesto__ornament', { yPercent: 20, ease: 'none', scrollTrigger: { trigger: '.manifesto', start: 'top bottom', end: 'bottom top', scrub: true } });
  gsap.fromTo('.manifesto__ornament path', { strokeDasharray: 1, strokeDashoffset: 1 }, {
    strokeDashoffset: 0, duration: 2.4, ease: 'power2.inOut', stagger: .004,
    scrollTrigger: { trigger: '.manifesto', start: 'top 60%' }
  });

  // Headings & generic reveals
  $$('.reveal-up').forEach(el => {
    gsap.from(el, { y: 60, opacity: 0, duration: 1.4, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 88%' } });
  });
  $$('.eyebrow').forEach(el => {
    if (el.closest('.hero, .sig')) return;
    gsap.from(el, { x: -20, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 90%' } });
  });
  $$('.lede, .step, .contact-list li, .nrb, .addr').forEach(el => {
    gsap.from(el, { y: 36, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 92%' } });
  });

  // Smart hub: stage reveal
  gsap.fromTo('.hub__stage', { clipPath: 'inset(100% 0 0 0)' }, { clipPath: 'inset(0% 0 0 0)', duration: 1.6, ease: 'expo.inOut', scrollTrigger: { trigger: '.hub', start: 'top 80%' } });
  gsap.fromTo('.hub__scene img', { scale: 1.25 }, { scale: 1.03, duration: 2, ease: 'expo.out', scrollTrigger: { trigger: '.hub', start: 'top 80%' } });
  gsap.from('.hub__panel', { y: 40, opacity: 0, duration: 1.2, delay: .6, ease: 'expo.out', scrollTrigger: { trigger: '.hub', start: 'top 80%' } });
  gsap.from('.hub__tab', { y: 24, opacity: 0, duration: 1, stagger: .08, ease: 'expo.out', scrollTrigger: { trigger: '.hub__tabs', start: 'top 85%' } });

  // Landowners parallax
  gsap.fromTo('.landowners__media', { yPercent: -8 }, { yPercent: 8, ease: 'none', scrollTrigger: { trigger: '.landowners', start: 'top bottom', end: 'bottom top', scrub: true } });

  // Journey numerals
  gsap.from('.step__numeral', { scale: .6, opacity: 0, duration: 1.2, stagger: .15, ease: 'expo.out', scrollTrigger: { trigger: '.steps', start: 'top 80%' } });

  // Residences: horizontal scroll on desktop
  const mm = gsap.matchMedia();
  mm.add('(min-width: 961px)', () => {
    const track = $('.residences__track');
    const getX = () => -(track.scrollWidth - window.innerWidth);
    const tween = gsap.to(track, {
      x: getX, ease: 'none',
      scrollTrigger: {
        trigger: '.residences', start: 'top top', end: () => '+=' + (track.scrollWidth - window.innerWidth) * 1.6,
        pin: '.residences__pin', scrub: 1, invalidateOnRefresh: true
      }
    });
    $$('.res-card__media img').forEach(img => {
      gsap.fromTo(img, { xPercent: -6 }, { xPercent: 6, ease: 'none', scrollTrigger: { trigger: img.closest('.res-card'), containerAnimation: tween, start: 'left right', end: 'right left', scrub: true } });
    });
    return () => gsap.set(track, { x: 0 });
  });

  /* ---------- Signature: pinned scroll story ---------- */
  mm.add('(min-width: 961px)', () => {
    const section = $('.signature');
    const stage = $('.sig');
    const frames = $$('.sig__frame', stage);
    const items = $$('.sig__item', stage);
    const copy = $('.sig__copy', stage);
    const n = frames.length;
    section.classList.add('is-pinned');

    // Layout slots, measured from the stage (recomputed on refresh)
    const L = {};
    const measure = () => {
      const W = stage.clientWidth, H = stage.clientHeight;
      const top = Math.max(96, H * .11), bottom = Math.max(40, H * .06);
      const main = { left: W * .22, top, width: W * .46, height: H - top - bottom };
      const tw = Math.min(W * .085, H * .16);
      const colX = main.left + main.width + W * .04;
      L.small = { left: W * .4, top: (H - W * .2 * .68) / 2, width: W * .2, height: W * .2 * .68 };
      L.full = { left: 0, top: 0, width: W, height: H };
      L.main = main;
      L.next = { left: colX, top: main.top + main.height - tw * 1.12, width: tw, height: tw * 1.12 };
      L.prev = { left: main.left - tw - W * .03, top: main.top, width: tw, height: tw * .95 };
      L.gone = { ...L.prev, top: L.prev.top - H * .3 };
      gsap.set(copy, { left: colX, top: main.top + main.height * .2, width: Math.min(W * .2, 320) });
    };
    measure();
    const at = key => ({
      left: () => L[key].left, top: () => L[key].top,
      width: () => L[key].width, height: () => L[key].height
    });

    // Initial state
    // Opens on the full-bleed image with the title showing; it scrolls in like a normal section
    gsap.set(frames[0], { ...at('full'), borderRadius: 0, zIndex: 1 });
    gsap.set(frames.slice(1), { ...at('next'), y: 60, autoAlpha: 0 });
    gsap.set(items.map(i => [...i.children]).flat(), { y: 40, autoAlpha: 0 });
    gsap.set('.sig__foot', { autoAlpha: 0 });

    const itemIn = i => gsap.to([...items[i].children], { y: 0, autoAlpha: 1, duration: .45, stagger: .06, ease: 'power3.out' });
    const itemOut = i => gsap.to([...items[i].children], { y: -30, autoAlpha: 0, duration: .35, stagger: .04, ease: 'power2.in' });

    const tl = gsap.timeline({ defaults: { ease: 'power3.inOut' } });
    tl.addLabel('full', 0)
      // 1. Brief hold on the full-bleed frame, then it settles into the gallery layout
      .to('.sig__line > span', { yPercent: -110, duration: .4, stagger: .06, ease: 'power2.in' }, .3)
      .to('.sig__title .eyebrow', { autoAlpha: 0, duration: .3 }, .3)
      .to('.sig__shade', { autoAlpha: 0, duration: .5 }, .4)
      .to(frames[0], { ...at('main'), borderRadius: 4, duration: 1 }, .3)
      .to(frames[1], { y: 0, autoAlpha: 1, duration: .5, ease: 'power3.out' }, .9)
      .add(itemIn(0), .9)
      .to('.sig__foot', { autoAlpha: 1, duration: .4 }, 1)
      .addLabel('s0', 1.4);

    // 3. Each step: main moves to the top-left thumbnail, next thumbnail grows into main
    for (let k = 1; k < n; k++) {
      const t = 1.6 + (k - 1) * 1.4;
      tl.add(itemOut(k - 1), t)
        .to(frames[k - 1], { ...at('prev'), duration: 1 }, t)
        .to(frames[k], { ...at('main'), zIndex: 2, duration: 1 }, t)
        .to('.sig__count-track', { yPercent: -100 * k / n, duration: .8 }, t + .1)
        .add(itemIn(k), t + .55);
      if (k > 1) tl.to(frames[k - 2], { ...at('gone'), autoAlpha: 0, duration: .8, ease: 'power2.in' }, t);
      if (frames[k + 1]) tl.to(frames[k + 1], { y: 0, autoAlpha: 1, duration: .5, ease: 'power3.out' }, t + .55);
      tl.addLabel('s' + k, t + 1.05);
    }
    tl.to({}, { duration: .3 });

    ScrollTrigger.create({
      animation: tl,
      trigger: section,
      start: 'top top',
      end: () => '+=' + tl.duration() * window.innerHeight * .7,
      pin: stage,
      scrub: 1,
      invalidateOnRefresh: true,
      onRefreshInit: measure
    });

    return () => section.classList.remove('is-pinned');
  });

  // Signature on smaller screens: simple reveals
  mm.add('(max-width: 960px)', () => {
    $$('.sig__frame').forEach(el => {
      gsap.fromTo(el, { clipPath: 'inset(100% 0 0 0)' }, { clipPath: 'inset(0% 0 0 0)', duration: 1.6, ease: 'expo.inOut', scrollTrigger: { trigger: el, start: 'top 85%' } });
    });
    $$('.sig__item, .sig__title .h2').forEach(el => {
      gsap.from(el, { y: 36, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 90%' } });
    });
  });

  addEventListener('load', () => ScrollTrigger.refresh());
})();
