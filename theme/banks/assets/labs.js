/* Banks Labs choreography. Every start state is set here, so the page reads in full without
   JS: the whole release log and every rule are in the HTML in their final state. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  if (!gsap || B.reduce) return;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* 1. Opening: the headline rises, the release panel comes up, and the release runs */
  var title = $('.lb-title');
  var term = $('.lb-term');
  var tl = B.heroIn(title);
  tl.from('.lb-hero .p-lede, .lb-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from(term, { yPercent: 104, duration: 1.2, ease: 'expo.out', clearProps: 'transform' }, 0.4);

  if (term) {
    var cmd = $('.lb-type', term);
    var text = cmd.textContent;
    var lines = $$('.lb-line:not(.lb-line--cmd)', term);
    var ball = $('.lb-ball', term);
    var live = true;
    // Where the dot sits: after the last typed character, or on a line's own mark.
    var spot = function (el, end) {
      var c = term.getBoundingClientRect();
      var r = el.getBoundingClientRect();
      if (end) {
        var range = document.createRange();
        range.selectNodeContents(el);
        var all = range.getClientRects();
        if (all.length) r = all[all.length - 1];
      }
      return { x: (end ? r.right + 8 : r.left) - c.left, y: r.top - c.top + (r.height - ball.offsetHeight) / 2 };
    };
    // The panel keeps its height while the command is short.
    cmd.parentNode.style.minHeight = cmd.parentNode.offsetHeight + 'px';
    var reset = function () {
      cmd.textContent = '\u00a0';
      gsap.set(lines, { autoAlpha: 0, y: 0 });
      gsap.set(ball, { autoAlpha: 0 });
    };
    var run = function () {
      reset();
      var t = gsap.timeline({ onComplete: function () { gsap.delayedCall(6, again); } });
      var o = { n: 0 };
      var from = spot(cmd, true);
      gsap.set(ball, { x: from.x, y: from.y, scale: 1, transformOrigin: '50% 100%', autoAlpha: B.lite ? 0 : 1 });
      t.to(ball, { opacity: 0, duration: 0.01, repeat: 3, yoyo: true, repeatDelay: 0.2 })
        .to(o, { n: text.length, duration: B.lite ? 0.5 : 1.3, ease: 'none', onUpdate: function () {
          cmd.textContent = text.slice(0, Math.max(1, Math.round(o.n)));
          var p = spot(cmd, true);
          gsap.set(ball, { x: p.x, y: p.y });
        } })
        .to({}, { duration: 0.25 });
      lines.forEach(function (l, i) {
        var m = $('.lb-mark', l);
        var s = $('.lb-line__s', l);
        gsap.set([m, s], { autoAlpha: 0 });
        t.to(l, { autoAlpha: 1, duration: 0.2 })
          .to(ball, { x: function () { return spot(m).x; }, duration: i ? 0.26 : 0.6, ease: 'power1.inOut' }, '<')
          .to(ball, { y: function () { return spot(m).y; }, duration: i ? 0.26 : 0.6, ease: i ? 'power2.in' : 'power1.in' }, '<')
          .to(ball, { scaleX: 1.4, scaleY: 0.6, duration: 0.06 })
          .set(m, { autoAlpha: 1 })
          .to(ball, { scaleX: 1, scaleY: 1, duration: 0.14, ease: 'back.out(3)' })
          .fromTo(s, { autoAlpha: 0, x: 26 }, { autoAlpha: 1, x: 0, duration: 0.35, ease: 'back.out(2)' }, '<')
          .to({}, { duration: 0.16 });
      });
      t.set(ball, { autoAlpha: 0 });
    };
    var again = function () {
      if (!live || document.hidden) { gsap.delayedCall(2, again); return; }
      gsap.to(lines, { autoAlpha: 0, duration: 0.35, stagger: 0.04, onComplete: run });
    };
    reset();
    gsap.delayedCall(1.5, run);
    if (ST) ST.create({ trigger: term, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
  }

  if (!ST) return;
  B.part(title);

  /* 3. Help: three columns rise in, each under its own rule */
  var help = $('.lb-help');
  if (help) B.near(help, function () {
    gsap.from(help.children, { y: 80, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.1, scrollTrigger: { trigger: help, start: 'top 86%', once: true } });
  });

  /* 4. Four rules: the dot falls through the gates with the scroll, closing each one behind it */
  var gates = $('.lb-gates');
  if (gates) B.near(gates, function () {
    var rules = $$('.lb-rule', gates);
    rules.forEach(function (r) {
      gsap.from(B.split($('h3', r)), { yPercent: 110, duration: 1, ease: 'expo.out', stagger: 0.04, scrollTrigger: { trigger: r, start: 'top 90%', once: true } });
      gsap.from($('p', r), { y: 30, opacity: 0, duration: 1, ease: 'expo.out', delay: 0.15, scrollTrigger: { trigger: r, start: 'top 90%', once: true } });
    });
    if (B.lite) return;
    var drop = $('.lb-gates__ball', gates);
    var mid = function (g) { var a = gates.getBoundingClientRect(); var b = g.getBoundingClientRect(); return b.top - a.top + (b.height - drop.offsetHeight) / 2; };
    var last = rules.length - 1;
    gsap.fromTo(drop, { y: function () { return -drop.offsetHeight * 2; } }, {
      y: function () { return mid($('.lb-gate', rules[last])); }, ease: 'none',
      scrollTrigger: {
        trigger: gates, start: 'top 72%', end: 'bottom 74%', scrub: 0.4, invalidateOnRefresh: true
      },
      onUpdate: function () {
        var y = parseFloat(gsap.getProperty(drop, 'y'));
        rules.forEach(function (r, i) {
          var m = mid($('.lb-gate', r));
          r.classList.toggle('is-on', i === last ? y >= m - 2 : y > m + drop.offsetHeight * 0.7);
        });
        gsap.set(drop, { opacity: rules[last].classList.contains('is-on') ? 0 : 1 });
      }
    });
  });
})();
