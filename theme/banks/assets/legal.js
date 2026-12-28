/* Legal pages. A magnifying glass reads the small print line by line until somebody takes it, the contents
   list highlights the section being read and a thin bar shows how far down the page you are. The page
   reads in full without any of it. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};

  /* The section in view, marked in the contents list (works with reduced motion too) */
  var links = Array.prototype.slice.call(document.querySelectorAll('.lg-toc a'));
  var secs = links.map(function (a) { return document.querySelector(a.getAttribute('href')); });
  if ('IntersectionObserver' in window && links.length) {
    var mark = function (i) { links.forEach(function (a, k) { a.classList.toggle('is-on', k === i); if (k === i) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current'); }); };
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) mark(secs.indexOf(e.target)); });
    }, { rootMargin: '-30% 0px -60% 0px' });
    secs.forEach(function (s) { if (s) io.observe(s); });
  }

  /* The glass. It follows the pointer or a finger; left alone it reads on from line to line. */
  var sheet = document.querySelector('.lg-sheet');
  var motion = !!gsap && !B.reduce;
  if (sheet) {
    var glass = { x: 0, y: 0 };
    var hold = function () { sheet.style.setProperty('--x', glass.x.toFixed(1) + 'px'); sheet.style.setProperty('--y', glass.y.toFixed(1) + 'px'); };
    var size = function () { return { w: sheet.offsetWidth, h: sheet.offsetHeight }; };
    var read = null;
    var go = function () {
      var s = size();
      read = gsap.timeline({ repeat: -1 });
      [0.2, 0.34, 0.5, 0.64].forEach(function (y, i) {
        read.to(glass, { x: s.w * 0.24, y: Math.min(s.h, s.w * 1.2) * y, duration: i ? 0.9 : 1.1, ease: 'power3.inOut', onUpdate: hold })
          .to(glass, { x: s.w * 0.78, duration: 3.4, ease: 'sine.inOut', onUpdate: hold });
      });
    };
    var move = function (e) {
      var r = sheet.getBoundingClientRect();
      var x = Math.min(Math.max(e.clientX - r.left, 0), r.width);
      var y = Math.min(Math.max(e.clientY - r.top, 0), r.height);
      if (read) { read.kill(); read = null; }
      if (motion) gsap.to(glass, { x: x, y: y, duration: 0.5, ease: 'power3.out', overwrite: true, onUpdate: hold });
      else { glass.x = x; glass.y = y; hold(); }
    };
    sheet.addEventListener('pointermove', move);
    sheet.addEventListener('pointerdown', move);
    if (motion) {
      var again;
      sheet.addEventListener('pointerleave', function () { clearTimeout(again); again = setTimeout(function () { if (!read && !B.lite) go(); }, 900); });
      sheet.addEventListener('pointerenter', function () { clearTimeout(again); });
      var first = getComputedStyle(sheet);
      var lens = sheet.querySelector('.lg-lens').getBoundingClientRect();
      var box = sheet.getBoundingClientRect();
      glass.x = lens.left - box.left + lens.width / 2;
      glass.y = lens.top - box.top + lens.height / 2;
      if (first && !B.lite) setTimeout(function () { if (!read) go(); }, 1500);
    }
  }

  if (!motion) return;

  /* Opening: the title rises in, the sheet slides up and the glass lands on it */
  var title = document.querySelector('.lg-title');
  B.heroIn(title).from('.lg-hero .p-lede', { y: 24, opacity: 0, duration: 0.9 }, 0.35)
    .from('.lg-small', { yPercent: 104, duration: 1.2, ease: 'expo.out', clearProps: 'transform' }, 0.25)
    .from('.lg-lens, .lg-grip', { opacity: 0, duration: 0.3 }, 0.9);

  if (!ST) return;
  B.part(title);

  document.querySelectorAll('.lg-plain li').forEach(function (li) {
    B.near(li, function () { gsap.from(li, { x: 70, opacity: 0, duration: 0.9, ease: 'expo.out', scrollTrigger: { trigger: li, start: 'top 90%', once: true } }); });
  });
  document.querySelectorAll('.lg-sec__n').forEach(function (n) {
    B.near(n, function () { gsap.from(n, { scale: 0, rotation: -40, duration: 0.7, ease: 'back.out(2)', scrollTrigger: { trigger: n, start: 'top 90%', once: true } }); });
  });

  /* Reading progress */
  var bar = document.querySelector('.rd-progress');
  if (bar) {
    bar.hidden = false;
    ST.create({ trigger: '.lg-body', start: 'top 60%', end: 'bottom bottom', onUpdate: function (s) { bar.style.setProperty('--p', s.progress.toFixed(4)); } });
  }
})();
