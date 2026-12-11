/* PAUDqu - skrip bersama (ringan, tanpa library) */
(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Menu mobile: <button data-menu-btn> membuka/menutup <div data-menu>
  document.querySelectorAll('[data-menu-btn]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var menu = document.querySelector('[data-menu]');
      var open = menu.classList.toggle('hidden') === false;
      btn.setAttribute('aria-expanded', open);
    });
  });

  // Muncul saat di-scroll: elemen dengan class .reveal
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.18 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('in'); });
  }

  // Konfeti perayaan
  window.PAUDQU = window.PAUDQU || {};
  PAUDQU.confetti = function () {
    if (reduce) return;
    var colors = ['#FFC93C', '#FF7A6B', '#5FD9A3', '#9B7BFF', '#BFE2FF'];
    for (var i = 0; i < 60; i++) {
      var p = document.createElement('i');
      p.className = 'confetti-piece';
      p.style.left = Math.random() * 100 + 'vw';
      p.style.background = colors[i % colors.length];
      p.style.animationDuration = 2.2 + Math.random() * 2.4 + 's';
      p.style.animationDelay = Math.random() * 0.8 + 's';
      document.body.appendChild(p);
      setTimeout(function (el) { el.remove(); }, 6000, p);
    }
  };
  PAUDQU.confettiOnce = function (key) {
    try { if (sessionStorage.getItem(key)) return; sessionStorage.setItem(key, '1'); } catch (e) {}
    PAUDQU.confetti();
  };

  // Input file: tampilkan nama file (+ pratinjau gambar bila ada <img data-preview>)
  document.querySelectorAll('input[type=file][data-file]').forEach(function (input) {
    input.addEventListener('change', function () {
      var zone = input.closest('.dropzone');
      var label = zone && zone.querySelector('[data-file-label]');
      var img = zone && zone.querySelector('img[data-preview]');
      var f = input.files && input.files[0];
      if (!zone) return;
      if (f) {
        zone.classList.add('has-file');
        if (label) label.textContent = f.name;
        if (img && f.type.indexOf('image/') === 0) { img.src = URL.createObjectURL(f); img.classList.remove('hidden'); }
      } else {
        zone.classList.remove('has-file');
        if (label) label.textContent = label.getAttribute('data-default') || '';
        if (img) img.classList.add('hidden');
      }
    });
  });

  // Notifikasi singkat: <div class="toast" data-toast> hilang otomatis
  document.querySelectorAll('[data-toast]').forEach(function (t) {
    setTimeout(function () { t.style.transition = 'opacity .4s'; t.style.opacity = 0; }, 3800);
    setTimeout(function () { t.remove(); }, 4300);
  });

  // Tutup modal dengan tombol Escape (modal memakai atribut data-modal)
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('[data-modal]:not(.hidden)').forEach(function (m) {
      m.classList.add('hidden'); m.classList.remove('flex'); document.body.classList.remove('modal-open');
    });
  });
})();
