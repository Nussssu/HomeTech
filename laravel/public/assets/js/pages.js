/* HOME TECH Development Ltd — inner page interactions (same motion language as main.js) */
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;
  const hasGSAP = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';
  const body = document.body;
  const curtain = $('.curtain');
  const store = {
    get: k => { try { return sessionStorage.getItem(k); } catch (e) { return null; } },
    set: (k, v) => { try { sessionStorage.setItem(k, v); } catch (e) {} },
    del: k => { try { sessionStorage.removeItem(k); } catch (e) {} }
  };

  /* ---------- Split statements into words (keeps <em>) ---------- */
  $$('.split-words').forEach(el => {
    const walk = node => {
      [...node.childNodes].forEach(n => {
        if (n.nodeType === 3) {
          const frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(part => {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
            const s = document.createElement('span'); s.className = 'w'; s.textContent = part; frag.appendChild(s);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1) walk(n);
      });
    };
    walk(el);
  });

  // Line icons: normalise path lengths so they can be drawn like the column art
  $$('.benefit svg, .nrb__icon svg').forEach(svg => $$('path, circle, rect', svg).forEach(p => p.setAttribute('pathLength', '1')));

  /* ---------- Smooth scroll ---------- */
  let lenis = null;
  if (hasGSAP) gsap.registerPlugin(ScrollTrigger);
  if (!reduce && typeof window.Lenis !== 'undefined') {
    lenis = new Lenis({ duration: 1.15, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true });
    if (curtain && hasGSAP) lenis.stop();
    if (hasGSAP) {
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add(t => lenis.raf(t * 1000));
      gsap.ticker.lagSmoothing(0);
    } else {
      const raf = t => { lenis.raf(t); requestAnimationFrame(raf); };
      requestAnimationFrame(raf);
    }
  }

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
  burger && burger.addEventListener('click', () => {
    if (body.classList.contains('menu-open')) return closeMenu();
    body.classList.add('menu-open');
    burger.setAttribute('aria-expanded', 'true');
    menu.setAttribute('aria-hidden', 'false');
    lenis && lenis.stop();
    if (hasGSAP && !reduce) gsap.fromTo('.menu__nav a', { yPercent: 60, opacity: 0 }, { yPercent: 0, opacity: 1, stagger: .06, duration: 1, ease: 'expo.out', delay: .25 });
  });
  addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });

  // In-page anchors
  $$('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const id = a.getAttribute('href');
      if (id.length < 2) { e.preventDefault(); return; }
      const target = $(id);
      if (!target) return;
      e.preventDefault();
      closeMenu();
      if (lenis) lenis.scrollTo(target, { offset: id === '#top' ? 0 : -72, duration: 1.6 });
      else target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' });
    });
  });

  /* ---------- Page transitions: curtain falls before leaving ---------- */
  if (curtain && hasGSAP && !reduce) {
    $$('a[href]').forEach(a => {
      a.addEventListener('click', e => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if ((a.target && a.target !== '_self') || a.hasAttribute('download')) return;
        const url = new URL(a.href, location.href);
        if (url.origin !== location.origin || !/^https?:$/.test(url.protocol)) return;
        if (url.pathname === location.pathname && url.search === location.search) return; // same page / in-page hash
        if (url.pathname.startsWith('/assets/')) return;
        e.preventDefault();
        closeMenu();
        lenis && lenis.stop();
        gsap.killTweensOf(curtain);
        gsap.set(curtain, { visibility: 'visible', yPercent: 100 });
        gsap.set('.preloader__inner', { opacity: 0 });
        gsap.to(curtain, { yPercent: 0, duration: .8, ease: 'expo.inOut', onComplete: () => { location.href = url.href; } });
      });
    });
    // Back/forward cache: never come back to a closed curtain
    addEventListener('pageshow', e => {
      if (!e.persisted) return;
      gsap.set(curtain, { yPercent: -100, visibility: 'hidden' });
      body.classList.remove('is-loading');
      lenis && lenis.start();
    });
  }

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
    const past = y > window.innerHeight * .6;
    waFloat && waFloat.classList.toggle('is-on', past);
    mobileBar && mobileBar.classList.toggle('is-on', past);
    const probe = header.offsetHeight / 2;
    for (const s of $$('[data-header]')) {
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
    $$('a, button, .addr, label, summary').forEach(el => {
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
  if (float && finePointer) {
    const floatImg = $('img', float);
    let fx = 0, fy = 0, px = 0, py = 0;
    $$('.addr').forEach(a => {
      a.addEventListener('mouseenter', () => { floatImg.src = a.dataset.img; float.classList.add('is-on'); });
      a.addEventListener('mouseleave', () => float.classList.remove('is-on'));
    });
    addEventListener('mousemove', e => { fx = e.clientX + 40; fy = e.clientY - 150; });
    (function loop() {
      px += (fx - px) * .12; py += (fy - py) * .12;
      float.style.left = px + 'px'; float.style.top = py + 'px';
      requestAnimationFrame(loop);
    })();
  }
  $$('.addr[data-href]').forEach(a => {
    a.addEventListener('click', () => { location.href = a.dataset.href; });
    a.addEventListener('keydown', e => { if (e.key === 'Enter') location.href = a.dataset.href; });
  });

  /* ---------- Principles (About, mobile): one-at-a-time slider ---------- */
  const pTrack = $('.pillars--slider');
  if (pTrack) {
    const pItems = $$('.pillar', pTrack);
    const pPrev = $('.pillars__arrow--prev');
    const pNext = $('.pillars__arrow--next');
    const pDots = $$('.pillars__dot');
    const pIdx = () => Math.round(pTrack.scrollLeft / (pTrack.clientWidth || 1));
    const pGo = k => {
      k = Math.max(0, Math.min(pItems.length - 1, k));
      pTrack.scrollTo({ left: pItems[k].offsetLeft - pItems[0].offsetLeft, behavior: 'smooth' });
    };
    const pSync = () => {
      const i = pIdx();
      pDots.forEach((d, k) => d.classList.toggle('is-active', k === i));
      if (pPrev) pPrev.disabled = i <= 0;
      if (pNext) pNext.disabled = i >= pItems.length - 1;
    };
    pPrev && pPrev.addEventListener('click', () => pGo(pIdx() - 1));
    pNext && pNext.addEventListener('click', () => pGo(pIdx() + 1));
    pDots.forEach(d => d.addEventListener('click', () => pGo(+d.dataset.index)));
    pTrack.addEventListener('scroll', pSync, { passive: true });
    addEventListener('resize', pSync);
    pSync();
  }

  /* ---------- Residence filters ---------- */
  const grid = $('.res-grid');
  $$('.filters button').forEach(btn => {
    btn.addEventListener('click', () => {
      const f = btn.dataset.filter;
      $$('.filters button').forEach(b => { b.classList.toggle('is-on', b === btn); b.setAttribute('aria-pressed', b === btn); });
      let shown = 0;
      $$('.res-grid > [data-status]').forEach(card => {
        const on = f === 'all' || card.dataset.status === f;
        card.classList.toggle('is-filtered', !on);
        if (on) {
          shown++;
          if (hasGSAP && !reduce) gsap.fromTo(card, { y: 30, opacity: 0 }, { y: 0, opacity: 1, duration: .9, ease: 'expo.out', delay: shown * .06 });
        }
      });
      grid && grid.classList.toggle('is-empty', shown === 0);
      hasGSAP && ScrollTrigger.refresh();
    });
  });

  /* ---------- Residences collection (mobile): mouse drag + arrows ---------- */
  if (grid) {
    const rail = grid.closest('.res-index__rail');
    const mobile = matchMedia('(max-width: 960px)');
    const prev = rail && $('.residences__arrow--prev', rail);
    const next = rail && $('.residences__arrow--next', rail);
    const cards = () => $$('.res-card', grid).filter(c => !c.classList.contains('is-filtered'));
    const pos = c => c.getBoundingClientRect().left - grid.getBoundingClientRect().left + grid.scrollLeft;
    const step = () => { const c = cards(); return c.length > 1 ? pos(c[1]) - pos(c[0]) : grid.clientWidth * .8; };
    const update = () => {
      const c = cards();
      const max = grid.scrollWidth - grid.clientWidth - 4;
      const start = c[0] ? pos(c[0]) : 0;
      prev && prev.classList.toggle('is-hidden', !c.length || grid.scrollLeft <= start + 4);
      next && next.classList.toggle('is-hidden', !c.length || grid.scrollLeft >= max);
    };
    // Dots (mobile): one per visible card, rebuilt when the filter changes
    const dotsWrap = rail && $('.res-index__dots', rail);
    const syncDots = () => {
      if (!dotsWrap) return;
      const c = cards(), dots = $$('.res-index__dot', dotsWrap);
      if (!c.length) return;
      const max = grid.scrollWidth - grid.clientWidth - 4;
      const i = grid.scrollLeft >= max ? c.length - 1
        : c.reduce((b, el, k) => Math.abs(pos(el) - pos(c[0]) - grid.scrollLeft) < Math.abs(pos(c[b]) - pos(c[0]) - grid.scrollLeft) ? k : b, 0);
      dots.forEach((d, k) => d.classList.toggle('is-active', k === i));
    };
    const buildDots = () => {
      if (!dotsWrap) return;
      dotsWrap.innerHTML = '';
      cards().forEach((c, k) => {
        const d = document.createElement('button');
        d.type = 'button'; d.className = 'res-index__dot';
        d.setAttribute('aria-label', 'Go to slide ' + (k + 1));
        d.addEventListener('click', () => { const cs = cards(); grid.scrollTo({ left: pos(c) - pos(cs[0]), behavior: 'smooth' }); });
        dotsWrap.appendChild(d);
      });
      syncDots();
    };
    buildDots();
    $$('.filters button').forEach(b => b.addEventListener('click', () => setTimeout(buildDots, 60)));
    grid.addEventListener('scroll', syncDots, { passive: true });
    addEventListener('resize', syncDots);

    prev && prev.addEventListener('click', () => grid.scrollBy({ left: -step(), behavior: 'smooth' }));
    next && next.addEventListener('click', () => grid.scrollBy({ left: step(), behavior: 'smooth' }));
    grid.addEventListener('scroll', update, { passive: true });
    addEventListener('resize', update);
    $$('.filters button').forEach(b => b.addEventListener('click', () => { grid.scrollLeft = 0; setTimeout(update, 50); }));
    update();

    let down = false, moved = false, startX = 0, startLeft = 0;
    grid.addEventListener('pointerdown', e => {
      if (!mobile.matches || e.pointerType !== 'mouse' || e.button !== 0) return;
      down = true; moved = false; startX = e.clientX; startLeft = grid.scrollLeft;
    });
    addEventListener('pointermove', e => {
      if (!down) return;
      const dx = e.clientX - startX;
      if (!moved && Math.abs(dx) > 5) { moved = true; grid.classList.add('is-dragging'); }
      if (moved) grid.scrollLeft = startLeft - dx;
    });
    addEventListener('pointerup', () => {
      if (!down) return;
      down = false;
      if (!moved) return;
      // Settle on the nearest card, then hand back to CSS scroll-snap
      const max = grid.scrollWidth - grid.clientWidth;
      const points = cards().map(c => Math.min(max, pos(c)));
      const target = points.reduce((a, b) => Math.abs(b - grid.scrollLeft) < Math.abs(a - grid.scrollLeft) ? b : a, points[0] ?? 0);
      grid.scrollTo({ left: target, behavior: 'smooth' });
      setTimeout(() => grid.classList.remove('is-dragging'), 450);
      setTimeout(() => { moved = false; }, 0);
    });
    grid.addEventListener('click', e => { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);
    grid.addEventListener('dragstart', e => { if (mobile.matches) e.preventDefault(); });
  }

  /* ---------- FAQ: one open at a time ---------- */
  $$('.faq').forEach(list => {
    $$('details', list).forEach(d => d.addEventListener('toggle', () => {
      if (d.open) $$('details', list).forEach(o => { if (o !== d) o.open = false; });
      hasGSAP && setTimeout(() => ScrollTrigger.refresh(), 50);
    }));
  });

  /* ---------- Active row at the centre of the viewport (as the homepage orders) ---------- */
  const rowIO = new IntersectionObserver(entries => {
    entries.forEach(en => en.target.classList.toggle('is-active', en.isIntersecting));
  }, { rootMargin: '-44% 0px -44% 0px' });
  $$('.row-item, .spec__row, .unit').forEach(r => rowIO.observe(r));

  /* ---------- Chapters: sticky stage (Signature page) ---------- */
  const chapters = $$('.chapter-item');
  if (chapters.length) {
    const imgs = $$('.chapters__img');
    const current = $('.chapters__current');
    const setChapter = i => {
      chapters.forEach((c, k) => c.classList.toggle('is-active', k === i));
      imgs.forEach((im, k) => im.classList.toggle('is-active', k === i));
      if (current) current.textContent = String(i + 1).padStart(2, '0');
    };
    setChapter(0);
    const chIO = new IntersectionObserver(entries => {
      entries.forEach(en => { if (en.isIntersecting) setChapter(+en.target.dataset.index); });
    }, { rootMargin: '-45% 0px -45% 0px' });
    chapters.forEach(c => chIO.observe(c));
  }

  /* ---------- Journey steps (Landowners, mobile): arrows + dots ---------- */
  const jsTrack = $('.journey .steps');
  const jsDots = $$('.journey__dot');
  if (jsTrack && jsDots.length) {
    const jsSteps = $$('.step', jsTrack);
    const jsPrev = $('.journey__arrow--prev');
    const jsNext = $('.journey__arrow--next');
    const jsPos = k => jsSteps[k].offsetLeft - jsSteps[0].offsetLeft;
    const jsIdx = () => {
      if (jsTrack.scrollLeft >= jsTrack.scrollWidth - jsTrack.clientWidth - 4) return jsSteps.length - 1;
      return jsSteps.reduce((b, _, k) => Math.abs(jsPos(k) - jsTrack.scrollLeft) < Math.abs(jsPos(b) - jsTrack.scrollLeft) ? k : b, 0);
    };
    const jsGo = k => {
      k = Math.max(0, Math.min(jsSteps.length - 1, k));
      jsTrack.scrollTo({ left: jsPos(k), behavior: 'smooth' });
    };
    const jsSync = () => {
      const i = jsIdx();
      jsDots.forEach((d, k) => d.classList.toggle('is-active', k === i));
      if (jsPrev) jsPrev.disabled = i <= 0;
      if (jsNext) jsNext.disabled = i >= jsSteps.length - 1;
    };
    jsPrev && jsPrev.addEventListener('click', () => jsGo(jsIdx() - 1));
    jsNext && jsNext.addEventListener('click', () => jsGo(jsIdx() + 1));
    jsDots.forEach(d => d.addEventListener('click', () => jsGo(+d.dataset.index)));
    jsTrack.addEventListener('scroll', jsSync, { passive: true });
    addEventListener('resize', jsSync);
    jsSync();
  }

  /* ---------- Chapters (mobile): one-at-a-time slider ---------- */
  const chList = $('.chapters__list');
  if (chList && chapters.length) {
    const chPrev = $('.chapters__arrow--prev');
    const chNext = $('.chapters__arrow--next');
    const chDots = $$('.chapters__dot');
    const chIdx = () => Math.round(chList.scrollLeft / (chList.clientWidth || 1));
    const chGo = k => {
      k = Math.max(0, Math.min(chapters.length - 1, k));
      chList.scrollTo({ left: chapters[k].offsetLeft - chapters[0].offsetLeft, behavior: 'smooth' });
    };
    const chSync = () => {
      const i = chIdx();
      chDots.forEach((d, k) => d.classList.toggle('is-active', k === i));
      if (chPrev) chPrev.disabled = i <= 0;
      if (chNext) chNext.disabled = i >= chapters.length - 1;
    };
    chPrev && chPrev.addEventListener('click', () => chGo(chIdx() - 1));
    chNext && chNext.addEventListener('click', () => chGo(chIdx() + 1));
    chDots.forEach(d => d.addEventListener('click', () => chGo(+d.dataset.index)));
    chList.addEventListener('scroll', chSync, { passive: true });
    addEventListener('resize', chSync);
    chSync();
  }

  /* ---------- One form for everyone: "I am a" switches the relevant fields ---------- */
  $$('[data-enquiry-type]').forEach(fs => {
    const form = fs.closest('form');
    const apply = () => {
      const v = (fs.querySelector('input:checked') || {}).value || 'buyer';
      $$('[data-for]', form).forEach(g => {
        const on = g.dataset.for === v;
        g.hidden = !on;
        $$('input, select, textarea', g).forEach(i => { i.disabled = !on; });
        if (!on) $$('.is-invalid', g).forEach(w => w.classList.remove('is-invalid'));
      });
      const t = $('.form__thanks p', form);
      if (t && t.dataset[v]) t.textContent = t.dataset[v];
      if (hasGSAP) {
        const shown = $(`[data-for="${v}"]`, form);
        if (shown && !reduce) gsap.fromTo(shown, { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: .7, ease: 'expo.out' });
        ScrollTrigger.refresh();
      }
    };
    // Preselect from the link, e.g. /contact?type=landowner
    const q = new URLSearchParams(location.search).get('type');
    const pre = q && fs.querySelector(`input[value="${q.replace(/[^a-z]/g, '')}"]`);
    if (pre) pre.checked = true;
    fs.addEventListener('change', apply);
    apply();
  });

  /* ---------- Forms (POST to Laravel) ---------- */
  const token = $('meta[name="csrf-token"]')?.content;
  $$('form.form[data-enquiry]').forEach(form => {
    form.addEventListener('submit', async e => {
      e.preventDefault();
      let ok = true;
      $$('[data-required]', form).filter(inp => !inp.disabled && !inp.closest('[hidden]')).forEach(inp => {
        const wrap = inp.closest('.field--phone') || inp.closest('.field');
        const bad = !inp.value.trim() || (inp.name === 'phone' && inp.value.replace(/\D/g, '').length < 7);
        wrap && wrap.classList.toggle('is-invalid', bad);
        if (bad) ok = false;
      });
      if (!ok) return;
      form.classList.remove('is-error');
      form.classList.add('is-busy');
      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
          body: new FormData(form)
        });
        if (!res.ok) throw new Error(res.status);
        form.classList.add('is-sent');
        if (hasGSAP && !reduce) gsap.fromTo('.form__thanks > *', { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 1, stagger: .1, ease: 'expo.out', delay: .2 });
        if (lenis) lenis.scrollTo(form, { offset: -120 });
      } catch (err) {
        form.classList.add('is-error');
      } finally {
        form.classList.remove('is-busy');
      }
    });
    form.addEventListener('input', e => {
      const w = e.target.closest('.field--phone') || e.target.closest('.field');
      w && w.classList.remove('is-invalid');
    });
  });

  /* ---------- Counters ---------- */
  $$('[data-count]').forEach(el => {
    const end = parseFloat(el.dataset.count);
    const dec = (el.dataset.count.split('.')[1] || '').length;
    const pad = el.dataset.pad ? +el.dataset.pad : 0;
    const fmt = v => v.toFixed(dec).padStart(pad, '0');
    if (!hasGSAP || reduce) { el.textContent = fmt(end); return; }
    const o = { v: 0 };
    el.textContent = fmt(0);
    gsap.to(o, { v: end, duration: 2.2, ease: 'power3.out', onUpdate: () => el.textContent = fmt(o.v), scrollTrigger: { trigger: el, start: 'top 88%' } });
  });

  /* =========================================================
     Motion
     ========================================================= */
  function finishLoad() {
    body.classList.remove('is-loading');
    lenis && lenis.start();
  }

  if (!hasGSAP || reduce) {
    curtain && curtain.remove();
    finishLoad();
    $$('.split-words .w').forEach(w => w.style.opacity = 1);
    return;
  }

  /* ---------- Intro: the homepage preloader, identical timing, then the hero ---------- */
  const intro = gsap.timeline({ defaults: { ease: 'expo.out' } });
  if (curtain) {
    intro
      .to('.preloader__art img', { clipPath: 'inset(0% 0 0 0)', duration: 1.8, ease: 'power2.inOut' })
      .to('.preloader__word', { opacity: 1, letterSpacing: '.36em', duration: 1.2 }, '-=.9')
      .to('.preloader__inner', { opacity: 0, y: -20, duration: .6, ease: 'power2.in' }, '+=.15')
      .addLabel('lift', '-=.1')
      .to(curtain, { yPercent: -100, duration: 1.1, ease: 'expo.inOut' }, 'lift')
      .set(curtain, { visibility: 'hidden' })
      .add(() => { finishLoad(); ScrollTrigger.refresh(); }, 'lift+=.7');
  } else {
    intro.addLabel('lift', 0);
    finishLoad();
  }

  const at = 'lift+=.55';
  if ($('.page-hero')) {
    intro
      .from('.page-hero__media img', { scale: 1.22, duration: 2.6 }, 'lift+=.2')
      .from('.page-hero__title .line > span', { yPercent: 110, duration: 1.4, stagger: .12 }, at)
      .from(['.crumbs', '.page-hero__row', '.page-hero__foot'], { y: 30, opacity: 0, duration: 1.2, stagger: .1 }, 'lift+=.85');
  }
  intro.from('.header > *', { y: -24, opacity: 0, duration: 1.2, stagger: .08, clearProps: 'transform,opacity' }, at);

  /* ---------- Hero on scroll: image sinks, title lines drift apart ---------- */
  if ($('.page-hero')) {
    const heroTl = gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: { trigger: '.page-hero', start: 'top top', end: 'bottom top', scrub: 1 } });
    heroTl
      .to('.page-hero__media', { yPercent: 14 }, 0)
      .to('.page-hero__media img', { scale: 1.08 }, 0)
      .to('.page-hero__inner', { y: -80, opacity: .1 }, 0);
    $$('.page-hero__title .line').forEach((line, i) => heroTl.to(line, { xPercent: i % 2 ? 7 : -5 }, 0));
  }

  /* ---------- Statement word reveal + ornaments ---------- */
  $$('.split-words').forEach(el => {
    gsap.to($$('.w', el), { opacity: 1, stagger: .1, ease: 'none', scrollTrigger: { trigger: el, start: 'top 80%', end: 'bottom 50%', scrub: true } });
  });
  $$('.statement__ornament').forEach(el => {
    gsap.from(el, { yPercent: 20, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
  });
  $$('.statement__ornament, .pillar__art, .benefit svg, .nrb__icon svg, .res-card--more__art, [data-draw]').forEach(el => {
    const paths = $$('path, circle, rect', el);
    if (!paths.length) return;
    // Principles columns: start as soon as they enter the screen, draw quicker with a fast-in, soft-out ease,
    // and without GSAP's px rounding (which snapped each line straight from hidden to drawn)
    const quick = el.classList.contains('pillar__art');
    gsap.fromTo(paths, { strokeDasharray: 1, strokeDashoffset: 1 }, { strokeDashoffset: 0, duration: quick ? 1.2 : 2.2, ease: quick ? 'power3.out' : 'power2.inOut', stagger: quick ? .002 : .004, ...(quick ? { autoRound: false } : {}), scrollTrigger: { trigger: el, start: quick ? 'top 98%' : 'top 85%' } });
  });

  /* ---------- Headings & generic reveals ---------- */
  $$('.reveal-up').forEach(el => gsap.from(el, { y: 60, opacity: 0, duration: 1.4, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 88%' } }));
  $$('.eyebrow').forEach(el => {
    if (el.closest('.page-hero, .next-res')) return;
    gsap.from(el, { x: -20, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 90%' } });
  });
  $$('.lede, .step, .contact-list li, .nrb, .addr, .row-item, .pillar, .benefit, .criterion, .stat, .unit, .spec__row, .faq details, .checklist li, .desk, .nearby li, .hours li, .factbar__grid > div, .split__kicker, .prose p, .split__meta, .archwrap__caption, .chapters__counter, .statement__aside > *, [data-reveal]').forEach(el => {
    if (el.closest('.page-hero')) return;
    gsap.from(el, { y: 36, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 92%' } });
  });
  $$('.pills').forEach(list => gsap.from(list.children, { y: 16, opacity: 0, duration: .9, stagger: .06, ease: 'expo.out', scrollTrigger: { trigger: list, start: 'top 92%' } }));
  if ($('.res-grid')) gsap.from('.res-grid > :not(.res-grid__empty)', { x: 140, opacity: 0, duration: 1.5, stagger: .1, ease: 'expo.out', scrollTrigger: { trigger: '.res-index', start: 'top 65%' } });
  $$('.form').forEach(f => gsap.from(f, { y: 50, opacity: 0, duration: 1.4, ease: 'expo.out', scrollTrigger: { trigger: f, start: 'top 88%' } }));

  /* ---------- Images: curtain-up reveal, then gentle parallax ---------- */
  $$('[data-reveal-img]').forEach(el => {
    // Contact "Visit us" (mobile): drop the clip once revealed (clip + arch mask leaks a hairline at the box edges)
    const clearClip = el.closest('.visit') && matchMedia('(max-width: 960px)').matches;
    gsap.fromTo(el, { clipPath: 'inset(100% 0 0 0)' }, { clipPath: 'inset(0% 0 0 0)', duration: 1.6, ease: 'expo.inOut', scrollTrigger: { trigger: el, start: 'top 85%' }, onComplete: clearClip ? () => { el.style.clipPath = 'none'; } : undefined });
    const img = $('img', el);
    img && gsap.fromTo(img, { scale: 1.3 }, { scale: 1.12, duration: 2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 85%' } });
  });
  $$('.arch-frame:not(.chapters__frame .arch-frame) img, .next-res__media img').forEach(img => {
    gsap.fromTo(img, { yPercent: -5 }, { yPercent: 5, ease: 'none', scrollTrigger: { trigger: img.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
  });

  // Full-bleed backgrounds drift
  $$('.cta, .landowners').forEach(sec => {
    const media = $('.cta__media, .landowners__media', sec);
    media && gsap.fromTo(media, { yPercent: -8 }, { yPercent: 8, ease: 'none', scrollTrigger: { trigger: sec, start: 'top bottom', end: 'bottom top', scrub: true } });
  });
  $$('.cta__title').forEach(t => gsap.from(t, { letterSpacing: '.04em', duration: 2, ease: 'expo.out', scrollTrigger: { trigger: t, start: 'top 88%' } }));

  // Next residence: title slides in
  if ($('.next-res')) gsap.from('.next-res__title', { xPercent: -8, opacity: 0, duration: 1.6, ease: 'expo.out', scrollTrigger: { trigger: '.next-res', start: 'top 75%' } });

  // Journey numerals (as homepage)
  $$('.steps').forEach(s => gsap.from($$('.step__numeral', s), { scale: .6, opacity: 0, duration: 1.2, stagger: .15, ease: 'expo.out', scrollTrigger: { trigger: s, start: 'top 80%' } }));

  // Payment plan bar grows in
  if ($('.plan__bar')) gsap.from('.plan__seg', { scaleX: 0, transformOrigin: 'left', duration: 1.2, stagger: .12, ease: 'expo.inOut', scrollTrigger: { trigger: '.plan__bar', start: 'top 85%' } });

  /* ---------- Horizontal gallery (residence detail), as the homepage residences ---------- */
  const mm = gsap.matchMedia();
  mm.add('(min-width: 961px)', () => {
    const track = $('.hgallery__track');
    if (!track) return;
    const dist = () => Math.max(0, track.scrollWidth - window.innerWidth);
    const tween = gsap.to(track, {
      x: () => -dist(), ease: 'none',
      scrollTrigger: { trigger: '.hgallery', start: 'top top', end: () => '+=' + dist() * 1.4, pin: '.hgallery__pin', scrub: 1, invalidateOnRefresh: true }
    });
    $$('.hgallery__media img').forEach(img => {
      gsap.fromTo(img, { xPercent: -6 }, { xPercent: 6, ease: 'none', scrollTrigger: { trigger: img.closest('.hgallery__item'), containerAnimation: tween, start: 'left right', end: 'right left', scrub: true } });
    });
    gsap.to('.hgallery__progress span', { scaleX: 1, ease: 'none', scrollTrigger: { trigger: '.hgallery', start: 'top top', end: () => '+=' + dist() * 1.4, scrub: true } });
    return () => gsap.set(track, { x: 0 });
  });
  /* ---------- Residences collection: horizontal scroll, as the homepage residences ---------- */
  mm.add('(min-width: 961px)', () => {
    const track = $('.res-grid');
    if (!track) return;
    const dist = () => Math.max(0, track.scrollWidth - window.innerWidth);
    const len = () => '+=' + Math.max(dist() * 1.6, window.innerHeight * .5);
    const tween = gsap.to(track, {
      x: () => -dist(), ease: 'none',
      scrollTrigger: { trigger: '.res-index', start: 'top top', end: len, pin: '.res-index__pin', scrub: 1, invalidateOnRefresh: true }
    });
    $$('.res-grid .res-card__media img').forEach(img => {
      gsap.fromTo(img, { xPercent: -6 }, { xPercent: 6, ease: 'none', scrollTrigger: { trigger: img.closest('.res-card'), containerAnimation: tween, start: 'left right', end: 'right left', scrub: true } });
    });
    return () => gsap.set(track, { x: 0 });
  });

  /* ---------- Buyers journey: pinned while the line runs left to right ---------- */
  mm.add('(min-width: 961px)', () => {
    const jr = $('.journey--pin');
    const line = jr && $('.steps__line', jr);
    if (!line) return;
    const list = $('.steps', jr), steps = $$('.step', jr);
    jr.classList.add('is-pinned');
    let marks = [];
    const measure = () => {
      const box = list.getBoundingClientRect();
      marks = steps.map(s => { const n = $('.step__numeral', s).getBoundingClientRect(); return (n.left + n.width / 2 - box.left) / box.width; });
    };
    const set = p => {
      let cur = 0;
      marks.forEach((m, i) => { if (p >= m - .02) cur = i; });
      steps.forEach((s, i) => { s.classList.toggle('is-active', i === cur); s.classList.toggle('is-reached', i <= cur); });
    };
    measure(); set(0);
    gsap.fromTo(line, { scaleX: 0 }, {
      scaleX: 1, ease: 'none',
      onUpdate() { set(this.progress()); },
      scrollTrigger: {
        trigger: jr, pin: true, scrub: 1, invalidateOnRefresh: true, onRefresh: measure,
        start: () => jr.offsetHeight < innerHeight ? 'center center' : 'top top',
        end: () => '+=' + innerHeight * 2
      }
    });
    return () => { jr.classList.remove('is-pinned'); steps.forEach(s => s.classList.remove('is-active', 'is-reached')); };
  });

  mm.add('(max-width: 960px)', () => {
    $$('.hgallery__item').forEach(el => gsap.from(el, { y: 40, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 95%' } }));
  });

  addEventListener('load', () => ScrollTrigger.refresh());
})();
