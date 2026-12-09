/* NEPL Admin interactions */
(function () {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  // ---------- Icons ----------
  const kebab = n => n.replace(/([a-z0-9])([A-Z])/g, '$1-$2').replace(/([a-zA-Z])(\d)/g, '$1-$2').toLowerCase();
  window.iconHTML = function (name) {
    const c = (window.NEPL_ICONS || {})[name];
    if (c) {
      const paint = c.fill ? 'fill="currentColor" stroke="none"' : 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
      return `<svg class="lucide" viewBox="0 0 24 24" ${paint}>${c.svg}</svg>`;
    }
    return name ? `<i data-lucide="${kebab(name)}"></i>` : '<i data-lucide="circle-dashed"></i>';
  };
  function paintIcons(root = document) {
    $$('[data-icon]', root).forEach(el => { el.innerHTML = iconHTML(el.dataset.icon); });
    $$('.ic[data-name]', root).forEach(el => { if (!el.innerHTML.trim()) el.innerHTML = iconHTML(el.dataset.name); });
    if (window.lucide) lucide.createIcons();
  }

  // ---------- Sidebar collapse ----------
  if (localStorage.getItem('nepl_sb') === '1') document.body.classList.add('sb-collapsed');
  window.toggleCollapse = () => {
    document.body.classList.toggle('sb-collapsed');
    localStorage.setItem('nepl_sb', document.body.classList.contains('sb-collapsed') ? '1' : '0');
  };
  const act = $('.sb-link.active'); if (act) act.scrollIntoView({ block: 'center' });

  // ---------- Centered result popup ----------
  let popTimer;
  window.showPopup = function (msg, type = 'success') {
    const bd = $('#popup'); if (!bd) return;
    const box = $('.popup', bd);
    $$('.popup-icon', bd).forEach(i => i.classList.remove('show'));
    $('.popup-icon.' + (type === 'error' ? 'error' : 'success'), bd).classList.add('show');
    $('#popup-title').textContent = type === 'error' ? 'Something went wrong' : 'Changed Successfully!';
    $('#popup-msg').textContent = msg;
    box.classList.remove('timing'); void box.offsetWidth;
    bd.classList.add('show'); bd.setAttribute('aria-hidden', 'false');
    clearTimeout(popTimer);
    if (type !== 'error') {
      box.classList.add('timing');
      confetti(box);
      popTimer = setTimeout(closePopup, 2600);
    }
    $('.btn', box).focus();
  };
  window.closePopup = () => { const bd = $('#popup'); bd.classList.remove('show'); bd.setAttribute('aria-hidden', 'true'); clearTimeout(popTimer); };
  $('#popup')?.addEventListener('click', e => { if (e.target.id === 'popup') closePopup(); });
  function confetti(box) {
    const colors = ['#0EA5E9', '#38BDF8', '#16A34A', '#F59E0B', '#071830'];
    for (let i = 0; i < 26; i++) {
      const s = document.createElement('span');
      s.className = 'confetti';
      const ang = Math.random() * Math.PI * 2, dist = 90 + Math.random() * 110;
      s.style.cssText = `background:${colors[i % 5]};--x:${Math.cos(ang) * dist}px;--y:${Math.sin(ang) * dist - 40}px;--r:${Math.random() * 540}deg;animation-delay:${Math.random() * .15}s`;
      box.appendChild(s); setTimeout(() => s.remove(), 1300);
    }
  }
  if (window.__flash) setTimeout(() => showPopup(window.__flash.msg, window.__flash.type), 250);

  // ---------- Confirm dialog ----------
  let confirmAction = null;
  function askConfirm(msg, fn) {
    $('#confirm-msg').textContent = msg;
    confirmAction = fn;
    $('#confirm').classList.add('show');
  }
  window.closeConfirm = () => $('#confirm').classList.remove('show');
  $('#confirm-yes')?.addEventListener('click', () => { closeConfirm(); confirmAction && confirmAction(); });
  $$('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
    if (f.dataset.ok) return;
    e.preventDefault();
    askConfirm(f.dataset.confirm, () => { f.dataset.ok = 1; f.submit(); });
  }));
  $$('[data-confirm-btn]').forEach(b => b.addEventListener('click', e => {
    if (b.dataset.ok) return;
    e.preventDefault();
    askConfirm(b.dataset.confirmBtn, () => {
      const f = b.form, h = document.createElement('input');
      h.type = 'hidden'; h.name = b.name; h.value = b.value; f.appendChild(h); f.submit();
    });
  }));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') { closePopup(); closeConfirm(); window.closeItem && closeItem(); } });

  // ---------- Image upload preview + drag & drop ----------
  $$('input[type=file][data-preview]').forEach(inp => {
    const zone = inp.closest('.dropzone');
    const target = inp.dataset.preview ? $(inp.dataset.preview) : inp.closest('.img-field').querySelector('.img-preview');
    inp.addEventListener('change', () => {
      const f = inp.files[0]; if (!f) return;
      const url = URL.createObjectURL(f);
      target.innerHTML = `<img src="${url}" alt="">`;
      zone.classList.add('has-file');
      zone.querySelector('span').textContent = '✓ ' + f.name;
    });
    ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.remove('drag'); }));
    zone.addEventListener('drop', e => { if (e.dataTransfer.files.length) { inp.files = e.dataTransfer.files; inp.dispatchEvent(new Event('change')); } });
  });

  // ---------- SEO character counter ----------
  $$('[data-count]').forEach(el => {
    const c = document.createElement('small'); c.className = 'char-count'; el.after(c);
    const lim = el.name === 'seo_title' ? [50, 60] : el.name === 'seo_description' ? [140, 160] : null;
    const upd = () => { const n = el.value.length; c.textContent = n + ' characters'; c.classList.toggle('bad', !!lim && (n < lim[0] || n > lim[1])); };
    el.addEventListener('input', upd); upd();
  });

  // ---------- Item modal ----------
  const modal = $('#itemModal');
  if (modal) {
    window.openItem = function (cfg) {
      const it = cfg.item || {};
      $('#im_title').textContent = (it.id ? 'Edit – ' : 'Add to ') + cfg.label;
      $('#im_section').value = cfg.section;
      $('#im_id').value = it.id || '';
      ['subtitle', 'description', 'link', 'image', 'image_alt'].forEach(k => { const el = $('#im_' + k); if (el) el.value = it[k] || ''; });
      $('#im_title_in').value = it.title || '';
      $('#im_active').checked = it.id ? it.is_active == 1 : true;
      $$('[data-f]', modal).forEach(row => {
        const f = row.dataset.f, on = f in cfg.fields;
        row.style.display = on ? '' : 'none';
        const lbl = $('#lbl_' + f); if (on && lbl) lbl.textContent = cfg.fields[f];
      });
      const prev = $('#im_preview');
      prev.innerHTML = it.preview ? `<img src="${it.preview}" alt="">` : '<i data-lucide="image"></i>';
      const fileIn = $('input[type=file]', modal); fileIn.value = '';
      const z = fileIn.closest('.dropzone'); z.classList.remove('has-file'); z.querySelector('span').innerHTML = '<b>Click to upload</b> or drag here';
      pickIcon(it.icon || '');
      modal.classList.add('show');
      paintIcons(modal);
      setTimeout(() => { const first = $$('[data-f]', modal).find(r => r.style.display !== 'none'); first && $('input,textarea', first)?.focus(); }, 200);
    };
    window.closeItem = () => modal.classList.remove('show');
    modal.addEventListener('click', e => { if (e.target === modal) closeItem(); });
    window.pickIcon = name => {
      $('#im_icon').value = name;
      $$('.ic', modal).forEach(b => b.classList.toggle('active', b.dataset.name === name));
      const a = $('.ic.active', modal); a && a.scrollIntoView({ block: 'nearest' });
    };
    window.filterIcons = q => { q = q.toLowerCase(); $$('.ic', modal).forEach(b => { b.style.display = b.dataset.name.toLowerCase().includes(q) ? '' : 'none'; }); };
    modal.querySelector('form').addEventListener('submit', e => { e.submitter && (e.submitter.disabled = true); });
  }

  // ---------- Drag & drop reorder ----------
  $$('[data-sortable]').forEach(list => {
    let drag = null;
    list.addEventListener('dragstart', e => { drag = e.target.closest('.item-row'); drag.classList.add('dragging'); e.dataTransfer.effectAllowed = 'move'; });
    list.addEventListener('dragend', () => { drag && drag.classList.remove('dragging'); $$('.drop-target', list).forEach(x => x.classList.remove('drop-target')); save(); drag = null; });
    list.addEventListener('dragover', e => {
      e.preventDefault();
      const over = e.target.closest('.item-row'); if (!over || over === drag) return;
      const r = over.getBoundingClientRect(), after = e.clientY > r.top + r.height / 2;
      over.parentNode.insertBefore(drag, after ? over.nextSibling : over);
    });
    let last = '';
    function save() {
      const ids = $$('.item-row', list).map(li => li.dataset.id);
      if (ids.join() === last) return; last = ids.join();
      const fd = new FormData();
      fd.append('action', 'reorder'); fd.append('csrf', $('input[name=csrf]').value);
      ids.forEach(id => fd.append('ids[]', id));
      fetch('items.php', { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(r => r.json()).then(j => showPopup(j.ok ? 'New order saved successfully.' : 'Could not save order', j.ok ? 'success' : 'error'))
        .catch(() => showPopup('Could not save order', 'error'));
    }
    last = $$('.item-row', list).map(li => li.dataset.id).join();
  });

  // ---------- Bulk select ----------
  const all = $('#chkAll');
  if (all) {
    const upd = () => { const n = $$('.chk-row:checked').length; $('#bulkBar').classList.toggle('show', n > 0); $('#bulkCount').textContent = n + ' selected'; };
    all.addEventListener('change', () => { $$('.chk-row').forEach(c => c.checked = all.checked); upd(); });
    $$('.chk-row').forEach(c => c.addEventListener('change', upd));
  }

  // ---------- Count-up numbers ----------
  $$('[data-count-to]').forEach(el => {
    const to = +el.dataset.countTo, t0 = performance.now(), d = 900;
    (function step(t) { const p = Math.min(1, (t - t0) / d); el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); })(t0);
  });

  // ---------- Password strength ----------
  $$('[data-strength]').forEach(inp => inp.addEventListener('input', () => {
    const v = inp.value; let s = 0;
    if (v.length >= 8) s++; if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++; if (/\d/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
    const bar = inp.parentNode.querySelector('.strength i');
    bar.style.width = (s * 25) + '%';
    bar.style.background = ['#DC2626', '#F59E0B', '#EAB308', '#16A34A', '#16A34A'][Math.max(0, s - 1)] || '#DC2626';
  }));

  // ---------- Unsaved changes guard ----------
  $$('form[data-dirty-guard]').forEach(f => {
    let dirty = false;
    f.addEventListener('input', () => dirty = true);
    f.addEventListener('submit', () => { dirty = false; const b = f.querySelector('.btn-primary'); });
    addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
  });

  paintIcons();
})();

/* ---------- Media picker ---------- */
(function () {
  const modal = document.getElementById('mediaPicker');
  if (!modal) return;
  const grid = document.getElementById('mpGrid');
  let target = null;
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  function render(files) {
    if (!files.length) { grid.innerHTML = '<div class="empty sm"><p>No images yet – upload one above.</p></div>'; return; }
    const cur = target ? target.input.value : '';
    grid.innerHTML = files.map(f => `<button type="button" class="media-tile pick${f.url === cur ? ' active' : ''}" data-url="${esc(f.url)}" data-name="${esc(f.name.toLowerCase())}">
      <div class="media-thumb"><img src="${esc(f.url)}" alt="" loading="lazy"></div>
      <div class="media-meta"><strong>${esc(f.name)}</strong><small>${f.w ? f.w + '×' + f.h + ' · ' : ''}${Math.round(f.size / 1024)} KB</small></div></button>`).join('');
  }
  function load() {
    grid.innerHTML = '<div class="empty sm"><p>Loading…</p></div>';
    fetch('media.php?json=1', { credentials: 'same-origin' }).then(r => r.json()).then(render).catch(() => { grid.innerHTML = '<div class="empty sm"><p>Could not load media.</p></div>'; });
  }
  window.openMediaPicker = btn => {
    const field = btn.closest('.img-field');
    target = { input: btn.parentNode.querySelector('[data-media-url]'), preview: field.querySelector('.img-preview'), file: field.querySelector('input[type=file]') };
    modal.classList.add('show');
    load();
  };
  window.closeMediaPicker = () => modal.classList.remove('show');
  window.filterMedia = q => { q = q.toLowerCase(); grid.querySelectorAll('.media-tile').forEach(t => t.style.display = t.dataset.name.includes(q) ? '' : 'none'); };
  modal.addEventListener('click', e => { if (e.target === modal) closeMediaPicker(); });
  grid.addEventListener('click', e => {
    const t = e.target.closest('.media-tile.pick'); if (!t || !target) return;
    target.input.value = t.dataset.url;
    target.preview.innerHTML = `<img src="${esc(t.dataset.url)}" alt="">`;
    if (target.file) { target.file.value = ''; const z = target.file.closest('.dropzone'); z.classList.remove('has-file'); z.querySelector('span').innerHTML = '✓ Selected from Media Library'; }
    target.input.dispatchEvent(new Event('input', { bubbles: true }));
    closeMediaPicker();
  });
  document.getElementById('mpUpload').addEventListener('change', function () {
    if (!this.files.length) return;
    const fd = new FormData();
    fd.append('action', 'upload'); fd.append('ajax', '1'); fd.append('csrf', window.__csrf);
    Array.from(this.files).forEach(f => fd.append('files[]', f));
    grid.innerHTML = '<div class="empty sm"><p>Uploading…</p></div>';
    fetch('media.php', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(r => r.json()).then(j => { if (!j.ok) throw new Error(j.error); render(j.files); showPopup('Image uploaded successfully to the Media Library.'); })
      .catch(err => { showPopup(err.message || 'Upload failed', 'error'); load(); });
    this.value = '';
  });
  // drag & drop into picker
  const dz = document.getElementById('mpUpload').closest('.dropzone');
  ['dragenter', 'dragover'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.add('drag'); }));
  ['dragleave', 'drop'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.remove('drag'); }));
  dz.addEventListener('drop', e => { const inp = document.getElementById('mpUpload'); inp.files = e.dataTransfer.files; inp.dispatchEvent(new Event('change')); });
  // media page dropzone: drag & drop submit
  const mu = document.getElementById('mediaUpload');
  if (mu) {
    const z = mu.querySelector('.dropzone'), inp = mu.querySelector('input[type=file]');
    ['dragenter', 'dragover'].forEach(ev => z.addEventListener(ev, e => { e.preventDefault(); z.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach(ev => z.addEventListener(ev, e => { e.preventDefault(); z.classList.remove('drag'); }));
    z.addEventListener('drop', e => { inp.files = e.dataTransfer.files; mu.submit(); });
  }
})();
