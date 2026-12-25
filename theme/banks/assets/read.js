/* Articles and glossary terms. The progress bar, contents highlight and copy-link button are
   added here and work with reduced motion too; without JS the page reads as plain text.
   Motion: the masthead rises, the cover opens to full width, a definition lights up word by word. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var article = document.querySelector('.rd');

  /* Reading progress across the article */
  var bar = document.querySelector('.rd-progress');
  if (bar && article) {
    bar.hidden = false;
    var tick = false;
    var draw = function () {
      tick = false;
      var r = article.getBoundingClientRect();
      var span = r.height - window.innerHeight;
      var p = span > 0 ? Math.min(1, Math.max(0, -r.top / span)) : 1;
      bar.style.setProperty('--p', p.toFixed(4));
    };
    window.addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(draw); } }, { passive: true });
    window.addEventListener('resize', draw);
    draw();
  }

  /* Contents: open on wide screens, folded on phones; the part being read is marked */
  var toc = document.querySelector('.rd-toc');
  if (toc) {
    var wide = window.matchMedia('(min-width: 1100px)');
    var fold = function () { toc.open = wide.matches; };
    fold();
    if (wide.addEventListener) wide.addEventListener('change', fold);
    var links = Array.prototype.slice.call(toc.querySelectorAll('a'));
    var heads = links.map(function (a) { return document.getElementById(decodeURIComponent(a.getAttribute('href').slice(1))); });
    links.forEach(function (a, i) {
      a.addEventListener('click', function (e) {
        if (!heads[i]) return;
        e.preventDefault();
        if (B.scrollTo) B.scrollTo(heads[i]); else heads[i].scrollIntoView();
        if (!wide.matches) toc.open = false;
        history.replaceState(null, '', a.getAttribute('href'));
      });
    });
    // The last heading above the top third of the screen is the part being read.
    var was = -1;
    var busy = false;
    var mark = function () {
      busy = false;
      var now = -1;
      heads.forEach(function (h, i) { if (h && h.getBoundingClientRect().top < window.innerHeight * 0.32) now = i; });
      if (now === was) return;
      was = now;
      links.forEach(function (a, k) { a.classList.toggle('is-on', k === now); });
    };
    window.addEventListener('scroll', function () { if (!busy) { busy = true; requestAnimationFrame(mark); } }, { passive: true });
    mark();
  }

  /* Copy link */
  var copy = document.querySelector('.rd-copy');
  if (copy && navigator.clipboard) {
    copy.parentNode.hidden = false;
    copy.addEventListener('click', function () {
      navigator.clipboard.writeText(copy.getAttribute('data-url')).then(function () {
        copy.textContent = 'Copied';
        setTimeout(function () { copy.textContent = 'Copy link'; }, 2000);
      });
    });
  }

  if (!gsap || B.reduce) return;

  /* 1. Masthead: the headline rises line by line, then the cover opens to the width of the screen.
     On a glossary term, the word comes up letter by letter and its meaning lights up after it. */
  var term = document.querySelector('.tm-title');
  var title = document.querySelector('.rd-title');
  var tl;
  if (title) {
    tl = B.heroIn(title);
    tl.from('.p-crumbs, .rd-lead, .rd-meta', { y: 24, opacity: 0, duration: 0.9, stagger: 0.07 }, 0.3);
    if (document.querySelector('.rd-cover')) tl.from('.rd-cover__frame', { y: 140, clipPath: 'inset(0% 16% 0% 16% round 36px)', duration: 1.3, ease: 'expo.out', clearProps: 'all' }, 0.35);
  } else if (term) {
    tl = gsap.timeline({ delay: 0.1 });
    var chars = B.split(term, 'chars').filter(function (c) { return !c.contains(term.querySelector('.s-dot')) && !c.closest('.s-dot'); });
    tl.from(chars, { yPercent: 118, duration: 1.1, ease: 'expo.out', stagger: 0.035 })
      .from('.tm-title .s-dot', { opacity: 0, duration: 0.2 }, 0.75)
      .from('.p-crumbs, .tm-label', { y: 24, opacity: 0, duration: 0.9, stagger: 0.07 }, 0.4);
    var def = document.querySelector('.tm-def__text');
    if (def) tl.from(B.split(def, 'words'), { opacity: 0.12, duration: 0.5, ease: 'power1.out', stagger: 0.03 }, 0.7);
  }

  if (!ST) return;
  if (title) B.part(title);

  /* The cover settles inside its frame as it passes */
  var img = document.querySelector('.rd-cover img');
  if (img && !B.lite) {
    gsap.fromTo(img, { scale: 1.18, yPercent: -5 }, { scale: 1.04, yPercent: 3, ease: 'none', scrollTrigger: { trigger: '.rd-cover', start: 'top bottom', end: 'bottom top', scrub: true } });
  }

  /* 2. Headings and pictures in the text arrive as they're reached; long reads stay calm */
  gsap.utils.toArray('.rd-prose h2, .rd-prose blockquote').forEach(function (el) {
    B.near(el, function () { gsap.from(el, { y: 44, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 90%', once: true } }); });
  });
  gsap.utils.toArray('.rd-prose img').forEach(function (el) {
    B.near(el, function () { gsap.from(el, { clipPath: 'inset(0% 0% 100% 0% round 28px)', duration: 1.2, ease: 'expo.inOut', clearProps: 'clipPath', scrollTrigger: { trigger: el, start: 'top 86%', once: true } }); });
  });
  var note = document.querySelector('.rd-note');
  if (note) B.near(note, function () { gsap.from(note, { y: 110, rotation: 2, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: note, start: 'top 94%', once: true } }); });

  /* Cards and terms further down */
  ST.batch('.rd-card', { start: 'top 94%', once: true, onEnter: function (els) { gsap.from(els, { y: 90, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.08, clearProps: 'transform' }); } });
  gsap.utils.toArray('.tm-pn__t').forEach(function (t, i) {
    B.near(t, function () { gsap.from(t, { x: i ? 160 : -160, opacity: 0, duration: 1.1, ease: 'expo.out', clearProps: 'transform', scrollTrigger: { trigger: t.parentNode, start: 'top 80%', once: true } }); });
  });
  var terms = document.querySelector('.tm-terms');
  if (terms) B.near(terms, function () { gsap.from(terms.children, { yPercent: 60, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.02, scrollTrigger: { trigger: terms, start: 'top 88%', once: true } }); });
})();
