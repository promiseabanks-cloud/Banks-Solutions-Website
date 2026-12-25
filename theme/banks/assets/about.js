/* About choreography. Every start state is set here, so the page reads in full without JS:
   the routes are drawn, every word is lit and the four habits simply follow each other. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  if (!gsap || B.reduce) return;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* 1. Opening: the headline rises, the world comes up, and the dot flies out from Lagos to every
     client country in turn, drawing the route as it goes. On a phone the map follows the dot. */
  var title = $('.ab-title');
  var tl = B.heroIn(title);
  tl.from('.ab-hero .p-lede, .ab-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from('.ab-map__land', { y: 120, opacity: 0, duration: 1.3, ease: 'expo.out' }, 0.3)
    .from('.ab-home, .ab-home__label', { opacity: 0, duration: 0.6 }, 0.9);

  var svg = $('.ab-map__svg');
  var dot = $('.ab-dot');
  if (svg && dot) {
    var home = { x: +dot.getAttribute('cx'), y: +dot.getAttribute('cy') };
    var routes = $$('.ab-route').map(function (r) {
      var arc = $('.ab-route__arc', r);
      return { arc: arc, len: arc.getTotalLength(), pin: $('.ab-route__pin', r), label: $('.ab-route__label', r) };
    });
    var live = true;
    var pan = window.matchMedia('(max-width: 767px)').matches ? gsap.quickTo(svg, 'x', { duration: 0.9, ease: 'power3.out' }) : null;
    var look = function (x) {
      if (!pan) return;
      var w = svg.getBoundingClientRect().width;
      pan(-Math.max(0, Math.min(w - window.innerWidth, (x - 140) / 820 * w - window.innerWidth / 2)));
    };
    var put = function (r, p) {
      var at = r.arc.getPointAtLength(r.len * p);
      gsap.set(dot, { x: at.x - home.x, y: at.y - home.y });
      look(at.x);
    };
    if (pan) gsap.set(svg, { x: -((home.x - 140) / 820 * svg.getBoundingClientRect().width - window.innerWidth / 2) });
    routes.forEach(function (r) {
      r.arc.style.strokeDasharray = 1;
      gsap.set(r.arc, { strokeDashoffset: 1 });
      gsap.set(r.pin, { scale: 0, transformOrigin: '50% 50%' });
      gsap.set(r.label, { opacity: 0 });
    });
    gsap.set(dot, { transformOrigin: '50% 50%' });
    tl.from(dot, { scale: 0, duration: 0.8, ease: 'back.out(3)' }, 1);

    var trip = function (i, first) {
      var r = routes[i];
      var o = { p: 0 };
      var t = gsap.timeline();
      // The first tour is quick, so every country is named within a few seconds.
      var far = Math.min(1.5, 0.75 + r.len / 700) * (first ? 0.6 : 1);
      t.to(o, { p: 1, duration: far, ease: 'power2.inOut', onUpdate: function () { put(r, o.p); if (first) r.arc.style.strokeDashoffset = 1 - o.p; } });
      if (first) t.to(r.pin, { scale: 1, duration: 0.5, ease: 'back.out(3)' }, '-=0.1').fromTo(r.label, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.5, ease: 'expo.out' }, '<');
      t.fromTo(dot, { scale: 1.5 }, { scale: 1, duration: 0.5, ease: 'back.out(3)', immediateRender: false }, '<')
        .to(o, { p: 0, duration: far * 0.6, ease: 'power2.inOut', onUpdate: function () { put(r, o.p); } }, first ? '-=0.25' : '+=0.15');
      return t;
    };
    if (B.lite) {
      routes.forEach(function (r) { r.arc.style.strokeDashoffset = 0; gsap.set(r.pin, { scale: 1 }); gsap.set(r.label, { opacity: 1 }); });
    } else {
      var n = 0;
      var fly = function () {
        if (!live || document.hidden) { gsap.delayedCall(1, fly); return; }
        var i = n % routes.length;
        trip(i, n < routes.length).eventCallback('onComplete', function () { gsap.delayedCall(n <= routes.length ? 0.05 : 0.9, fly); });
        n++;
      };
      gsap.delayedCall(1.7, fly);
      if (ST) ST.create({ trigger: svg, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
    }
  }

  if (!ST) return;
  B.part(title);

  /* 2. The figures come up from below as they count */
  var nums = $('.ab-numbers__grid');
  if (nums) B.near(nums, function () {
    gsap.from($$('.ab-num', nums), { y: 130, opacity: 0, duration: 1.2, ease: 'expo.out', stagger: 0.09, scrollTrigger: { trigger: nums, start: 'top 92%', once: true } });
  });

  /* 4. How we work: each colour slides over the last, which sinks back as it goes */
  var ways = $$('.ab-way');
  ways.forEach(function (w, i) {
    B.near(w, function () {
      gsap.from(B.split($('h3', w), 'lines'), { yPercent: 105, duration: 1.2, ease: 'expo.out', stagger: 0.09, scrollTrigger: { trigger: w, start: 'top 55%', once: true } });
      gsap.from($('p', w), { y: 50, opacity: 0, duration: 1.1, ease: 'expo.out', delay: 0.2, scrollTrigger: { trigger: w, start: 'top 55%', once: true } });
      if (!ways[i + 1] || B.lite) return;
      gsap.to($('.ab-way__in', w), { scale: 0.86, yPercent: -9, transformOrigin: '50% 0%', ease: 'none', scrollTrigger: { trigger: ways[i + 1], start: 'top bottom', end: 'top top', scrub: true } });
    });
  });

  /* Each habit's drawing plays over and over while it is on screen */
  var q = function (w, sel) { return $$(sel, w); };
  var draw = function (t, els, at, gap) { return t.fromTo(els, { strokeDasharray: 1, strokeDashoffset: 1 }, { strokeDashoffset: 0, duration: 0.45, ease: 'power2.out', stagger: gap || 0.2, immediateRender: false }, at); };
  var plays = [
    // The magnifier goes over the list and settles on the one thing that is stuck
    function (t, w) {
      t.fromTo(q(w, '.ab-draw__row'), { x: 340, opacity: 0 }, { x: 0, opacity: 1, duration: 0.9, ease: 'expo.out', stagger: 0.07 }, 0)
        .fromTo(q(w, '.ab-draw__dot'), { scale: 0, transformOrigin: '50% 50%' }, { scale: 0.4, duration: 0.4, ease: 'back.out(3)' }, 0.8)
        .fromTo(q(w, '.ab-draw__lens'), { x: 130, y: -130, opacity: 0 }, { x: 100, y: -150, opacity: 1, duration: 0.5, ease: 'expo.out' }, 0.7)
        .to(q(w, '.ab-draw__lens'), { x: -130, y: -70, duration: 0.9, ease: 'power2.inOut' })
        .to(q(w, '.ab-draw__lens'), { x: 70, y: 90, duration: 0.9, ease: 'power2.inOut' })
        .to(q(w, '.ab-draw__lens'), { x: 0, y: 0, duration: 0.7, ease: 'back.out(1.6)' })
        .to(q(w, '.ab-draw__dot'), { scale: 1, duration: 0.6, ease: 'back.out(4)' }, '-=0.25');
    },
    // What is in gets its tick, what is not worth building is crossed out, and the price drops in
    function (t, w) {
      gsap.set(q(w, '.ab-draw__tick, .ab-draw__cut'), { strokeDasharray: 1, strokeDashoffset: 1 });
      t.fromTo(w.querySelector('.ab-draw'), { yPercent: 40, rotation: 6, opacity: 0 }, { yPercent: 0, rotation: 0, opacity: 1, duration: 1, ease: 'expo.out' }, 0);
      draw(t, q(w, '.ab-draw__tick'), 0.7, 0.35);
      draw(t, q(w, '.ab-draw__cut'), 1.6);
      t.fromTo(q(w, '.ab-draw__price'), { scaleX: 0, transformOrigin: '0% 50%' }, { scaleX: 1, duration: 0.7, ease: 'expo.out' }, 2.1)
        .fromTo(q(w, '.ab-draw__dot'), { y: -420, opacity: 0 }, { y: 0, opacity: 1, duration: 0.9, ease: 'bounce.out' }, 2.4);
    },
    // The page goes up block by block as the dot moves along
    function (t, w) {
      var dot = q(w, '.ab-draw__dot');
      t.fromTo(q(w, '.ab-draw__done'), { strokeDasharray: 1, strokeDashoffset: 1 }, { strokeDashoffset: 1, duration: 0.01 }, 0)
        .fromTo(dot, { x: -460 }, { x: -460, duration: 0.01 }, 0);
      q(w, '.ab-draw__block').forEach(function (b, i) {
        var at = 0.5 + i * 0.75;
        t.to(dot, { x: -460 + 115 * (i + 1), duration: 0.55, ease: 'power2.inOut' }, at)
          .to(q(w, '.ab-draw__done'), { strokeDashoffset: 1 - (i + 1) / 4, duration: 0.55, ease: 'power2.inOut' }, at)
          .fromTo(b, { scale: 0, transformOrigin: '50% 100%' }, { scale: 1, duration: 0.6, ease: 'back.out(1.5)' }, at + 0.2);
      });
    },
    // The dot goes from piece to piece and ticks each one
    function (t, w) {
      var ticks = q(w, '.ab-draw__tick');
      gsap.set(ticks, { strokeDasharray: 1, strokeDashoffset: 1 });
      t.fromTo(q(w, '.ab-draw__tile'), { scale: 0, transformOrigin: '50% 50%' }, { scale: 1, duration: 0.6, ease: 'back.out(1.6)', stagger: 0.04 }, 0)
        .fromTo(q(w, '.ab-draw__dot'), { x: -304, y: -296, scale: 0, transformOrigin: '50% 50%' }, { scale: 1, duration: 0.4, ease: 'back.out(3)' }, 0.5);
      for (var i = 1; i < 9; i++) {
        var at = 0.6 + i * 0.32;
        t.to(q(w, '.ab-draw__dot'), { x: -304 + (i % 3) * 152, y: -296 + Math.floor(i / 3) * 148, duration: 0.3, ease: 'power2.inOut' }, at);
        draw(t, ticks[i - 1], at + 0.12);
      }
    }
  ];
  ways.forEach(function (w, i) {
    if (!plays[i]) return;
    B.near(w, function () {
      var t = gsap.timeline({ paused: true, repeat: -1, repeatDelay: 2.6 });
      plays[i](t, w);
      t.progress(0).pause();
      ST.create({ trigger: w, start: 'top 55%', end: 'bottom top', onToggle: function (self) { t[self.isActive ? 'play' : 'pause'](); } });
    });
  });

  /* 5. The founder's block opens like a shutter, and the dot drops in beside the initials */
  var por = $('.ab-portrait');
  if (por) B.near(por, function () {
    var t = gsap.timeline({ scrollTrigger: { trigger: por, start: 'top 80%', once: true } });
    t.from(por, { clipPath: 'inset(100% 0% 0% 0% round 36px)', duration: 1.2, ease: 'expo.inOut', clearProps: 'clipPath' });
    var d = $('.ab-portrait__mark i', por);
    if (d) t.from(d, { y: function () { return -por.offsetHeight; }, duration: 0.8, ease: 'bounce.out' }, 0.8);
    gsap.from('.ab-founder__role, .ab-founder__text, .ab-founder__links > *', { y: 36, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: { trigger: '.ab-founder__copy', start: 'top 82%', once: true } });
  });

  /* 6. Facts: each line arrives as you reach it */
  $$('.ab-fact').forEach(function (f) {
    B.near(f, function () { gsap.from(f.children, { y: 40, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.07, scrollTrigger: { trigger: f, start: 'top 94%', once: true } }); });
  });
})();
