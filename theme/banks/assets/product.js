/* Banks Labs product page choreography. Every start state is set here, so the page reads in full
   without JS: every step, capability and drawing is in the HTML. The capability index works
   without motion too (it is plain anchor links). */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* The capability index marks the area you are reading, with or without motion. With it, one dot
     rolls down the list to the area you are in. */
  var index = $('.lp-index');
  var links = $$('.lp-index a');
  if (links.length && 'IntersectionObserver' in window) {
    var row = $('ol', index);
    var dot = null;
    if (gsap && !B.reduce) {
      dot = document.createElement('span');
      dot.className = 'lp-index__ball';
      dot.setAttribute('aria-hidden', 'true');
      row.appendChild(dot);
      index.classList.add('has-ball');
    }
    var place = function (a, now) {
      if (!dot) return;
      var li = a.parentNode;
      gsap.to(dot, { y: li.offsetTop + (li.offsetHeight - 16) / 2, duration: now ? 0 : 0.7, ease: 'back.out(1.6)', overwrite: true });
    };
    var mark = function (id) {
      links.forEach(function (a) {
        if (a.getAttribute('href') !== '#' + id) { a.removeAttribute('aria-current'); return; }
        a.setAttribute('aria-current', 'true');
        if (row.scrollWidth > row.clientWidth) row.scrollTo({ left: a.parentNode.offsetLeft - 20, behavior: B.reduce ? 'auto' : 'smooth' });
        place(a);
      });
    };
    place(links[0], true);
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) mark(e.target.id); });
    }, { rootMargin: '-35% 0px -60% 0px' });
    $$('.lp-group').forEach(function (g) { io.observe(g); });
  }

  if (!gsap || B.reduce) return;

  /* 1. Opening: the headline rises, then the product comes up from below and gets to work */
  var title = $('.lp-hero .p-title');
  var lv = $('.lv');
  if (title && lv) {
    var tl = B.heroIn(title);
    tl.from('.lp-hero .p-crumbs, .lp-hero .p-lede, .lp-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
      .from('.lv-phone, .lv-paper', { yPercent: 70, rotation: 7, duration: 1.3, ease: 'expo.out', clearProps: 'transform' }, 0.45)
      .from('.lv-desk', { yPercent: 105, duration: 1.3, ease: 'expo.out', clearProps: 'transform' }, 0.55);
    B.part(title);

    var ball = $('.lv-ball', lv);
    var live = true;
    if (ST) ST.create({ trigger: lv, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
    // Plays now, then again after a rest for as long as the drawing is on screen.
    var loop = function (play, rest) {
      var again = function () { if (!live || document.hidden) gsap.delayedCall(2, again); else play(function () { gsap.delayedCall(rest, again); }, true); };
      gsap.delayedCall(1.5, function () { play(function () { if (!B.lite) gsap.delayedCall(rest, again); }, false); });
    };
    // Centre of an element, inside the drawing, for the dot to sit on.
    var at = function (el) {
      var r = el.getBoundingClientRect();
      var c = lv.getBoundingClientRect();
      return { x: r.left - c.left + (r.width - ball.offsetWidth) / 2, y: r.top - c.top + (r.height - ball.offsetHeight) / 2 };
    };
    // The dot drops onto an element from above, presses it, and is gone (or stays, for what it became).
    var press = function (t, el) {
      t.add(function () { var p = at(el); gsap.set(ball, { x: p.x, y: p.y - 190, scale: 1, autoAlpha: B.lite ? 0 : 1 }); })
        .to(ball, { y: function () { return at(el).y; }, duration: 0.42, ease: 'power2.in' })
        .to(ball, { scale: 0.62, duration: 0.09 })
        .to(el, { scale: 0.93, duration: 0.09 }, '<')
        .to([ball, el], { scale: 1, duration: 0.3, ease: 'back.out(3)' });
    };
    var count = function (t, el, from, to, pre, when, post) {
      var o = { v: from };
      t.to(o, { v: to, duration: 1.2, ease: 'power2.out', onUpdate: function () { el.textContent = pre + Math.round(o.v).toLocaleString('en-NG') + (post || ''); } }, when);
    };

    if (lv.classList.contains('lv--pd')) {
      // Project Desk: the client approves, the project moves on a phase, and the desk hears about it.
      var bar = $('.lv-progress span', lv);
      var phases = $$('.lv-phase', lv);
      var pct = $('.lv-pct', lv);
      var of = $('.lv-phase__of', lv);
      var btn = $('.lv-btn', lv);
      var word = $('span', btn);
      var tick = $('.lv-tick', btn);
      var ask = $('.lv-ask', lv);
      var news = $('.lv-news', lv);
      var set = function (el, s) { el.className = 'lv-phase lv-phase--' + s; };
      loop(function (done, again) {
        var t = gsap.timeline({ onComplete: done });
        set(phases[2], 'now'); set(phases[3], 'next');
        ask.textContent = 'Approve the homepage design';
        news.textContent = 'With the client';
        of.textContent = 'Phase 3 of 5';
        gsap.set(word, { opacity: 1 }); gsap.set(tick, { opacity: 0 }); gsap.set(ball, { autoAlpha: 0 });
        if (!again) {
          t.from($$('.lv-mini span', lv), { scaleY: 0, duration: 0.9, stagger: 0.06, ease: 'expo.out' }, 0);
          count(t, $('.lv-desk__big', lv), 0, 2450000, '₦', 0);
        }
        t.fromTo(bar, { scaleX: again ? 0.72 : 0 }, { scaleX: 0.55, duration: 1, ease: 'power3.out' }, 0);
        count(t, pct, again ? 72 : 0, 55, '', 0, '%');
        t.from('.lv-card--wait', { scale: 0.86, duration: 0.6, ease: 'back.out(2.4)', immediateRender: false });
        press(t, btn);
        t.set(tick, { opacity: 1 }).set(word, { opacity: 0 }).set(ball, { autoAlpha: 0 })
          .add(function () { ask.textContent = 'Homepage design approved'; set(phases[2], 'done'); set(phases[3], 'now'); of.textContent = 'Phase 4 of 5'; })
          .fromTo(phases[3], { x: 16 }, { x: 0, duration: 0.6, ease: 'back.out(2)', immediateRender: false })
          .to(bar, { scaleX: 0.72, duration: 0.9, ease: 'expo.out' }, '<');
        count(t, pct, 55, 72, '', '<', '%');
        t.add(function () { news.textContent = 'Approved'; }, '-=0.7')
          .fromTo(news.parentNode, { x: 30 }, { x: 0, duration: 0.7, ease: 'back.out(1.8)', immediateRender: false }, '<');
      }, 5);
    } else if (lv.classList.contains('lv--in')) {
      // InvoiceNaija: the lines write in, the dot lands as the Paid stamp, the receipt slides out.
      var rows = $$('.lv-line, .lv-totals div, .lv-words, .lv-bank', lv);
      var stamp = $('.lv-stamp', lv);
      var rcpt = $('.lv-rcpt', lv);
      gsap.set(rows, { opacity: 0 }); gsap.set([stamp, rcpt], { autoAlpha: 0 });
      var stamped = function (t) {
        t.fromTo(stamp, { autoAlpha: 1, y: -420, scale: 0.36, rotation: 0 }, { y: 0, duration: 0.5, ease: 'power2.in', immediateRender: false }, '+=0.2')
          .to(stamp, { scale: 1.12, scaleY: 0.9, duration: 0.1 })
          .to(stamp, { scale: 1, duration: 0.45, ease: 'back.out(3)' })
          .to('.lv-paper', { y: 7, duration: 0.08, yoyo: true, repeat: 1 }, '<-0.05')
          .fromTo(rcpt, { autoAlpha: 1, x: 190, rotation: 9 }, { x: 0, rotation: 0, duration: 1, ease: 'expo.out', immediateRender: false }, '+=0.15');
      };
      loop(function (done, again) {
        var t = gsap.timeline({ onComplete: done });
        if (again) t.to(rcpt, { x: 190, rotation: 9, duration: 0.5, ease: 'power2.in' }).to(stamp, { scale: 0, duration: 0.3, ease: 'back.in(2)' }, '<');
        else t.fromTo(rows, { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: 0.45, stagger: 0.09, ease: 'power2.out' });
        stamped(t);
      }, 6);
    } else if (lv.classList.contains('lv--cw')) {
      // Car wash: the dot picks the wash and becomes the booking tick, the car rolls up, foam on, foam off.
      var menu = $$('.lv-menu li', lv);
      var booked = $('.lv-card--booked', lv);
      var check = $('.lv-tick', booked);
      var car = $('.lv-car', lv);
      var suds = $$('.lv-car__suds i', lv);
      var toast = $('.lv-toast', lv);
      var wheels = $$('.lv-car__spoke', lv);
      var off = function () { return -(car.getBoundingClientRect().right + 40 - (parseFloat(gsap.getProperty(car, 'x')) || 0)); };
      gsap.set(car, { x: off }); gsap.set([booked, toast], { autoAlpha: 0 });
      menu[0].classList.remove('is-on');
      loop(function (done, again) {
        var t = gsap.timeline({ onComplete: done });
        if (again) {
          t.to(toast, { autoAlpha: 0, y: -14, duration: 0.3 }).to(wheels, { rotation: '+=720', transformOrigin: '50% 50%', duration: 1.1, ease: 'power2.in' }, '<')
            .to(car, { x: off, duration: 1.1, ease: 'power2.in' }, '<').to(booked, { autoAlpha: 0, duration: 0.3 }, '<')
            .add(function () { menu[0].classList.remove('is-on'); });
        } else count(t, $('.lv-wallet', lv), 0, 12500, '₦', 0);
        // On phones the car stands above the app, in plain sight, so the first time it is already on its way.
        var early = !again && window.innerWidth < 1000;
        if (early) t.to(car, { x: 0, duration: 1.5, ease: 'power3.out' }, 0).to(wheels, { rotation: '+=900', transformOrigin: '50% 50%', duration: 1.5, ease: 'power3.out' }, 0);
        press(t, menu[0]);
        t.add(function () { menu[0].classList.add('is-on'); }, '-=0.3')
          .set(check, { opacity: B.lite ? 1 : 0 })
          .fromTo(booked, { autoAlpha: 0, scale: 0.86 }, { autoAlpha: 1, scale: 1, duration: 0.5, ease: 'back.out(2)', immediateRender: false })
          .to(ball, { x: function () { return at(check).x; }, y: function () { return at(check).y; }, duration: 0.5, ease: 'power3.inOut' }, '<0.1')
          .set(check, { opacity: 1 }).set(ball, { autoAlpha: 0 });
        if (!early) {
          t.to(car, { x: 0, duration: 1.7, ease: 'power3.out' })
            .to(wheels, { rotation: '+=900', transformOrigin: '50% 50%', duration: 1.7, ease: 'power3.out' }, '<');
        }
        if (!B.lite) {
          t.fromTo(suds, { scale: 0 }, { scale: 1, duration: 0.6, ease: 'back.out(1.8)', stagger: 0.05 }, '-=0.3')
            .to(suds, { y: 70, scale: 0, duration: 0.7, ease: 'power2.in', stagger: 0.04 }, '+=0.7')
            .set(suds, { y: 0 });
        }
        t.fromTo(toast, { autoAlpha: 0, y: 34, scale: 0.9 }, { autoAlpha: 1, y: 0, scale: 1, duration: 0.6, ease: 'back.out(1.8)', immediateRender: false });
      }, 5);
    }
  }

  if (!ST) return;

  /* 2. The facts slide up into place */
  var facts = $('.lp-facts__row');
  if (facts) B.near(facts, function () {
    gsap.from($$('.lp-fact', facts), { y: 90, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.09, scrollTrigger: { trigger: facts, start: 'top 90%', once: true } });
  });

  /* 5. Capabilities: each area's name rises in, and its rows follow */
  $$('.lp-group').forEach(function (g) {
    B.near(g, function () {
      gsap.from(B.split($('h3', g)), { yPercent: 110, duration: 1, ease: 'expo.out', stagger: 0.05, scrollTrigger: { trigger: g, start: 'top 84%', once: true } });
      $$('.lp-feat', g).forEach(function (f) {
        gsap.from(f.children, { y: 36, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.07, scrollTrigger: { trigger: f, start: 'top 94%', once: true } });
      });
    });
  });

  /* 6. How it is built: the points come in one by one */
  var points = $('.lp-points');
  if (points) B.near(points, function () {
    gsap.from(points.children, { y: 40, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: { trigger: points, start: 'top 88%', once: true } });
  });
})();
