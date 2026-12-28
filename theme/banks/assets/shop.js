/* Shop choreography. Every start state is set here, so the page reads in full without JS:
   the key, its status and the update notice are all in the HTML in their final state. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  if (!gsap || B.reduce) return;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* 1. Opening: the headline rises, the licence comes up, and its key is issued */
  var title = $('.sh-title');
  var key = $('.sh-key');
  var tl = B.heroIn(title);
  tl.from('.sh-hero .p-lede, .sh-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from(key, { yPercent: 104, duration: 1.2, ease: 'expo.out', clearProps: 'transform' }, 0.4);

  if (key) {
    var segs = $$('.sh-seg', key);
    var words = segs.map(function (s) { return s.textContent; });
    var gaps = $$('.sh-key__code i', key);
    var state = $('.sh-key__t', key);
    var lamp = $('.sh-lamp', key);
    var notice = $('.sh-notice', key);
    var ball = $('.sh-ball', key);
    var done = state.textContent;
    var live = true;
    var run = null;
    var chars = 'ABCDEFGHJKLPRSTUVXYZ2345679';
    var noise = function (n) { var o = ''; for (var i = 0; i < n; i++) o += chars[Math.floor(Math.random() * chars.length)]; return o; };
    var rect = function (el) { var c = key.getBoundingClientRect(); var r = el.getBoundingClientRect(); return { l: r.left - c.left, r: r.right - c.left, t: r.top - c.top, m: r.top - c.top + r.height / 2, w: r.width }; };
    // Every part keeps the width its real letters need while it shuffles.
    var fit = function () {
      segs.forEach(function (s, i) { s.textContent = words[i]; s.style.width = ''; });
      segs.map(function (s) { return s.offsetWidth; }).forEach(function (w, i) { segs[i].style.width = w + 'px'; segs[i].style.whiteSpace = 'nowrap'; });
    };
    // The light coming on lights up the wall, in a new colour for every key.
    var hero = $('.sh-hero');
    var wall = B.wall(hero, [hero.querySelector('.b-wrap')]);
    var LIGHTS = ['coral', 'sky', 'signal', 'lilac'];
    var lit = 0;
    var blank = function () {
      fit();
      key.classList.add('is-pending');
      state.textContent = 'Issuing your key';
      segs.forEach(function (s, i) { s.textContent = noise(words[i].length); });
      gsap.set(segs, { opacity: 0.62 });
      gsap.set(notice, { autoAlpha: 0 });
    };
    var issue = function () {
      blank();
      var t = run = gsap.timeline({ onComplete: function () { gsap.delayedCall(7, again); } });
      var size = ball.offsetWidth;
      // The dot hops from part to part. While it is in the air the next part shuffles; it lands, and the part is set.
      t.set(ball, { autoAlpha: B.lite ? 0 : 1, x: -size * 2, y: function () { return rect(segs[0]).t - size; }, transformOrigin: '50% 100%' });
      segs.forEach(function (s, i) {
        var o = { n: 0 };
        var time = i ? 0.6 : 0.75;
        t.add('hop' + i)
          .to(ball, { x: function () { var r = rect(s); return r.l + r.w / 2 - size / 2; }, duration: time, ease: 'none' }, 'hop' + i)
          .to(ball, { y: function () { return Math.min(rect(s).t, rect(segs[Math.max(0, i - 1)]).t) - size * 3.2; }, duration: time * 0.45, ease: 'power2.out' }, 'hop' + i)
          .to(ball, { y: function () { return rect(s).t - size * 0.9; }, duration: time * 0.55, ease: 'power2.in' }, '>')
          .to(o, { n: 1, duration: time, ease: 'none', onUpdate: function () { if (o.n < 1) s.textContent = noise(words[i].length); } }, 'hop' + i)
          .add(function () { s.textContent = words[i]; })
          .to(ball, { scaleX: 1.4, scaleY: 0.6, duration: 0.06 })
          .fromTo(s, { opacity: 1, y: 14 }, { opacity: 1, y: 0, duration: 0.45, ease: 'back.out(3)', immediateRender: false }, '<')
          .to(ball, { scaleX: 1, scaleY: 1, duration: 0.12 }, '>-0.36');
        if (gaps[i]) t.fromTo(gaps[i], { scale: 0 }, { scale: 1, duration: 0.4, ease: 'back.out(3)' }, '<');
      });
      // Then up to the light, which comes on.
      t.to(ball, { x: function () { var r = rect(lamp); return r.l + r.w / 2 - size / 2; }, y: function () { return rect(lamp).m - size / 2; }, scale: function () { return lamp.offsetWidth / size; }, transformOrigin: '50% 50%', duration: 0.6, ease: 'power3.inOut' })
        .add(function () {
          key.classList.remove('is-pending');
          state.textContent = done;
          var l = lamp.getBoundingClientRect();
          wall({ name: LIGHTS[lit++ % LIGHTS.length], deep: false }, l.left + l.width / 2, l.top);
        })
        .set(ball, { autoAlpha: 0 })
        .fromTo(lamp, { scale: 1.7 }, { scale: 1, duration: 0.5, ease: 'back.out(3)', immediateRender: false })
        .fromTo(notice, { autoAlpha: 0, y: 22 }, { autoAlpha: 1, y: 0, duration: 0.6, ease: 'expo.out' }, '<0.1');
    };
    var again = function () { if (!live || document.hidden) gsap.delayedCall(2, again); else issue(); };
    blank();
    gsap.delayedCall(1.5, issue);
    // The visitor's own address: a fresh key, active on it.
    var form = $('.sh-try', key);
    form.hidden = false;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var host = $('input', form).value.trim().toLowerCase().replace(/^[a-z]+:\/\//, '').replace(/^www\./, '').replace(/[\/?#].*$/, '').replace(/[^a-z0-9.-]/g, '');
      if (!host) { $('input', form).focus(); return; }
      done = 'Active on ' + (host.indexOf('.') < 0 ? host + '.ng' : host);
      for (var i = 1; i < words.length; i++) words[i] = noise(4);
      if (run) run.kill();
      gsap.killTweensOf(again);
      gsap.set(ball, { scale: 1 });
      issue();
    });
    if (ST) ST.create({ trigger: key, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
  }

  if (!ST) return;
  B.part(title);

  /* 2. The shelf: each block slides up onto it, and the engine plays its own small story */
  $$('.sh-product, .sh-custom').forEach(function (p) {
    B.near(p, function () {
      gsap.from(p, { y: 140, rotation: 2.5, transformOrigin: '0% 100%', duration: 1.2, ease: 'expo.out', clearProps: 'transform', scrollTrigger: { trigger: p, start: 'top 94%', once: true } });
      gsap.from(p.querySelectorAll('.sh-product__feats li'), { scale: 0, duration: 0.6, ease: 'back.out(1.8)', stagger: 0.06, delay: 0.25, scrollTrigger: { trigger: p, start: 'top 62%', once: true } });
    });
  });
  var art = $('.sh-art');
  if (art) B.near(art, function () {
    var n = $('.sh-art__lead b', art);
    var o = { v: 0 };
    gsap.timeline({ scrollTrigger: { trigger: art, start: 'top 72%', once: true } })
      .from(art.children, { y: 40, scale: 0.8, opacity: 0, duration: 0.6, ease: 'back.out(1.7)', stagger: 0.45 })
      .to(o, { v: 86, duration: 1.1, ease: 'power2.out', onUpdate: function () { n.textContent = Math.round(o.v); } }, '-=0.35');
  });

  /* The booking week fills up, slot by slot */
  var week = $('.sh-week');
  if (week) B.near(week, function () {
    gsap.from($$('.is-on', week), { scale: 0, duration: 0.6, ease: 'back.out(1.8)', stagger: { each: 0.08, from: 'random' }, scrollTrigger: { trigger: week, start: 'top 86%', once: true } });
  });

  /* 3. What is included: each line rises from its rule, its drawing pops in beside it */
  $$('.sh-incl__item').forEach(function (it) {
    B.near(it, function () {
      gsap.from(B.split($('h3', it)), { yPercent: 110, duration: 1.1, ease: 'expo.out', stagger: 0.05, scrollTrigger: { trigger: it, start: 'top 90%', once: true } });
      gsap.from($('svg', it), { scale: 0, rotation: -40, transformOrigin: '50% 50%', duration: 0.9, ease: 'back.out(1.8)', delay: 0.15, scrollTrigger: { trigger: it, start: 'top 90%', once: true } });
      gsap.from($('p', it), { y: 30, opacity: 0, duration: 1, ease: 'expo.out', delay: 0.2, scrollTrigger: { trigger: it, start: 'top 90%', once: true } });
    });
  });
})();
