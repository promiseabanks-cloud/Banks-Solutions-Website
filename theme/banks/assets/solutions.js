/* Solutions hub choreography. Every start state is set here, so the page reads in full without JS. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  if (!gsap || B.reduce) return;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* 1. Opening: the headline rises, the full stop drops in, and the six panels come up like a chart */
  var reel = $('.sl-reel');
  var row = $('.sl-reel__row');
  var slabs = $$('.sl-slab');
  var tl = B.heroIn($('.sl-hero__title'));
  tl.from('.sl-hero .p-lede, .sl-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from(slabs, { yPercent: 104, duration: 1.1, ease: 'expo.out', stagger: 0.07, clearProps: 'transform' }, 0.35);

  /* Each solution plays a short scene of itself working when its panel opens */
  var scenes = {
    site: function (el, t) {
      t.from($$('.sl-scr__h', el), { y: 26, opacity: 0, duration: 0.7, ease: 'expo.out' })
        .from($$('.sl-scr__pill', el), { scale: 0.5, opacity: 0, duration: 0.6, ease: 'back.out(2)' }, 0.25)
        .from($$('.sl-scr__tiles span', el), { y: 30, scaleY: 0, transformOrigin: '50% 100%', duration: 0.8, ease: 'expo.out', stagger: 0.08 }, 0.3)
        .from($$('.sl-scr__toast', el), { x: 70, rotation: 8, opacity: 0, duration: 0.9, ease: 'expo.out' }, 1);
    },
    portal: function (el, t) {
      var n = $('[data-reel-count]', el);
      var o = { v: 0 };
      t.from($$('.sl-scr__meter span', el), { scaleX: 0, duration: 1.5, ease: 'power3.inOut' }, 0)
        .to(o, { v: 68, duration: 1.5, ease: 'power3.inOut', onUpdate: function () { if (n) n.textContent = Math.round(o.v); } }, 0)
        .from($$('.sl-scr__steps li', el), { x: 26, opacity: 0, duration: 0.6, ease: 'expo.out', stagger: 0.14 }, 0.3);
    },
    flow: function (el, t) {
      var nodes = $$('.sl-scr__node', el);
      t.from(nodes[0], { y: 24, scale: 0.9, opacity: 0, duration: 0.6, ease: 'back.out(1.6)' });
      $$('.sl-scr__link', el).forEach(function (l, k) {
        t.from(l, { scaleY: 0, duration: 0.35, ease: 'power2.inOut' }, '+=0.15')
          .from(nodes[k + 1], { y: 24, scale: 0.9, opacity: 0, duration: 0.6, ease: 'back.out(1.6)' }, '-=0.05');
      });
    },
    chat: function (el, t) {
      $$('.sl-scr__msg', el).forEach(function (m, k) {
        t.from(m, { y: 18, scale: 0.7, opacity: 0, duration: 0.5, ease: 'back.out(1.8)', transformOrigin: m.classList.contains('sl-scr__msg--in') ? '100% 100%' : '0% 100%' }, k ? '+=0.35' : 0);
      });
      t.to($$('.sl-scr__typing span', el), { y: -6, duration: 0.25, yoyo: true, repeat: 5, ease: 'sine.inOut', stagger: 0.1 });
    },
    care: function (el, t) {
      t.from($$('.sl-scr__stat', el), { scale: 0.8, opacity: 0, duration: 0.6, ease: 'back.out(1.6)', stagger: 0.09 })
        .from($$('.sl-scr__uptime span', el), { scaleY: 0, duration: 0.5, ease: 'expo.out', stagger: 0.022 }, 0.3);
    },
    search: function (el, t) {
      var qy = $('.sl-scr__query', el);
      var text = qy.getAttribute('data-text') || qy.textContent;
      qy.setAttribute('data-text', text);
      var o = { n: 0 };
      t.to(o, { n: text.length, duration: 1.1, ease: 'none', onUpdate: function () { qy.textContent = text.slice(0, Math.round(o.n)); } })
        .from($$('.sl-scr__answer', el), { y: 30, opacity: 0, duration: 0.8, ease: 'expo.out' }, '+=0.15')
        .from($$('.sl-scr__answer mark', el), { scale: 0.7, display: 'inline-block', duration: 0.6, ease: 'back.out(3)' }, '-=0.3')
        .from($$('.sl-scr__src', el), { scale: 0.5, opacity: 0, duration: 0.5, ease: 'back.out(2)' }, '-=0.35');
    }
  };

  if (reel && slabs.length) {
    var ball = $('.sl-reel__ball');
    var HOLD = 4.6;
    var cur = 0;
    var clock = { p: 0 };
    var timer = null;
    var running = [];
    var tall = function () { return window.innerWidth < 900; };
    var size = ball.offsetWidth || 30;
    var hop = { y: 0 };

    // The dot sits on the open panel's top edge (its right side on narrow screens), as far along as the time gone.
    var place = function () {
      var s = slabs[cur];
      if (tall()) gsap.set(ball, { x: row.clientWidth - size - 20, y: s.offsetTop + (s.offsetHeight - size) * clock.p });
      else gsap.set(ball, { x: s.offsetLeft + (s.offsetWidth - (cur === slabs.length - 1 ? size : 0)) * clock.p, y: -size - 3 - hop.y, rotation: 0 });
    };
    var play = function (k) {
      var scr = $('.sl-scr', slabs[k]);
      var fn = scenes[scr.className.match(/sl-scr--(\w+)/)[1]];
      if (running[k]) running[k].progress(1).kill();
      running[k] = gsap.timeline({ delay: 0.45 });
      running[k].from($$('.sl-slab__line', slabs[k]), { y: 30, opacity: 0, duration: 0.8, ease: 'expo.out' }, 0);
      var inner = gsap.timeline();
      fn(scr, inner);
      running[k].add(inner, 0.05);
    };
    var go = function (k) {
      var from = cur;
      cur = k;
      slabs.forEach(function (s, i) { s.classList.toggle('is-on', i === k); });
      if (k !== from) play(k);
      if (timer) timer.kill();
      clock.p = 0;
      timer = gsap.to(clock, { p: 1, duration: HOLD, ease: 'none', onComplete: function () { go((k + 1) % slabs.length); } });
      if (!live) timer.pause();
      // Back to the first panel, or to one that was clicked: the dot jumps there in an arc.
      if (k !== from + 1 && k !== from && !B.lite && !tall()) {
        var x0 = gsap.getProperty(ball, 'x');
        var leap = { t: 0 };
        jumping = true;
        gsap.to(leap, { t: 1, duration: 0.8, ease: 'power1.inOut', onUpdate: function () {
          var to = slabs[cur].offsetLeft + slabs[cur].offsetWidth * clock.p;
          gsap.set(ball, { x: x0 + (to - x0) * leap.t, y: -size - 3 - Math.sin(leap.t * Math.PI) * 120 });
        }, onComplete: function () { jumping = false; } });
      }
    };
    var live = true;
    var jumping = false;
    slabs.forEach(function (s, i) { $('.sl-slab__tab', s).addEventListener('click', function () { if (i !== cur) go(i); }); });
    row.addEventListener('mouseenter', function () { if (timer) timer.timeScale(0.35); });
    row.addEventListener('mouseleave', function () { if (timer) timer.timeScale(1); });
    if (ST) ST.create({ trigger: reel, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; if (timer) timer[live ? 'resume' : 'pause'](); } });
    tl.add(function () {
      play(0);
      go(0);
      if (B.lite) return;
      gsap.ticker.add(function () { if (live && !jumping) place(); });
      gsap.fromTo(ball, { opacity: 0, scale: 0 }, { opacity: 1, scale: 1, duration: 0.5, ease: 'back.out(2)' });
    }, 1.15);
  }

  if (!ST) return;
  var once = function (trigger, start) { return { trigger: trigger, start: start || 'top 82%', once: true }; };

  /* Leaving the opening: the lines of the headline part ways */
  if (!B.lite) {
    $$('.sl-hero__title .b-split-line').forEach(function (l, i) {
      gsap.to(l.parentNode, { x: function () { return (i % 2 ? 1 : -1) * window.innerWidth * 0.07; }, ease: 'none', scrollTrigger: { trigger: '.sl-hero', start: 'top top', end: 'bottom top', scrub: true } });
    });
  }

  /* 2. Start where it hurts: words rise in, and the row at the middle of the screen floods with colour */
  $$('.sl-row').forEach(function (r) {
    B.near(r, function () {
      gsap.timeline({ scrollTrigger: once(r, 'top 90%') })
        .from(B.split($('.sl-row__pain', r)), { yPercent: 110, duration: 0.95, ease: 'expo.out', stagger: 0.025 })
        .from($('.sl-row__fix', r), { x: 40, opacity: 0, duration: 0.9, ease: 'expo.out' }, 0.3);
      ST.create({ trigger: r, start: 'top 55%', end: 'bottom 55%', toggleClass: 'is-on' });
    });
  });

  /* 3. The six in depth: each slab sinks back as the next slides over it, and its list fills in */
  var cards = $$('.sl-card');
  cards.forEach(function (card, i) {
    B.near(card, function () {
      gsap.from(B.split($('.sl-card__title', card)), { yPercent: 110, duration: 1.2, ease: 'expo.out', stagger: 0.06, scrollTrigger: once(card, 'top 70%') });
      gsap.from($$('.sl-card__main > *', card), { y: 34, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.07, scrollTrigger: once($('.sl-card__main', card), 'top 92%') });
      gsap.from($$('.sl-card__items li', card), { x: 90, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.06, scrollTrigger: once($('.sl-card__items', card), 'top 92%') });
      if (cards[i + 1] && !B.lite && window.innerWidth >= 1000) gsap.fromTo($('.sl-card__in', card), { scale: 1, opacity: 1 }, { scale: 0.93, opacity: 0.3, transformOrigin: '50% 20%', ease: 'none', immediateRender: false, scrollTrigger: { trigger: cards[i + 1], start: 'top 90%', end: 'top top', scrub: true } });
    });
  });

  /* 4. Prices: rows rise in turn (scenes.js counts the naira figures up) */
  B.near($('.sl-table'), function (t) {
    gsap.from($$('tbody tr', t), { y: 40, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: once(t, 'top 85%') });
  });

  /* 5. Any field: the two lines of words slide past each other as the section passes */
  B.near($('.sl-fields'), function (fields) {
    var rows = $$('.sl-fields__row', fields);
    var span = function () { return { trigger: fields, start: 'top bottom', end: 'bottom top', scrub: true, invalidateOnRefresh: true }; };
    var far = function (r) { return function () { return -(r.scrollWidth - window.innerWidth * 0.6); }; };
    gsap.fromTo(rows[0], { x: function () { return window.innerWidth * 0.04; } }, { x: far(rows[0]), ease: 'none', scrollTrigger: span() });
    gsap.fromTo(rows[1], { x: far(rows[1]) }, { x: function () { return window.innerWidth * 0.04; }, ease: 'none', scrollTrigger: span() });
  });
})();
