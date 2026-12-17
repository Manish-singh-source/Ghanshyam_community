/* Ghanshyam Enclave — site behaviour (no dependencies) */
(function () {
  'use strict';
  var APP = window.APP || { base: '', csrf: '' };
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var url = function (p) { return APP.base + '/' + p.replace(/^\//, ''); };

  /* ---------- toast ---------- */
  var toastTimer;
  function toast(msg) {
    var t = $('#toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { t.classList.remove('show'); }, 2600);
  }

  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text);
    return new Promise(function (resolve, reject) {
      var ta = document.createElement('textarea');
      ta.value = text; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.opacity = '0';
      document.body.appendChild(ta); ta.select();
      try { document.execCommand('copy') ? resolve() : reject(); } catch (e) { reject(e); }
      document.body.removeChild(ta);
    });
  }

  /* ---------- copy / share ---------- */
  document.addEventListener('click', function (e) {
    var c = e.target.closest('[data-copy]');
    if (c) {
      copyText(c.getAttribute('data-copy')).then(function () { toast('Link copied'); }, function () { toast('Could not copy — please copy the link manually'); });
    }
    var s = e.target.closest('[data-share]');
    if (s) {
      var link = s.getAttribute('data-share');
      if (navigator.share) {
        navigator.share({ title: s.getAttribute('data-share-title') || document.title, url: link }).catch(function () {});
      } else {
        copyText(link).then(function () { toast('Link copied — paste it anywhere to share'); });
      }
    }
    var r = e.target.closest('[data-captcha-refresh]');
    if (r) {
      var img = r.parentNode.querySelector('[data-captcha-img]');
      if (img) img.src = img.src.split('?')[0] + '?t=' + Date.now();
    }
    var cf = e.target.closest('[data-confirm]');
    if (cf && !window.confirm(cf.getAttribute('data-confirm'))) { e.preventDefault(); e.stopPropagation(); }
    var nt = e.target.closest('[data-toggle-nav]');
    if (nt) document.body.classList.toggle('nav-open');
  }, true);

  // Forms with data-confirm on submit
  $$('form[data-confirm-submit]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!window.confirm(f.getAttribute('data-confirm-submit'))) e.preventDefault(); });
  });

  /* ---------- focus error summary ---------- */
  var errBox = $('[data-focus]');
  if (errBox) {
    var firstBad = $('.is-invalid input, input.is-invalid, select.is-invalid, textarea.is-invalid, [aria-invalid="true"]');
    (firstBad || errBox).focus({ preventScroll: true });
    (firstBad ? firstBad.closest('.field, .upload, fieldset') || firstBad : errBox).scrollIntoView({ block: 'center' });
  }

  /* ---------- image upload previews ---------- */
  // Shows the problem next to the field too: the toast is hidden behind an open <dialog> (home page popup).
  function fileError(input, msg) {
    var box = input.closest('[data-upload], .field');
    if (!box) return;
    var p = box.querySelector('.field-error[data-js]');
    box.classList.toggle('is-invalid', !!msg);
    if (!msg) { if (p) p.remove(); return; }
    if (!p) { p = document.createElement('p'); p.className = 'field-error'; p.setAttribute('data-js', ''); box.appendChild(p); }
    p.textContent = msg;
  }
  function fileOk(input, file, types) {
    var max = parseInt(input.getAttribute('data-max') || '0', 10), msg = '';
    if (types.indexOf(file.type) === -1) msg = 'Please choose a ' + (types.length > 2 ? 'PDF, JPG or PNG' : 'JPG or PNG') + ' file';
    else if (max && file.size > max) msg = '“' + file.name + '” is larger than ' + Math.round(max / 1048576) + ' MB';
    fileError(input, msg);
    if (msg) toast(msg);
    return !msg;
  }
  $$('[data-upload] input[type=file]').forEach(function (input) {
    input.addEventListener('change', function () {
      var box = input.closest('[data-upload]');
      var img = $('.upload-preview', box), empty = $('.upload-empty', box);
      var f = input.files && input.files[0];
      if (!f) return;
      if (!fileOk(input, f, ['image/jpeg', 'image/png'])) { input.value = ''; return; }
      var u = URL.createObjectURL(f);
      img.src = u; img.hidden = false; empty.hidden = true;
      var keep = box.querySelector('input[type=hidden][name$="_keep"]');
      if (keep) keep.remove();
      input.dispatchEvent(new CustomEvent('preview-change', { bubbles: true, detail: { url: u, name: input.name } }));
    });
  });
  $$('[data-gallery-input]').forEach(function (input) {
    var out = $('[data-gallery-preview]');
    input.addEventListener('change', function () {
      if (!out) return;
      out.innerHTML = '';
      var files = Array.prototype.slice.call(input.files || []);
      if (files.length > 6) { toast('You can upload up to 6 photos'); input.value = ''; return; }
      for (var i = 0; i < files.length; i++) {
        if (!fileOk(input, files[i], ['image/jpeg', 'image/png'])) { input.value = ''; out.innerHTML = ''; return; }
        var fig = document.createElement('figure');
        var im = document.createElement('img'); im.src = URL.createObjectURL(files[i]); im.alt = '';
        var cap = document.createElement('figcaption'); cap.textContent = files[i].name;
        fig.appendChild(im); fig.appendChild(cap); out.appendChild(fig);
      }
    });
  });
  $$('.file-line input[type=file]').forEach(function (input) {
    input.addEventListener('change', function () {
      var f = input.files && input.files[0];
      var label = $('[data-file-name]', input.closest('.field'));
      if (!f) return;
      if (!fileOk(input, f, ['application/pdf', 'image/jpeg', 'image/png'])) { input.value = ''; return; }
      if (label) label.textContent = f.name;
      var keep = input.closest('.field').querySelector('input[name=proof_keep]');
      if (keep) keep.remove();
    });
  });

  /* ---------- counters & tags ---------- */
  $$('[data-counter-for]').forEach(function (el) {
    var field = document.getElementById(el.getAttribute('data-counter-for'));
    if (!field) return;
    var max = field.getAttribute('maxlength');
    var upd = function () { el.textContent = field.value.length + '/' + max; };
    field.addEventListener('input', upd); upd();
  });
  $$('[data-tags]').forEach(function (input) {
    var max = parseInt(input.getAttribute('data-tags'), 10);
    var list = $('[data-tags-for="' + input.id + '"]');
    var upd = function () {
      if (!list) return;
      var seen = {}, items = input.value.split(/[,\n]+/).map(function (s) { return s.trim(); }).filter(function (s) {
        var k = s.toLowerCase(); if (!s || seen[k]) return false; seen[k] = 1; return true;
      });
      list.innerHTML = '';
      items.forEach(function (t, i) {
        var s = document.createElement('span'); s.className = 'tag' + (i >= max ? ' over' : ''); s.textContent = t; list.appendChild(s);
      });
    };
    input.addEventListener('input', upd); upd();
  });

  /* ---------- WhatsApp "same as mobile" ---------- */
  var same = $('#whatsapp_same'), mob = $('#mobile'), wa = $('#whatsapp');
  if (same && mob && wa) {
    var sync = function () {
      wa.disabled = same.checked;
      if (same.checked) wa.value = mob.value;
    };
    same.addEventListener('change', sync);
    mob.addEventListener('input', function () { if (same.checked) wa.value = mob.value; });
    sync();
  }

  /* ---------- card link (slug) ---------- */
  function slugify(s) {
    return s.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 50);
  }
  var slug = $('[data-slug]'), src = $('[data-slug-source]'), status = $('[data-slug-status]');
  if (slug) {
    var timer, lastChecked = '';
    var check = function () {
      var v = slug.value.trim().toLowerCase();
      if (!v || v === lastChecked) return;
      lastChecked = v;
      var q = 'api/slug-check?slug=' + encodeURIComponent(v) + (slug.dataset.except ? '&except=' + slug.dataset.except : '');
      fetch(url(q), { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (d) {
        if (!status) return;
        status.className = 'field-hint ' + (d.available ? 'ok' : 'bad');
        status.textContent = d.message + (d.suggestion ? ' — try “' + d.suggestion + '”' : '');
        if (d.suggestion && !slug.dataset.touched) { slug.value = d.suggestion; lastChecked = d.suggestion; status.className = 'field-hint ok'; status.textContent = 'This link is available'; }
      }).catch(function () {});
    };
    var later = function () { clearTimeout(timer); timer = setTimeout(check, 400); };
    slug.addEventListener('input', function () {
      slug.dataset.touched = '1';
      var pos = slug.selectionStart;
      slug.value = slug.value.toLowerCase().replace(/[^a-z0-9-]/g, '-').replace(/-{2,}/g, '-');
      try { slug.setSelectionRange(pos, pos); } catch (e) {}
      later();
    });
    if (src) src.addEventListener('input', function () {
      if (slug.dataset.touched) return;
      slug.value = slugify(src.value);
      later();
    });
    if (slug.value) later();
  }

  /* ---------- card preview step ---------- */
  var cardForm = $('[data-card-form]');
  if (cardForm) {
    var stepEdit = $('[data-step=edit]', cardForm), stepPrev = $('[data-step=preview]', cardForm);
    var bind = function (k) { return $('[data-bind="' + k + '"]', stepPrev); };
    var v = function (n) { var el = cardForm.elements[n]; return el ? el.value.trim() : ''; };
    var setText = function (k, t, fallback) { var el = bind(k); if (el) el.textContent = t || fallback || ''; };
    var images = {};
    $$('[data-upload] .upload-preview', cardForm).forEach(function (img) {
      var name = img.closest('[data-upload]').querySelector('input[type=file]').name;
      if (img.getAttribute('src')) images[name] = img.getAttribute('src');
    });
    cardForm.addEventListener('preview-change', function (e) { images[e.detail.name] = e.detail.url; });
    cardForm.addEventListener('change', function (e) {
      if (e.target.name && /_remove$/.test(e.target.name)) {
        var n = e.target.name.replace(/_remove$/, '');
        if (e.target.checked) { images['_' + n] = images[n]; delete images[n]; } else if (images['_' + n]) images[n] = images['_' + n];
      }
    });
    var fill = function () {
      var name = v('full_name'), biz = v('business_name');
      setText('full_name', name, 'Your Name');
      setText('designation', v('designation'), 'Designation');
      setText('business_name', biz, 'Business name');
      setText('brand', biz, 'Business name');
      var cat = cardForm.elements.category_id;
      setText('category', cat && cat.value ? cat.options[cat.selectedIndex].text : '');
      // no photo: keep the placeholder empty so the card shows a person icon, not a letter
      setText('initials', '');
      var m = v('mobile').replace(/\D/g, '').replace(/^(91|0)(?=\d{10}$)/, '');
      setText('mobile', m.length === 10 ? '+91 ' + m.slice(0, 5) + ' ' + m.slice(5) : m);
      setText('email', v('email'));
      setText('website', v('website').replace(/^https?:\/\/(www\.)?/i, '').replace(/\/$/, ''));
      var addr = [v('address'), v('city')].filter(Boolean).join(', ') + (v('pincode') ? ' – ' + v('pincode') : '');
      setText('address', addr);
      bind('row-website').hidden = !v('website');
      ['photo', 'logo'].forEach(function (k) {
        var img = bind(k);
        if (images[k]) { img.src = images[k]; img.hidden = false; } else { img.hidden = true; }
      });
      bind('initials').hidden = !!images.photo;    };
    $('[data-preview-open]', cardForm).addEventListener('click', function () {
      fill();
      stepEdit.hidden = true; stepPrev.hidden = false;
      cardForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    $('[data-preview-close]', cardForm).addEventListener('click', function () {
      stepPrev.hidden = true; stepEdit.hidden = false;
      cardForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    var inPopup = !!cardForm.closest('dialog');
    var sending = false;
    // Clear the errors shown by the last background submit
    var clearErrors = function () {
      $$('.field-error, .alert-error', cardForm).forEach(function (el) { el.remove(); });
      $$('.is-invalid', cardForm).forEach(function (el) { el.classList.remove('is-invalid'); });
      $$('[aria-invalid]', cardForm).forEach(function (el) { el.removeAttribute('aria-invalid'); el.removeAttribute('aria-describedby'); });
    };
    // Mark each field the server rejected, the same way the full page does
    var showErrors = function (errors) {
      clearErrors();
      var general = [];
      Object.keys(errors).forEach(function (k) {
        var el = cardForm.elements[k];
        if (el && el.length && !el.tagName) el = el[0]; // radio/checkbox groups
        if (!el || k === 'form') { general.push(errors[k]); return; }
        var box = el.closest('.upload, .field, .check') || el.parentNode;
        if (el.type === 'file' || el.type === 'checkbox') box.classList.add('is-invalid'); else el.classList.add('is-invalid');
        el.setAttribute('aria-invalid', 'true');
        el.setAttribute('aria-describedby', 'err-' + k);
        var p = document.createElement('p');
        p.className = 'field-error'; p.id = 'err-' + k; p.textContent = errors[k];
        if (box.classList.contains('check')) box.insertAdjacentElement('afterend', p); else box.appendChild(p);
      });
      var a = document.createElement('div');
      a.className = 'alert alert-error'; a.setAttribute('role', 'alert'); a.tabIndex = -1;
      a.textContent = general.length ? general.join(' ') : 'Please check the highlighted fields.';
      cardForm.insertBefore(a, cardForm.querySelector('[data-step="edit"]'));
      // back to the form if they submitted from the preview step
      stepPrev.hidden = true; stepEdit.hidden = false;
      var first = $('[aria-invalid="true"]', cardForm);
      (first || a).focus({ preventScroll: true });
      ((first && first.closest('.field, .upload, .check')) || a).scrollIntoView({ block: 'center', behavior: 'smooth' });
    };
    var newCaptcha = function () {
      var img = $('[data-captcha-img]', cardForm);
      if (img) img.src = img.src.split('?')[0] + '?t=' + Date.now();
      if (cardForm.elements.captcha) cardForm.elements.captcha.value = '';
    };
    cardForm.addEventListener('submit', function (e) {
      if (wa) wa.disabled = false; // let the server see the value
      if (!inPopup || !window.fetch || !window.FormData) return; // full page: normal submit
      e.preventDefault();
      if (sending) return;
      sending = true;
      var buttons = $$('button[type=submit]', cardForm);
      buttons.forEach(function (b) { b.disabled = true; b.setAttribute('data-label', b.innerHTML); b.textContent = 'Submitting…'; });
      var done = function () {
        sending = false;
        buttons.forEach(function (b) { b.disabled = false; b.innerHTML = b.getAttribute('data-label'); });
        if (same && same.checked && wa) wa.disabled = true;
      };
      fetch(cardForm.action, { method: 'POST', body: new FormData(cardForm), credentials: 'same-origin', headers: { 'X-Requested-With': 'fetch', 'Accept': 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (d.ok) { window.location.href = d.redirect; return; }
          done(); newCaptcha(); showErrors(d.errors || {});
        })
        .catch(function () {
          done(); newCaptcha(); showErrors({ form: 'Could not send the form. Please check your connection and try again.' });
        });
    });
  }

  /* ---------- home background video ---------- */
  // Less motion asked for: stop the video (CSS hides it and shows the photo)
  var bgVideo = $('[data-bg-video]');
  var lessMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  if (bgVideo && lessMotion) {
    bgVideo.removeAttribute('autoplay');
    bgVideo.preload = 'none';
    bgVideo.pause();
  }
  // Phones (up to 820px) get the upright clip and still. The browser only picks a <source> when the
  // video loads, so when the window crosses 820px (rotating a tablet, resizing, DevTools phone view)
  // reload it: load() picks the source again, so the right clip plays without refreshing the page.
  var mobilePoster = bgVideo && bgVideo.getAttribute('data-poster-mobile');
  if (mobilePoster && window.matchMedia) {
    var desktopPoster = bgVideo.getAttribute('poster');
    var phoneQuery = window.matchMedia('(max-width: 820px)');
    var setPoster = function () { bgVideo.poster = phoneQuery.matches ? mobilePoster : desktopPoster; };
    setPoster();
    var onWidthChange = function () {
      setPoster();
      if (lessMotion) return; // video is hidden and stopped; nothing to swap
      bgVideo.load();
      var p = bgVideo.play();
      if (p && p.catch) p.catch(function () {}); // autoplay refused: the still stays up
    };
    if (phoneQuery.addEventListener) phoneQuery.addEventListener('change', onWidthChange);
    else if (phoneQuery.addListener) phoneQuery.addListener(onWidthChange); // older Safari
  }

  /* ---------- search page: Filters panel ---------- */
  // It is a <details>, so it opens and closes on its own; this just closes it
  // when you click elsewhere or press Esc, like a normal dropdown.
  var dsMore = $('[data-ds-more]');
  if (dsMore) {
    document.addEventListener('click', function (e) {
      if (dsMore.open && !dsMore.contains(e.target)) dsMore.open = false;
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && dsMore.open) {
        dsMore.open = false;
        dsMore.querySelector('summary').focus();
      }
    });
  }

  /* ---------- business page: redraw the Google map after a width change ---------- */
  // The embedded map draws itself for the size it had when it loaded. After the window is resized
  // (rotating a phone, DevTools phone view) Chrome can leave it half-drawn, so reload it once the
  // width has settled. Height-only changes (phone address bar showing/hiding) are ignored.
  var maps = $$('iframe[src*="maps.google.com"]');
  if (maps.length) {
    var mapWidth = window.innerWidth, mapTimer;
    window.addEventListener('resize', function () {
      if (window.innerWidth === mapWidth) return;
      clearTimeout(mapTimer);
      mapTimer = setTimeout(function () {
        mapWidth = window.innerWidth;
        maps.forEach(function (f) { var src = f.src; f.src = 'about:blank'; f.src = src; });
      }, 400);
    });
  }

  /* ---------- popups (<dialog>) ---------- */
  $$('[data-modal-open]').forEach(function (btn) {
    var dlg = document.getElementById(btn.getAttribute('data-modal-open'));
    if (!dlg || typeof dlg.showModal !== 'function') return; // old browser: follow the link instead
    btn.addEventListener('click', function (e) {
      if (e.ctrlKey || e.metaKey || e.shiftKey) return; // open in a new tab as usual
      e.preventDefault();
      var img = $('[data-captcha-img]', dlg); // fresh code each time the popup opens
      if (img) img.src = img.src.split('?')[0] + '?t=' + Date.now();
      var fr = $('iframe[data-src]', dlg); // framed form: load it the first time
      if (fr && !fr.getAttribute('src')) fr.src = fr.getAttribute('data-src');
      dlg.showModal();
      document.body.classList.add('modal-open');
    });
  });
  $$('dialog.modal').forEach(function (dlg) {
    dlg.addEventListener('close', function () { document.body.classList.remove('modal-open'); });
    dlg.addEventListener('click', function (e) {
      if (e.target === dlg || e.target.closest('[data-modal-close]')) dlg.close(); // backdrop or X
    });
  });

  /* ---------- success screen checkboxes (save only) ---------- */
  var choices = $('[data-choices]');
  if (choices) {
    var msg = $('[data-choice-status]', choices);
    $$('[data-choice]', choices).forEach(function (box) {
      box.addEventListener('change', function () {
        var body = new URLSearchParams();
        body.set('slug', choices.getAttribute('data-slug'));
        body.set('field', box.getAttribute('data-choice'));
        body.set('value', box.checked ? '1' : '0');
        body.set('_csrf', APP.csrf);
        msg.textContent = 'Saving…';
        fetch(url('api/card-choice'), { method: 'POST', body: body, credentials: 'same-origin' })
          .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
          .then(function (d) { msg.textContent = (d && d.message) || 'Your choices are saved automatically.'; toast((d && d.message) || 'Choice saved'); })
          .catch(function () { box.checked = !box.checked; msg.textContent = 'Could not save. Please try again.'; });
      });
    });
  }

  /* ---------- category → sub-category ---------- */
  $$('[data-category]').forEach(function (cat) {
    var sub = $('[data-subcategory]', cat.form);
    if (!sub) return;
    var all = $$('option[data-parent]', sub);
    var upd = function () {
      var any = false;
      all.forEach(function (o) {
        var show = o.getAttribute('data-parent') === cat.value;
        o.hidden = !show; o.disabled = !show; if (show) any = true;
        if (!show && o.selected) sub.value = '';
      });
      sub.disabled = !any;
      sub.options[0].textContent = any ? 'Select sub-category' : 'No sub-categories';
    };
    cat.addEventListener('change', upd); upd();
  });

  /* ---------- working hours ---------- */
  $$('[data-hours]').forEach(function (grid) {
    $$('[data-closed]', grid).forEach(function (cb) {
      cb.addEventListener('change', function () {
        var row = cb.closest('.hours-row');
        $$('input[type=time]', row).forEach(function (t, i) {
          t.disabled = cb.checked;
          if (!cb.checked && !t.value) t.value = i === 0 ? '10:00' : '19:00';
        });
      });
    });
    var copyBtn = $('[data-hours-copy]', grid);
    if (copyBtn) copyBtn.addEventListener('click', function () {
      var mon = $$('[data-day=mon] input[type=time]', grid);
      $$('.hours-row', grid).forEach(function (row) {
        if ($('[data-closed]', row).checked) return;
        var t = $$('input[type=time]', row);
        t[0].value = mon[0].value; t[1].value = mon[1].value;
      });
      toast('Copied Monday’s hours');
    });
  });

  /* ---------- home actions as tabs (phones; CSS shows the tab bar) ---------- */
  $$('[data-home-tabs]').forEach(function (box) {
    var tabs = $$('[role=tab]', box);
    if (!tabs.length) return;
    box.classList.add('has-tabs');
    tabs.forEach(function (tab) {
      var panel = document.getElementById(tab.getAttribute('aria-controls'));
      if (panel) panel.setAttribute('role', 'tabpanel');
    });
    // All tabs start closed. Tapping a tab opens its details (shown above the
    // tab bar); tapping the open tab again closes them.
    // tab = the tab to focus/keep in the Tab order; open = show its details.
    function select(tab, open, focus) {
      tabs.forEach(function (t) {
        var on = open && t === tab;
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.tabIndex = t === tab ? 0 : -1;
        var panel = document.getElementById(t.getAttribute('aria-controls'));
        if (panel) panel.classList.toggle('is-active', on);
      });
      if (focus) tab.focus();
    }
    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () {
        select(tab, tab.getAttribute('aria-selected') !== 'true', false);
      });
      tab.addEventListener('keydown', function (e) {
        var n = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
        if (n === undefined) return;
        e.preventDefault();
        select(tabs[(n + tabs.length) % tabs.length], true, true);
      });
    });
  });
})();
