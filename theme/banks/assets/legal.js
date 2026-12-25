/* Legal pages. The contents list highlights the section being read and a thin bar shows how far
   down the page you are. The page reads in full without any of it. */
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

  if (!gsap || B.reduce) return;

  /* Opening: the title rises in */
  var title = document.querySelector('.lg-title');
  B.heroIn(title).from('.lg-hero .p-lede, .lg-meta', { y: 24, opacity: 0, duration: 0.9, stagger: 0.08 }, 0.35);

  if (!ST) return;
  B.part(title);

  /* Reading progress */
  var bar = document.querySelector('.rd-progress');
  if (bar) {
    bar.hidden = false;
    ST.create({ trigger: '.lg-body', start: 'top 60%', end: 'bottom bottom', onUpdate: function (s) { bar.style.setProperty('--p', s.progress.toFixed(4)); } });
  }
})();
