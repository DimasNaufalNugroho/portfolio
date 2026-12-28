/**
 * main.js — Site interactivity (multi-page, PHP version).
 * Every feature is guarded by element existence so the same file loads on
 * every page and only runs what is present.
 */
(function () {
  'use strict';

  var $  = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var lang = document.documentElement.getAttribute('lang') === 'id' ? 'id' : 'en';

  /* ---------- Toast ---------- */
  function toast(message, type) {
    type = type || 'info';
    var container = $('#toastContainer');
    if (!container) return;
    var el = document.createElement('div');
    el.className = 'toast ' + type;
    var icon = type === 'success'
      ? '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'
      : type === 'error'
      ? '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>'
      : '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>';
    el.innerHTML = icon + '<span>' + message + '</span>';
    container.appendChild(el);
    requestAnimationFrame(function () { el.classList.add('show'); });
    setTimeout(function () {
      el.classList.remove('show');
      setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 600);
    }, 4500);
  }

  var I18N = {
    en: { light: 'Light mode enabled', dark: 'Dark mode enabled', lang: 'Language switched', demo: 'Live demo link will be configured when the project is deployed.' },
    id: { light: 'Mode terang aktif', dark: 'Mode gelap aktif', lang: 'Bahasa diubah', demo: 'Tautan live demo akan dikonfigurasi saat proyek di-deploy.' }
  };
  function tt(k) { return (I18N[lang] && I18N[lang][k]) || I18N.en[k] || k; }

  /* ---------- Loader ---------- */
  window.addEventListener('load', function () {
    var loader = $('#loader');
    if (loader) setTimeout(function () { loader.classList.add('hide'); }, 400);
  });

  /* ---------- Server flash -> toast (PRG from contact.php) ---------- */
  if (window.SERVER_TOAST) {
    window.addEventListener('load', function () {
      setTimeout(function () { toast(window.SERVER_TOAST.message, window.SERVER_TOAST.type || 'success'); }, 600);
    });
  }

  /* ---------- Theme ---------- */
  var themeToggle = $('#themeToggle');
  function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    try { localStorage.setItem('dn-theme', theme); } catch (e) {}
  }
  (function () {
    var saved;
    try { saved = localStorage.getItem('dn-theme'); } catch (e) {}
    if (saved) setTheme(saved);
    else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) setTheme('light');
  })();
  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      var cur = document.documentElement.getAttribute('data-theme');
      var next = cur === 'light' ? 'dark' : 'light';
      setTheme(next);
      toast(tt(next === 'light' ? 'light' : 'dark'), 'info');
    });
  }

  /* ---------- Navbar scroll + back-to-top ---------- */
  var navbar = $('#navbar');
  var btt = $('#backToTop');
  function onScroll() {
    var y = window.scrollY;
    if (navbar) navbar.classList.toggle('scrolled', y > 30);
    if (btt) btt.classList.toggle('show', y > 500);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (btt) btt.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* ---------- Mobile menu ---------- */
  var navToggle = $('#navToggle');
  var mobileMenu = $('#mobileMenu');
  function closeMenu() {
    if (!navToggle) return;
    navToggle.classList.remove('open');
    if (mobileMenu) mobileMenu.classList.remove('open');
    navToggle.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }
  if (navToggle) {
    navToggle.addEventListener('click', function () {
      var open = navToggle.classList.toggle('open');
      if (mobileMenu) mobileMenu.classList.toggle('open', open);
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    });
  }

  /* ---------- Smooth scroll for in-page anchors ---------- */
  $$('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var href = a.getAttribute('href');
      if (!href || href.length < 2) return;
      var target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      closeMenu();
      var top = target.getBoundingClientRect().top + window.scrollY - 80;
      window.scrollTo({ top: top, behavior: 'smooth' });
    });
  });

  /* ---------- Typing animation (home only) ---------- */
  var typedEl = $('#typedText');
  if (typedEl) {
    var phrases = lang === 'id'
      ? ['Cybersecurity Enthusiast', 'Penetration Tester', 'Analisis Keamanan Web', 'Junior Web Developer', 'Pembangun IoT']
      : ['Cybersecurity Enthusiast', 'Penetration Tester', 'Web Security Analyst', 'Junior Web Developer', 'IoT Builder'];
    var p = 0, c = 0, del = false;
    (function loop() {
      var full = phrases[p];
      if (!del) {
        typedEl.textContent = full.slice(0, c + 1); c++;
        if (c === full.length) { del = true; setTimeout(loop, 1600); return; }
        setTimeout(loop, 70);
      } else {
        typedEl.textContent = full.slice(0, c - 1); c--;
        if (c === 0) { del = false; p = (p + 1) % phrases.length; setTimeout(loop, 350); return; }
        setTimeout(loop, 35);
      }
    })();
  }

  /* ---------- Scroll reveal + skill bars + counters ---------- */
  var revealObserver = new IntersectionObserver(function (entries, obs) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('visible');
      $$('.skill-bar-fill', entry.target).forEach(function (bar) {
        bar.style.width = bar.getAttribute('data-fill') + '%';
      });
      $$('[data-count]', entry.target).forEach(function (n) {
        var target = parseInt(n.getAttribute('data-count'), 10);
        var suffix = n.textContent.replace(/[0-9]/g, '');
        var cur = 0, step = Math.max(1, Math.ceil(target / 30));
        var iv = setInterval(function () {
          cur += step; if (cur >= target) { cur = target; clearInterval(iv); }
          n.textContent = cur + suffix;
        }, 30);
      });
      obs.unobserve(entry.target);
    });
  }, { threshold: 0.12 });
  $$('.reveal').forEach(function (el) { revealObserver.observe(el); });

  /* ---------- Project filter (projects.php) ---------- */
  var filterBtns = $$('.filter-btn');
  if (filterBtns.length) {
    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var f = btn.getAttribute('data-filter');
        var visible = 0;
        $$('.project-card').forEach(function (card) {
          var show = f === 'all' || card.getAttribute('data-category') === f;
          card.classList.toggle('hidden', !show);
          if (show) visible++;
        });
        var nr = $('.no-results');
        if (nr) nr.classList.toggle('show', visible === 0);
      });
    });
  }

  /* ---------- Demo link guard (#) ---------- */
  $$('[data-demo], a[href="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var href = a.getAttribute('href');
      if (href === '#') { e.preventDefault(); toast(tt('demo'), 'info'); }
    });
  });

  /* ---------- Contact form — client-side validation (contact.php) ---------- */
  var form = $('#contactForm');
  if (form) {
    function showErr(id, show) {
      var input = document.getElementById(id);
      var err = form.querySelector('[data-error-for="' + id + '"]');
      if (input) input.classList.toggle('error', show);
      if (err) err.classList.toggle('show', show);
    }
    function validEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }
    $$('.form-control', form).forEach(function (i) {
      i.addEventListener('input', function () { showErr(i.id, false); });
    });
    form.addEventListener('submit', function (e) {
      // Honeypot: if filled, silently let server reject (don't help bots).
      var name = $('#cf-name').value.trim();
      var email = $('#cf-email').value.trim();
      var subject = $('#cf-subject').value.trim();
      var message = $('#cf-message').value.trim();
      var ok = true;
      ['cf-name', 'cf-email', 'cf-subject', 'cf-message'].forEach(function (id) { showErr(id, false); });
      if (name.length < 2) { showErr('cf-name', true); ok = false; }
      if (!validEmail(email)) { showErr('cf-email', true); ok = false; }
      if (subject.length < 3) { showErr('cf-subject', true); ok = false; }
      if (message.length < 10) { showErr('cf-message', true); ok = false; }
      if (!ok) {
        e.preventDefault();
        toast(form.getAttribute('data-err-msg') || 'Please fix the errors below.', 'error');
      }
      // If ok, let the form POST to the server (server re-validates + redirects).
    });
  }

  /* ---------- Certificate modal (certificates.php) ---------- */
  var certModal = $('#certModal');
  if (certModal && window.CERTS_DATA) {
    var certCards = $$('.cert-card');
    var lastFocused = null;
    function openCert(id) {
      var c = window.CERTS_DATA[id];
      if (!c) return;
      var verify = c.credentialUrl && c.credentialUrl !== '#'
        ? '<a href="' + c.credentialUrl + '" target="_blank" rel="noopener" class="btn btn-primary btn-sm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>' + c.viewLabel + '</a>'
        : '<button class="btn btn-ghost btn-sm" data-cert-unavailable>' + c.verifyLabel + '</button>';
      var certificateImage = c.image
    ? `
        <div class="cert-modal-image">
            <img
                src="${c.image}"
                alt="${c.name}"
                onerror="this.style.display='none'; this.parentElement.innerHTML='<p>Certificate image not found</p>';"
            >
        </div>
      `
    : `
        <div class="cert-modal-image ${c.colorClass}">
            ${c.iconHtml}
        </div>
      `;
        $('#certModalBody').innerHTML = certificateImage
        + '<span class="modal-cat">' + c.category + '</span>'
        + '<h2 id="certModalTitle">' + c.name + '</h2>'
        + '<div class="cert-meta">'
        +   '<div class="cert-meta-item"><div class="lbl">' + c.issuerLabel + '</div><div class="val">' + c.issuer + '</div></div>'
        +   '<div class="cert-meta-item"><div class="lbl">' + c.yearLabel + '</div><div class="val">' + c.year + '</div></div>'
        +   '<div class="cert-meta-item"><div class="lbl">' + c.idLabel + '</div><div class="val">' + c.credentialId + '</div></div>'
        +   '<div class="cert-meta-item"><div class="lbl">' + c.catLabel + '</div><div class="val">' + c.category + '</div></div>'
        + '</div>'
        + '<div class="modal-cta">' + verify + '</div>';
      lastFocused = document.activeElement;
      certModal.classList.add('open');
      document.body.style.overflow = 'hidden';
      var cb = $('.modal-close', certModal);
      if (cb) setTimeout(function () { cb.focus(); }, 100);
      var unavail = $('[data-cert-unavailable]');
      if (unavail) unavail.addEventListener('click', function () { toast(tt('demo'), 'info'); });
    }
    certCards.forEach(function (card) {
      var handler = function () { openCert(card.getAttribute('data-cert')); };
      card.addEventListener('click', handler);
      card.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); handler(); } });
    });
    function closeCert() {
      certModal.classList.remove('open');
      document.body.style.overflow = '';
      if (lastFocused && lastFocused.focus) lastFocused.focus();
    }
    $$('.modal-close', certModal).forEach(function (b) { b.addEventListener('click', closeCert); });
    certModal.addEventListener('click', function (e) { if (e.target === certModal) closeCert(); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && certModal.classList.contains('open')) closeCert();
      if (e.key === 'Escape') closeMenu();
    });
  }
})();