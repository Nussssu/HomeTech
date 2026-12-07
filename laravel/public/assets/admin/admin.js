/* =====================================================================
   HOME TECH — Admin panel behaviour
   ===================================================================== */
(() => {
  'use strict';
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const CSRF = $('meta[name="csrf-token"]')?.content || '';
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const CHEVRON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>';

  /* ---------- Toasts ---------- */
  const toastBox = $('.toasts') || document.body.appendChild(Object.assign(document.createElement('div'), { className: 'toasts' }));
  const toast = (msg, type = 'ok') => {
    if (!msg) return;
    const t = document.createElement('div');
    t.className = 'toast' + (type === 'error' ? ' toast--error' : '');
    t.setAttribute('role', 'status');
    t.textContent = msg;
    toastBox.appendChild(t);
    setTimeout(() => { t.classList.add('is-leaving'); setTimeout(() => t.remove(), 320); }, type === 'error' ? 6500 : 3800);
  };
  window.admToast = toast;
  $$('[data-flash]').forEach(el => toast(el.dataset.flash, el.dataset.type));

  const api = async (url, { method = 'POST', body = null, json = null, extra = {} } = {}) => {
    const headers = { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', ...extra };
    if (json) { headers['Content-Type'] = 'application/json'; body = JSON.stringify(json); }
    const res = await fetch(url, { method, headers, body, credentials: 'same-origin' });
    let data = {};
    try { data = await res.json(); } catch (e) { /* empty */ }
    if (!res.ok) { const err = new Error(data.message || 'Something went wrong. Please try again.'); err.data = data; err.status = res.status; throw err; }
    return data;
  };

  /* ---------- Mobile sidebar ---------- */
  $('[data-side-open]')?.addEventListener('click', () => $('.adm-side').classList.add('is-open'));
  document.addEventListener('click', e => {
    const side = $('.adm-side');
    if (side?.classList.contains('is-open') && !side.contains(e.target) && !e.target.closest('[data-side-open]')) side.classList.remove('is-open');
  });

  /* ---------- Custom dropdowns (replace native <select>) ---------- */
  const enhanceSelect = sel => {
    if (sel.dataset.enhanced || sel.hasAttribute('data-native') || sel.multiple) return;
    sel.dataset.enhanced = '1';
    const wrap = document.createElement('div');
    wrap.className = 'sel ' + (sel.dataset.selClass || '');
    const btn = document.createElement('button');
    btn.type = 'button'; btn.className = 'sel__btn';
    btn.setAttribute('aria-haspopup', 'listbox');
    if (sel.getAttribute('aria-label')) btn.setAttribute('aria-label', sel.getAttribute('aria-label'));
    const list = document.createElement('ul');
    list.className = 'sel__list'; list.setAttribute('role', 'listbox'); list.tabIndex = -1;
    sel.parentNode.insertBefore(wrap, sel);
    wrap.append(sel, btn, list);
    sel.hidden = true; sel.tabIndex = -1;

    const build = () => {
      list.innerHTML = '';
      Array.from(sel.options).forEach((o, i) => {
        if (o.hidden) return;
        const li = document.createElement('li');
        li.className = 'sel__opt' + (o.selected ? ' is-selected' : '');
        li.setAttribute('role', 'option'); li.dataset.i = i;
        li.textContent = o.textContent;
        list.appendChild(li);
      });
      const cur = sel.options[sel.selectedIndex];
      const ph = !cur || cur.value === '' ;
      btn.innerHTML = `<span>${esc(cur ? cur.textContent : (sel.dataset.placeholder || 'Choose…'))}</span>${CHEVRON}`;
      btn.classList.toggle('is-placeholder', ph && !!sel.dataset.placeholder);
      if (sel.dataset.statusSync !== undefined) wrap.dataset.status = sel.value;
    };
    build();
    sel.addEventListener('cms:rebuild', build);
    sel.addEventListener('change', build);

    let focus = -1;
    const opts = () => $$('.sel__opt', list);
    const setFocus = i => { const o = opts(); if (!o.length) return; focus = (i + o.length) % o.length; o.forEach((x, k) => x.classList.toggle('is-focus', k === focus)); o[focus].scrollIntoView({ block: 'nearest' }); };
    const open = () => {
      $$('.sel.is-open').forEach(s => s !== wrap && s.classList.remove('is-open'));
      const r = btn.getBoundingClientRect();
      wrap.classList.toggle('is-up', window.innerHeight - r.bottom < 300 && r.top > 300);
      wrap.classList.add('is-open'); btn.setAttribute('aria-expanded', 'true');
      setFocus(Math.max(0, opts().findIndex(o => o.classList.contains('is-selected'))));
    };
    const close = () => { wrap.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); };
    const choose = li => {
      sel.selectedIndex = +li.dataset.i;
      sel.dispatchEvent(new Event('change', { bubbles: true }));
      close(); btn.focus();
    };
    btn.addEventListener('click', () => wrap.classList.contains('is-open') ? close() : open());
    list.addEventListener('click', e => { const li = e.target.closest('.sel__opt'); if (li) choose(li); });
    btn.addEventListener('keydown', e => {
      const isOpen = wrap.classList.contains('is-open');
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); if (!isOpen) open(); else setFocus(focus + (e.key === 'ArrowDown' ? 1 : -1)); }
      else if ((e.key === 'Enter' || e.key === ' ') && isOpen) { e.preventDefault(); const o = opts()[focus]; if (o) choose(o); }
      else if (e.key === 'Escape') close();
      else if (e.key.length === 1 && isOpen) { const k = e.key.toLowerCase(); const i = opts().findIndex(o => o.textContent.trim().toLowerCase().startsWith(k)); if (i >= 0) setFocus(i); }
    });
    document.addEventListener('click', e => { if (!wrap.contains(e.target)) close(); });
  };
  const enhanceAll = (root = document) => $$('select', root).forEach(enhanceSelect);
  enhanceAll();

  /* ---------- Repeaters ---------- */
  let uid = Date.now();
  const repTitle = item => {
    const rep = item.closest('[data-repeater]');
    const key = rep?.dataset.itemLabel;
    const t = $('[data-rep-title-text]', item);
    if (!t) return;
    let val = '';
    if (key) {
      const inp = $$(`[data-key="${key}"]`, $('.rep__body', item)).find(i => i.closest('[data-rep-item]') === item);
      if (inp) val = inp.tagName === 'SELECT' ? (inp.options[inp.selectedIndex]?.text || '') : inp.value;
    }
    val = String(val).replace(/<[^>]+>/g, '').replace(/^.*\//, m => (val.includes('.') ? '' : m)).trim();
    t.textContent = val || rep?.dataset.singular || 'Item';
  };
  const renumber = rep => $$(':scope > .rep__list > [data-rep-item]', rep).forEach((it, i) => { const n = $('[data-rep-n]', it); if (n) n.textContent = i + 1; });

  const initRepeater = rep => {
    if (rep.dataset.ready) return;
    rep.dataset.ready = '1';
    const list = $(':scope > .rep__list', rep);
    if (window.Sortable && list) {
      Sortable.create(list, { handle: '.rep__handle', animation: 180, ghostClass: 'is-ghost', chosenClass: 'is-chosen', onEnd: () => { renumber(rep); markDirty(rep); } });
    }
    $$(':scope > .rep__list > [data-rep-item]', rep).forEach(repTitle);
  };

  document.addEventListener('click', e => {
    const add = e.target.closest('[data-rep-add]');
    if (add) {
      const rep = add.closest('[data-repeater]');
      const max = +rep.dataset.max || 0;
      const list = $(':scope > .rep__list', rep);
      if (max && list.children.length >= max) { toast(`You can add up to ${max}.`, 'error'); return; }
      const tpl = $(':scope > template[data-rep-template]', rep);
      const token = rep.dataset.token;
      const html = tpl.innerHTML.split(token).join(String(++uid));
      const box = document.createElement('div');
      box.innerHTML = html.trim();
      const item = box.firstElementChild;
      list.appendChild(item);
      item.classList.add('is-open');
      enhanceAll(item);
      $$('[data-repeater]', item).forEach(initRepeater);
      renumber(rep); repTitle(item); markDirty(rep);
      $('input, textarea', $('.rep__body', item))?.focus();
      return;
    }
    const tog = e.target.closest('[data-rep-toggle]');
    if (tog) { tog.closest('[data-rep-item]').classList.toggle('is-open'); return; }
    const rm = e.target.closest('[data-rep-remove]');
    if (rm) {
      const item = rm.closest('[data-rep-item]');
      const rep = item.closest('[data-repeater]');
      confirmBox({ title: 'Remove this item?', text: 'It disappears from the page when you save.', ok: 'Remove' }).then(yes => {
        if (!yes) return;
        item.remove(); renumber(rep); markDirty(rep);
      });
      return;
    }
    const dup = e.target.closest('[data-rep-dup]');
    if (dup) {
      const item = dup.closest('[data-rep-item]');
      const rep = item.closest('[data-repeater]');
      const max = +rep.dataset.max || 0;
      if (max && $(':scope > .rep__list', rep).children.length >= max) { toast(`You can add up to ${max}.`, 'error'); return; }
      // Re-render from current values: clone, then give every name a fresh index at this depth.
      const idx = item.dataset.index;
      const clone = item.cloneNode(true);
      const fresh = String(++uid);
      const prefix = rep.dataset.name + '[' + idx + ']';
      const nextPrefix = rep.dataset.name + '[' + fresh + ']';
      $$('[name]', clone).forEach(el => { if (el.name.startsWith(prefix)) el.name = nextPrefix + el.name.slice(prefix.length); });
      $$('[data-name]', clone).forEach(el => { if (el.dataset.name.startsWith(prefix)) el.dataset.name = nextPrefix + el.dataset.name.slice(prefix.length); });
      // Nested "add item" templates are inert, so rewrite their HTML too.
      $$('template', clone).forEach(t => { t.innerHTML = t.innerHTML.split(prefix).join(nextPrefix); });
      $$('[data-repeater]', clone).forEach(r => { delete r.dataset.ready; });
      // Copy live values (cloneNode keeps attributes, not typed values for textareas/selects).
      const src = $$('input, textarea, select', item), dst = $$('input, textarea, select', clone);
      src.forEach((s, i) => { if (!dst[i]) return; if (s.type === 'checkbox') dst[i].checked = s.checked; else dst[i].value = s.value; });
      $$('.sel', clone).forEach(w => { const s = $('select', w); w.parentNode.insertBefore(s, w); w.remove(); s.hidden = false; delete s.dataset.enhanced; });
      clone.dataset.index = fresh;
      item.after(clone);
      enhanceAll(clone);
      $$('[data-repeater]', clone).forEach(initRepeater);
      renumber(rep); repTitle(clone); markDirty(rep);
    }
  });
  document.addEventListener('input', e => { const it = e.target.closest('[data-rep-item]'); if (it) repTitle(it); });
  document.addEventListener('change', e => { const it = e.target.closest('[data-rep-item]'); if (it) repTitle(it); });
  $$('[data-repeater]').forEach(initRepeater);

  /* ---------- Unsaved-changes guard ---------- */
  let dirty = false;
  // Remember which form changed and show it in the save bar at the bottom.
  function markDirty(el) {
    const f = el && el.closest ? el.closest('form') : null;
    if (f) f.dataset.dirty = '1';
    if (!$('form[data-guard]')) return;
    dirty = true;
    $$('[data-save-state]').forEach(st => { st.classList.add('is-dirty'); $('span', st).textContent = 'You have unsaved changes.'; });
    $$('[data-undo-btn]').forEach(b => { b.style.display = ''; });
  }
  $$('form[data-guard]').forEach(f => {
    f.addEventListener('input', e => markDirty(e.target));
    f.addEventListener('change', e => markDirty(e.target));
    f.addEventListener('submit', () => { dirty = false; });
  });
  window.addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  // A message to show after the page reloads (used by "Save all changes").
  try { const m = sessionStorage.getItem('adm-toast'); if (m) { sessionStorage.removeItem('adm-toast'); setTimeout(() => toast(m), 50); } } catch (e) { /* storage blocked */ }

  /* ---------- One button saves every changed form on the page ---------- */
  document.addEventListener('click', async e => {
    const btn = e.target.closest('[data-save-all]');
    if (!btn) return;
    const forms = $$('form[data-guard][data-dirty="1"]');
    if (!forms.length) { toast('No unsaved changes.'); return; }
    btn.classList.add('is-busy');
    // One undo step for the whole save: Ctrl+Z takes back every form saved here together.
    const batch = 'all-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10);
    for (const f of forms) {
      try {
        await api(f.action.split('#')[0], { body: new FormData(f), extra: { 'X-Undo-Batch': batch } });
        delete f.dataset.dirty;
      } catch (err) {
        btn.classList.remove('is-busy');
        // Show the part with the problem: its tab, and its section if it is one.
        const panel = f.querySelector('[data-panel]') || f.closest('[data-panel]');
        const tab = panel && $(`[data-tab="${panel.dataset.panel}"]`);
        if (tab) tab.click();
        const sec = f.closest('[data-wsec]');
        if (sec) { sec.classList.add('is-open'); sec.scrollIntoView({ block: 'start', behavior: 'smooth' }); }
        const first = err.data && err.data.errors ? Object.values(err.data.errors).flat()[0] : null;
        toast(first || err.message, 'error');
        return;
      }
    }
    dirty = false;
    try { sessionStorage.setItem('adm-toast', 'All changes saved. The live page is updated.'); } catch (e2) { /* storage blocked */ }
    location.reload();
  });

  /* ---------- Ctrl+Z / Cmd+Z: undo the latest saved change ----------
     Inside a text box the browser's own undo keeps working (typing). Outside one,
     Ctrl+Z takes back the last change that was saved (text, images, rows, deletes…). */
  const undoMeta = $('meta[name="adm-undo"]');
  let undoBusy = false;
  document.addEventListener('keydown', async e => {
    if (!undoMeta || undoBusy || !(e.ctrlKey || e.metaKey) || e.shiftKey || e.altKey || e.key.toLowerCase() !== 'z') return;
    const t = e.target;
    if (t && (t.isContentEditable || t.closest('input, textarea, select, [contenteditable]'))) return;
    if ($('.modal:not([hidden])')) return; // a pop-up is open: leave it alone
    e.preventDefault();
    undoSaved();
  });

  async function undoSaved() {
    const label = undoMeta && undoMeta.content;
    if (!label) { toast('Nothing to undo.'); return; }
    const yes = await confirmBox({
      title: 'Undo the last saved change?',
      text: label + (dirty ? ' — unsaved changes on this screen will be lost.' : ''),
      ok: 'Undo', danger: false,
    });
    if (!yes) return;
    undoBusy = true;
    try {
      const r = await api(undoMeta.dataset.url);
      dirty = false;
      try { sessionStorage.setItem('adm-toast', r.message); } catch (e2) { /* storage blocked */ }
      location.reload();
    } catch (err) {
      undoBusy = false;
      toast(err.message, 'error');
    }
  }

  // "Undo" beside "Save all changes": shown after any change. With unsaved edits it
  // puts the screen back to the last save; with none it takes back the last saved change.
  if (undoMeta && undoMeta.content) $$('[data-undo-btn]').forEach(b => { b.style.display = ''; });
  document.addEventListener('click', async e => {
    if (!e.target.closest('[data-undo-btn]') || undoBusy) return;
    if (!dirty) { undoSaved(); return; }
    const yes = await confirmBox({ title: 'Undo your unsaved changes?', text: 'Everything changed on this screen since the last save goes back.', ok: 'Undo', danger: false });
    if (!yes) return;
    dirty = false;
    $$('form[data-guard]').forEach(f => f.reset()); // so the browser does not refill the edits on reload
    try { sessionStorage.setItem('adm-toast', 'Unsaved changes undone.'); } catch (e2) { /* storage blocked */ }
    location.reload();
  });

  /* ---------- Confirm dialog ---------- */
  function confirmBox({ title = 'Are you sure?', text = '', ok = 'Delete', danger = true } = {}) {
    return new Promise(resolve => {
      const m = document.createElement('div');
      m.className = 'modal';
      m.innerHTML = `<div class="modal__veil" data-x></div><div class="modal__box modal__box--sm" role="dialog" aria-modal="true">
        <div class="modal__head"><h2>${esc(title)}</h2></div>
        ${text ? `<div class="modal__body"><p class="muted">${esc(text)}</p></div>` : ''}
        <div class="modal__foot"><button type="button" class="btn btn--outline btn--sm" data-x>Cancel</button><button type="button" class="btn ${danger ? 'btn--danger' : 'btn--primary'} btn--sm" data-ok>${esc(ok)}</button></div></div>`;
      document.body.appendChild(m);
      const done = v => { m.remove(); document.removeEventListener('keydown', key); resolve(v); };
      const key = e => { if (e.key === 'Escape') done(false); if (e.key === 'Enter') done(true); };
      document.addEventListener('keydown', key);
      m.addEventListener('click', e => { if (e.target.closest('[data-ok]')) done(true); else if (e.target.closest('[data-x]')) done(false); });
      $('[data-ok]', m).focus();
    });
  }
  window.admConfirm = confirmBox;

  // <form data-confirm="Delete this page?" data-confirm-text="…">
  document.addEventListener('submit', e => {
    const f = e.target;
    if (!f.matches('form[data-confirm]') || f.dataset.confirmed) return;
    e.preventDefault();
    confirmBox({ title: f.dataset.confirm, text: f.dataset.confirmText || '', ok: f.dataset.confirmOk || 'Delete', danger: f.dataset.confirmOk ? false : true }).then(yes => {
      if (yes) { f.dataset.confirmed = '1'; dirty = false; f.requestSubmit ? f.requestSubmit() : f.submit(); }
    });
  }, true);

  /* ---------- Ajax switches (publish / visibility) ---------- */
  document.addEventListener('change', async e => {
    const inp = e.target.closest('input[data-toggle-url]');
    if (!inp) return;
    const want = inp.checked;
    try {
      const r = await api(inp.dataset.toggleUrl);
      inp.checked = !!r.on;
      toast(r.message);
      const row = inp.hasAttribute('data-no-row') ? null : inp.closest('[data-toggle-row]');
      if (row) {
        row.classList.toggle('is-hidden', !r.on);
        const b = $('[data-status-badge]', row);
        if (b) { b.textContent = r.on ? (b.dataset.on || 'Published') : (b.dataset.off || 'Hidden'); b.className = 'badge ' + (r.on ? 'badge--live' : 'badge--muted'); }
      }
    } catch (err) { inp.checked = !want; toast(err.message, 'error'); }
  });

  /* ---------- Sortable lists saved by ajax (widgets, residences) ---------- */
  $$('[data-sort-url]').forEach(list => {
    if (!window.Sortable) return;
    Sortable.create(list, {
      // A list inside another (neighbourhoods inside a page section) has its own handle.
      handle: list.dataset.sortHandle || '.rep__handle', animation: 180, ghostClass: 'is-ghost', chosenClass: 'is-chosen',
      onEnd: async () => {
        // Only this list's own rows, never rows of a list nested inside one of them.
        const rows = $$(':scope > [data-id]', list);
        const ids = rows.map(el => +el.dataset.id);
        rows.forEach((el, i) => { const n = $('[data-n]', el); if (n) n.textContent = String(i + 1).padStart(2, '0'); });
        try { toast((await api(list.dataset.sortUrl, { json: { ids } })).message); } catch (err) { toast(err.message, 'error'); }
      }
    });
  });

  /* ---------- Lead status (inline select) ---------- */
  document.addEventListener('change', async e => {
    const s = e.target.closest('select[data-lead-status]');
    if (!s) return;
    try {
      const fd = new FormData(); fd.append('_method', 'PATCH'); fd.append('status', s.value);
      const r = await api(s.dataset.leadStatus, { body: fd });
      toast('Status: ' + r.label);
      s.closest('tr')?.classList.toggle('is-unread', r.status === 'new');
    } catch (err) { toast(err.message, 'error'); }
  });

  /* ---------- Bulk selection (leads) ---------- */
  const bulk = $('[data-bulk]');
  if (bulk) {
    const boxes = () => $$('input[data-bulk-item]');
    const all = $('input[data-bulk-all]');
    const sync = () => {
      const ids = boxes().filter(b => b.checked).map(b => b.value);
      bulk.hidden = ids.length === 0;
      $('[data-bulk-count]', bulk).textContent = ids.length;
      $('[data-bulk-ids]', bulk).innerHTML = ids.map(id => `<input type="hidden" name="ids[]" value="${esc(id)}">`).join('');
      if (all) all.checked = ids.length && ids.length === boxes().length;
    };
    all?.addEventListener('change', () => { boxes().forEach(b => { b.checked = all.checked; }); sync(); });
    document.addEventListener('change', e => { if (e.target.matches('input[data-bulk-item]')) sync(); });
    $('form', bulk)?.addEventListener('submit', e => {
      const act = $('select[name=action]', bulk).value;
      if (!act) { e.preventDefault(); toast('Choose an action first.', 'error'); return; }
      if (act === 'delete' && !bulk.dataset.ok) {
        e.preventDefault();
        confirmBox({ title: 'Delete the selected leads?', text: 'This cannot be undone.' }).then(y => { if (y) { bulk.dataset.ok = '1'; $('form', bulk).submit(); } });
      }
    });
  }

  /* ---------- In-page tabs ([data-tabs] + [data-panel]) ---------- */
  $$('[data-tabs]').forEach(bar => {
    const tabs = $$('[data-tab]', bar);
    const names = tabs.map(t => t.dataset.tab);
    const show = name => {
      if (!names.includes(name)) name = names[0];
      tabs.forEach(t => t.classList.toggle('is-active', t.dataset.tab === name));
      $$('[data-panel]').forEach(p => { if (names.includes(p.dataset.panel)) p.hidden = p.dataset.panel !== name; });
      // Saving returns to the same tab: the browser keeps the #fragment across the redirect.
      $$('form[data-guard]').forEach(f => { if (f.querySelector('[data-panel]')) f.action = f.action.split('#')[0] + '#' + name; });
    };
    tabs.forEach(t => t.addEventListener('click', e => { e.preventDefault(); history.replaceState(null, '', '#' + t.dataset.tab); show(t.dataset.tab); }));
    show(location.hash.slice(1));
    window.addEventListener('hashchange', () => show(location.hash.slice(1)));
  });

  /* ---------- Page sections: open and edit in place ---------- */
  const wsecs = $$('[data-wsec]');
  if (wsecs.length) {
    const setOpen = (sec, open) => { sec.classList.toggle('is-open', open); };
    document.addEventListener('click', e => {
      const t = e.target.closest('[data-wsec-toggle]');
      if (!t) return;
      // On the card, let the switch, links, forms and handle keep their own job.
      if (t.classList.contains('wcard') && e.target.closest('a, button, input, label, form, .rep__handle')) return;
      const sec = t.closest('[data-wsec]');
      const open = !sec.classList.contains('is-open');
      setOpen(sec, open);
      if (open) history.replaceState(null, '', '#' + sec.id);
    });
    // Open the section named in the address (#s12, after a save), otherwise the first one.
    const target = location.hash.startsWith('#s') && document.getElementById(location.hash.slice(1));
    setOpen(target && target.matches('[data-wsec]') ? target : wsecs[0], true);
    if (target) setTimeout(() => target.scrollIntoView({ block: 'start', behavior: 'smooth' }), 80);
  }

  /* ---------- Whole row / card opens its editor ([data-href]) ---------- */
  document.addEventListener('click', e => {
    const row = e.target.closest('[data-href]');
    if (!row || e.defaultPrevented) return;
    // Let buttons, switches, links, forms and the drag handle do their own job.
    if (e.target.closest('a, button, input, select, textarea, label, form, .sel, .rep__handle')) return;
    if (window.getSelection && String(window.getSelection()).length) return; // user is selecting text
    if (e.ctrlKey || e.metaKey) window.open(row.dataset.href, '_blank'); else location.href = row.dataset.href;
  });

  /* ---------- Copy to clipboard ---------- */
  document.addEventListener('click', e => {
    const c = e.target.closest('[data-copy]');
    if (!c) return;
    navigator.clipboard?.writeText(c.dataset.copy).then(() => toast('Link copied.'), () => toast('Could not copy.', 'error'));
  });

  /* ---------- Modals opened by [data-open-modal="#id"] ---------- */
  const openModal = m => { m.hidden = false; document.body.style.overflow = 'hidden'; setTimeout(() => $('input[type=search], input:not([type=hidden])', m)?.focus(), 60); };
  const closeModal = m => { m.hidden = true; document.body.style.overflow = ''; };
  document.addEventListener('click', e => {
    const o = e.target.closest('[data-open-modal]');
    if (o) { const m = $(o.dataset.openModal); if (m) { if (o.dataset.after !== undefined) { const a = $('input[name=after]', m); if (a) a.value = o.dataset.after; } openModal(m); } return; }
    const x = e.target.closest('[data-close-modal]');
    if (x) closeModal(x.closest('.modal'));
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') $$('.modal:not([hidden])').forEach(closeModal); });

  /* ---------- Uploader (media page + picker) ---------- */
  const uploadFiles = (files, { url, category, list, onDone }) => {
    Array.from(files).forEach(file => {
      const row = document.createElement('div');
      row.className = 'upl';
      row.innerHTML = `<span>${esc(file.name)}</span><span class="upl__state">0%</span><div class="upl__bar"><i></i></div>`;
      list?.prepend(row);
      const fd = new FormData();
      fd.append('files[]', file);
      if (category) fd.append('category', category);
      const xhr = new XMLHttpRequest();
      xhr.open('POST', url);
      xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
      xhr.setRequestHeader('Accept', 'application/json');
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
      xhr.upload.onprogress = ev => { if (ev.lengthComputable) { const p = Math.round(ev.loaded / ev.total * 100); $('i', row).style.width = p + '%'; $('.upl__state', row).textContent = p + '%'; } };
      xhr.onload = () => {
        let data = {};
        try { data = JSON.parse(xhr.responseText); } catch (e) { /* empty */ }
        if (xhr.status >= 200 && xhr.status < 300) {
          row.classList.add('is-done'); $('.upl__state', row).textContent = 'Uploaded'; $('i', row).style.width = '100%';
          onDone?.(data.items || []);
        } else {
          row.classList.add('is-error');
          const msg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || (xhr.status === 413 ? 'File too large for the server.' : 'Upload failed.'));
          $('.upl__state', row).textContent = msg;
          toast(file.name + ': ' + msg, 'error');
        }
      };
      xhr.onerror = () => { row.classList.add('is-error'); $('.upl__state', row).textContent = 'Network error'; };
      xhr.send(fd);
    });
  };

  $$('[data-dropzone]').forEach(zone => {
    const input = $('input[type=file]', zone);
    const opts = () => ({
      url: zone.dataset.dropzone,
      category: $('[data-upload-category]')?.value || zone.dataset.category || 'other',
      list: $(zone.dataset.list || '.uploads'),
      onDone: items => { zone.dispatchEvent(new CustomEvent('uploaded', { detail: items, bubbles: true })); if (zone.dataset.reload !== undefined) { clearTimeout(zone._t); zone._t = setTimeout(() => location.reload(), 900); } },
    });
    $('[data-browse]', zone)?.addEventListener('click', () => input.click());
    zone.addEventListener('click', e => { if (e.target === zone) input.click(); });
    input.addEventListener('change', () => { uploadFiles(input.files, opts()); input.value = ''; });
    ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.add('is-over'); }));
    ['dragleave', 'drop'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); if (ev === 'dragleave' && zone.contains(e.relatedTarget)) return; zone.classList.remove('is-over'); }));
    zone.addEventListener('drop', e => { if (e.dataTransfer?.files?.length) uploadFiles(e.dataTransfer.files, opts()); });
  });

  // Category chips on the media page
  $$('[data-cat-chips]').forEach(box => {
    const hidden = $('[data-upload-category]');
    box.addEventListener('click', e => {
      const c = e.target.closest('[data-cat]');
      if (!c) return;
      $$('[data-cat]', box).forEach(x => x.classList.toggle('is-active', x === c));
      hidden.value = c.dataset.cat;
      const lbl = $('[data-cat-label]'); if (lbl) lbl.textContent = c.textContent.trim();
    });
  });

  /* ---------- Media edit (alt + category) ---------- */
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-media-edit]');
    if (!b) return;
    const d = JSON.parse(b.dataset.mediaEdit);
    const m = $('#media-edit');
    $('form', m).action = d.update;
    $('[name=alt]', m).value = d.alt || '';
    const cat = $('[name=category]', m); cat.value = d.category; cat.dispatchEvent(new Event('cms:rebuild'));
    $('[data-preview]', m).innerHTML = d.image ? `<img src="${esc(d.url)}" alt="" style="max-height:220px;border-radius:10px;margin:0 auto">` : '';
    $('[data-url]', m).value = d.url;
    openModal(m);
  });
  document.addEventListener('click', async e => {
    const b = e.target.closest('[data-media-delete]');
    if (!b) return;
    const yes = await confirmBox({ title: 'Delete this file?', text: 'It is removed from the library and from the server.' });
    if (!yes) return;
    try {
      const fd = new FormData(); fd.append('_method', 'DELETE');
      await api(b.dataset.mediaDelete, { body: fd });
      b.closest('.mcard')?.remove(); toast('File deleted.');
    } catch (err) {
      if (err.data?.in_use) {
        const force = await confirmBox({ title: 'This file is in use', text: 'It appears on the website. Delete it anyway? Those places will show an empty image until you choose a new one.', ok: 'Delete anyway' });
        if (!force) return;
        const fd = new FormData(); fd.append('_method', 'DELETE'); fd.append('force', '1');
        try { await api(b.dataset.mediaDelete, { body: fd }); b.closest('.mcard')?.remove(); toast('File deleted.'); } catch (e2) { toast(e2.message, 'error'); }
      } else toast(err.message, 'error');
    }
  });

  /* ---------- Image picker (media library in a modal) ---------- */
  const picker = $('#media-picker');
  let pickTarget = null, pickState = { page: 1, q: '', category: '', loading: false, next: null, chosen: null };
  const pickGrid = picker && $('[data-pick-grid]', picker);

  const renderPickItems = (items, append) => {
    if (!append) pickGrid.innerHTML = '';
    if (!items.length && !append) { pickGrid.innerHTML = '<p class="muted" style="grid-column:1/-1;text-align:center;padding:40px 0">No images found.</p>'; return; }
    items.forEach(it => {
      const card = document.createElement('div');
      card.className = 'mcard mcard--pick';
      card.dataset.path = it.path; card.dataset.url = it.url;
      card.innerHTML = `<div class="mcard__thumb">${it.mime && it.mime.startsWith('image/') ? `<img src="${esc(it.url)}" alt="" loading="lazy">` : '<span>' + esc(it.kind) + '</span>'}</div>
        <div class="mcard__body"><div class="mcard__name">${esc(it.name)}</div><div class="mcard__meta">${esc(it.dims || it.kind)} · ${esc(it.size)}</div></div>`;
      pickGrid.appendChild(card);
    });
  };
  const loadPick = async (append = false) => {
    if (pickState.loading) return;
    pickState.loading = true;
    const p = new URLSearchParams({ page: pickState.page, q: pickState.q, category: pickState.category, kind: 'image' });
    try {
      const r = await api(picker.dataset.url + '?' + p, { method: 'GET' });
      renderPickItems(r.items, append);
      pickState.next = r.next;
      $('[data-pick-more]', picker).hidden = !r.next;
    } catch (err) { toast(err.message, 'error'); }
    pickState.loading = false;
  };
  const setImage = (field, path, url) => {
    const inp = $('[data-image-input]', field);
    inp.value = path;
    inp.dispatchEvent(new Event('change', { bubbles: true }));
    $('[data-image-thumb]', field).innerHTML = url ? `<img src="${esc(url)}" alt="">` : field.dataset.emptyIcon;
    $('[data-image-path]', field).textContent = path || 'No image selected';
    $('[data-image-clear]', field).hidden = !path;
    markDirty(field);
  };
  if (picker) {
    document.addEventListener('click', e => {
      const b = e.target.closest('[data-image-pick]');
      if (b) {
        pickTarget = b.closest('[data-image-field]');
        pickState = { ...pickState, page: 1, chosen: null };
        $('[data-pick-use]', picker).disabled = true;
        openModal(picker); loadPick();
        return;
      }
      const c = e.target.closest('[data-image-clear]');
      if (c) { setImage(c.closest('[data-image-field]'), '', ''); return; }
      const card = e.target.closest('.mcard--pick');
      if (card && picker.contains(card)) {
        $$('.mcard--pick', picker).forEach(x => x.classList.toggle('is-picked', x === card));
        pickState.chosen = card;
        $('[data-pick-use]', picker).disabled = false;
        if (e.detail === 2) $('[data-pick-use]', picker).click();
      }
    });
    $('[data-pick-use]', picker).addEventListener('click', () => {
      if (!pickState.chosen || !pickTarget) return;
      setImage(pickTarget, pickState.chosen.dataset.path, pickState.chosen.dataset.url);
      closeModal(picker);
    });
    $('[data-pick-more]', picker).addEventListener('click', () => { pickState.page++; loadPick(true); });
    let t;
    $('[data-pick-search]', picker).addEventListener('input', e => { clearTimeout(t); t = setTimeout(() => { pickState.q = e.target.value; pickState.page = 1; loadPick(); }, 250); });
    $('[data-pick-cat]', picker).addEventListener('change', e => { pickState.category = e.target.value; pickState.page = 1; loadPick(); });
    picker.addEventListener('uploaded', e => {
      pickState.page = 1; pickState.q = ''; $('[data-pick-search]', picker).value = '';
      loadPick().then(() => {
        const first = e.detail?.[0];
        const card = first && $$('.mcard--pick', picker).find(c => c.dataset.path === first.path);
        if (card) card.click();
      });
    });
  }

  /* ---------- Link helper: pick an existing page for url fields ---------- */
  document.addEventListener('change', e => {
    const s = e.target.closest('select[data-link-pages]');
    if (!s || !s.value) return;
    const inp = $('input', s.closest('.fld'));
    if (inp) { inp.value = s.value; inp.dispatchEvent(new Event('input', { bubbles: true })); }
    s.selectedIndex = 0; s.dispatchEvent(new Event('cms:rebuild'));
  });

  /* ---------- Slug preview ---------- */
  $$('[data-slug-from]').forEach(slug => {
    const src = $(slug.dataset.slugFrom);
    let touched = !!slug.value;
    slug.addEventListener('input', () => { touched = true; });
    src?.addEventListener('input', () => { if (!touched) slug.value = src.value.toLowerCase().normalize('NFKD').replace(/[^\w\s-]/g, '').trim().replace(/[\s_]+/g, '-'); });
  });
})();
