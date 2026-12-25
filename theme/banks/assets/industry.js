/* One industry or city page. Without JS (or with reduced motion) every note, line and drawing shows
   as it is. Motion: the drawing puts itself together, the feed handles its jobs one at a time and
   starts again, the line you are reading is lit. Device screens are handled by devices.js. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  if (!gsap || B.reduce) return;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* 1. Opening: the headline rises, the drawing builds itself, the feed gets to work */
  var title = $('.in-hero .p-title');
  var tl = B.heroIn(title);
  tl.from('.in-hero .p-crumbs, .in-hero .p-lede, .in-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35);

  var fd = $('.fd');
  if (fd) {
    var o = function (el) { return el.getAttribute('data-o'); };
    var dot = $('.fd-dot', fd);
    tl.from($$('.fd-rise', fd), { y: 240, duration: 1.1, ease: 'expo.out', stagger: 0.1 }, 0.4)
      .from($$('.fd-grow', fd), { scaleY: 0, transformOrigin: '50% 100%', duration: 0.9, ease: 'expo.out', stagger: 0.08 }, 0.65)
      .from($$('.fd-drop', fd), { y: -120, opacity: 0, duration: 0.7, ease: 'bounce.out', stagger: 0.12 }, 1);
    var pulse = $('.fd-pulse', fd);
    var stem = $('.fd-stem', fd);
    var bus = $('.fd-drive', fd);
    if (pulse) {
      // Health: the dot runs along the heartbeat, drawing it.
      var len = pulse.getTotalLength();
      var end = { x: parseFloat(dot.getAttribute('cx')), y: parseFloat(dot.getAttribute('cy')) };
      var beat = { p: 0 };
      var draw = function () {
        var pt = pulse.getPointAtLength(len * beat.p);
        pulse.style.strokeDashoffset = 1 - beat.p;
        gsap.set(dot, { x: pt.x - end.x, y: pt.y - end.y });
      };
      pulse.style.strokeDasharray = 1;
      draw();
      var run = gsap.fromTo(beat, { p: 0 }, { p: 1, duration: 2, ease: 'power1.inOut', onUpdate: draw, repeat: B.lite ? 0 : -1, repeatDelay: 3.4, immediateRender: false });
      tl.add(run, 0.9);
    } else if (stem) {
      // Non-profit: the shoot comes up, opens its leaves, and the sun rises.
      stem.style.strokeDasharray = 1;
      tl.fromTo(stem, { strokeDashoffset: 1 }, { strokeDashoffset: 0, duration: 0.9, ease: 'power2.out' }, 0.8);
      $$('.fd-leaf', fd).forEach(function (l, i) { tl.fromTo(l, { scale: 0, svgOrigin: o(l), rotation: i ? -40 : 40 }, { scale: 1, rotation: 0, duration: 1.1, ease: 'back.out(1.6)' }, 1.3 + i * 0.18); });
      tl.from(dot, { y: 260, duration: 1.5, ease: 'expo.out' }, 1);
    } else if (bus) {
      // Lagos: the bus comes over the bridge and pulls up.
      tl.from(bus, { x: -760, duration: 1.7, ease: 'power3.out' }, 0.9).fromTo(bus, { skewX: -5 }, { skewX: 0, duration: 0.8, ease: 'elastic.out(1.4, 0.4)', svgOrigin: '240 188' }, 2.2);
    } else if (fd.classList.contains('fd--web-developer-ilorin')) {
      tl.from(dot, { y: 180, duration: 1.8, ease: 'power3.out' }, 0.9);
    } else {
      tl.from(dot, { y: -420, duration: 0.55, ease: 'power2.in' }, 1.35)
        .fromTo(dot, { scaleX: 1.35, scaleY: 0.65, transformOrigin: '50% 100%' }, { scaleX: 1, scaleY: 1, duration: 0.5, ease: 'elastic.out(1, 0.4)', immediateRender: false }, 1.9);
    }
    // Whatever hangs swings: hard when the dot lands on it, then gently for as long as it is on screen.
    $$('.fd-swing', fd).forEach(function (s) {
      var r = parseFloat(s.getAttribute('data-r'));
      gsap.set(s, { svgOrigin: o(s) });
      tl.to(s, { rotation: r, duration: 0.5, ease: 'power2.out' }, 1.88).to(s, { rotation: 0, duration: 2.2, ease: 'elastic.out(1.6, 0.32)' }, 2.38);
      if (!B.lite) gsap.fromTo(s, { rotation: 0 }, { keyframes: { rotation: [0, r * 0.45, 0, -r * 0.45, 0], easeEach: 'sine.inOut' }, duration: 6, repeat: -1, delay: 5, immediateRender: false });
    });
  }

  var feed = $('.in-feed');
  var notes = $$('.in-note', feed);
  if (notes.length) {
    var ball = $('.in-feed__ball', feed);
    var ticks = notes.map(function (n) { return $('.in-note__tick', n); });
    var live = true;
    var at = function (el) {
      var f = feed.getBoundingClientRect();
      var r = el.getBoundingClientRect();
      return { x: r.left - f.left + (r.width - ball.offsetWidth) / 2, y: r.top - f.top + (r.height - ball.offsetHeight) / 2 };
    };
    var clear = function () { notes.forEach(function (n) { n.classList.add('is-open'); }); gsap.set(notes, { opacity: 0 }); gsap.set(ball, { autoAlpha: 0 }); };
    var play = function () {
      var t = gsap.timeline({ onComplete: function () { gsap.delayedCall(4.5, again); } });
      clear();
      notes.forEach(function (n, i) {
        var open = 'n' + i;
        t.fromTo(n, { y: 70, scale: 0.92, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.6, ease: 'back.out(1.5)' }, '+=' + (i ? 0.45 : 0));
        if (!B.lite) {
          // The dot comes down from the job before (or from above the first), and leaves a tick behind.
          t.add(open).add(function () { var p = at(ticks[i]); if (!i) gsap.set(ball, { x: p.x, y: p.y - 260 }); gsap.set(ball, { autoAlpha: 1, transformOrigin: '50% 100%' }); }, open)
            .to(ball, { x: function () { return at(ticks[i]).x; }, duration: 0.4, ease: 'none' }, open + '+=0.02')
            .to(ball, { y: function () { return at(ticks[i]).y; }, duration: 0.4, ease: 'power2.in' }, open + '+=0.02')
            .to(ball, { scaleX: 1.3, scaleY: 0.7, duration: 0.07 })
            .to(ball, { scaleX: 1, scaleY: 1, duration: 0.2, ease: 'back.out(3)' });
        }
        t.add(function () { n.classList.remove('is-open'); });
      });
      t.to(ball, { scale: 0, duration: 0.3, ease: 'back.in(2)', transformOrigin: '50% 50%' }, '+=0.5').set(ball, { autoAlpha: 0, scale: 1 });
    };
    var again = function () {
      if (!live || document.hidden) { gsap.delayedCall(1.5, again); return; }
      gsap.to(notes, { y: -30, opacity: 0, duration: 0.4, ease: 'power2.in', stagger: 0.05, onComplete: play });
    };
    clear();
    gsap.delayedCall(1.3, play);
    tl.from('.in-feed__head, .in-feed__foot', { y: 24, opacity: 0, duration: 1 }, 0.6);
    if (ST) ST.create({ trigger: feed, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
  }

  if (!ST) return;
  B.part(title);

  /* 2. What gets in the way: the dot moves to the line you are reading, and it lights */
  var track = $('.in-pains__track');
  if (track) B.near(track, function () {
    var pains = $$('.in-pain', track);
    var mark = $('.in-pains__ball', track);
    pains.forEach(function (p, i) {
      gsap.from(p.children, { y: 50, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: { trigger: p, start: 'top 92%', once: true } });
      if (B.lite) return;
      var on = function () {
        pains.forEach(function (x, k) { x.classList.toggle('is-on', k === i); });
        gsap.to(mark, { y: p.offsetTop + (p.offsetHeight - mark.offsetHeight) / 2, duration: 0.7, ease: 'back.out(1.5)', overwrite: true });
      };
      if (!i) { p.classList.add('is-on'); gsap.set(mark, { y: p.offsetTop + (p.offsetHeight - mark.offsetHeight) / 2 }); }
      ST.create({ trigger: p, start: 'top 58%', end: 'bottom 58%', onEnter: on, onEnterBack: on });
    });
  });

  /* 4. Projects: the block slides up, the laptop and phone come together on it */
  $$('.in-proj').forEach(function (p) {
    B.near(p, function () {
      var once = { trigger: p, start: 'top 88%', once: true };
      gsap.from(p, { y: 130, rotation: 2, transformOrigin: '0% 100%', duration: 1.2, ease: 'expo.out', clearProps: 'transform', scrollTrigger: once });
      gsap.from($('.in-proj__laptop', p), { y: 140, duration: 1.3, ease: 'expo.out', delay: 0.15, scrollTrigger: once });
      gsap.from($('.in-proj__phone', p), { y: 220, rotation: 14, duration: 1.4, ease: 'expo.out', delay: 0.3, scrollTrigger: once });
    });
  });

  /* 5. Other fields: the words slide in from the side, one after another */
  var others = $('.in-others ul');
  if (others) B.near(others, function () {
    gsap.from(others.children, { x: 90, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.05, scrollTrigger: { trigger: others, start: 'top 90%', once: true } });
  });
})();
