/* Banks Business Engine choreography. Every start state is set here, so the page reads in full
   without JS: the whole conversation, the finished lead and all three screens are in the HTML. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* "Try it live" opens the real assistant when the plugin is running on this page */
  var launcher = $('[data-bbe-ai-launcher]');
  var tryBtn = $('.en-try');
  if (launcher && tryBtn) {
    tryBtn.hidden = false;
    var setup = $('.en-setup');
    if (setup) { setup.classList.remove('b-btn--signal'); setup.classList.add('b-btn--on'); setup.removeAttribute('data-magnetic'); }
    tryBtn.addEventListener('click', function () { launcher.click(); });
  }

  /* The console: pick a business, and the conversation, the lead and the wall behind the headline are its own */
  var con = $('.en-console');
  var hero = $('.en-hero');
  var scenes = con ? JSON.parse(con.getAttribute('data-scenes')) : [];
  var picks = $$('.en-pick button');
  var chat = $('.en-chat');
  var msgs = $$('.en-msg', chat);
  var fields = $$('.en-field dd');
  var scoreN = $('.en-score__n');
  var now = 0;
  var full;
  var end;
  var load = function (i) {
    var s = scenes[i];
    now = i;
    full = s.lead;
    end = s.score;
    msgs.forEach(function (m, k) { $('.en-msg__t', m).textContent = s.chat[k]; });
    $('.en-booked__t', con).textContent = s.booked;
    $('.en-toast__t', con).textContent = s.toast;
    picks.forEach(function (p, k) { p.setAttribute('aria-pressed', String(k === i)); });
  };
  var tone = function (i) { return { name: scenes[i].wall, deep: scenes[i].wall === 'cobalt' }; };
  if (scenes.length && picks.length) picks[0].parentNode.hidden = false;
  if (B.reduce && B.wear) {
    // Without motion the finished lead is simply there.
    picks.forEach(function (p, i) {
      p.addEventListener('click', function () {
        load(i);
        fields.forEach(function (f, k) { f.textContent = full[k]; });
        scoreN.textContent = end;
        B.wear([hero], tone(i));
      });
    });
  }

  if (!gsap || B.reduce) return;

  /* 1. Opening: the headline rises, the two halves of the screen slide up, and an enquiry plays through. */
  var title = $('.en-title');
  var tl = B.heroIn(title);
  tl.from('.en-hero .p-crumbs, .en-hero .p-lede, .en-hero .p-actions > *:not([hidden])', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from('.en-console__chat, .en-console__lead', { yPercent: 104, duration: 1.2, ease: 'expo.out', stagger: 0.1, clearProps: 'transform' }, 0.4);

  var score = $('.en-score');
  var booked = $('.en-booked');
  var tick = $('.en-booked__tick');
  var toast = $('.en-toast');
  var ball = $('.en-console__ball');
  if (msgs.length) {
    var wall = B.wall(hero, [$('.b-wrap', hero)]);
    var run = null;
    var dots = document.createElement('li');
    dots.className = 'en-msg en-typing';
    dots.setAttribute('aria-hidden', 'true');
    dots.innerHTML = '<i></i><i></i><i></i>';
    var bob = gsap.to(dots.children, { y: -5, duration: 0.32, ease: 'sine.inOut', stagger: 0.12, yoyo: true, repeat: -1, paused: true });
    var live = true;
    // The chat keeps the height of its longest conversation, so nothing below it moves.
    chat.style.minHeight = Math.max.apply(null, scenes.map(function (s, i) { load(i); return chat.offsetHeight; })) + 'px';
    load(0);

    // Where the dot has to be, inside the console, to sit at the right end of an element
    var spot = function (el, left) {
      var r = el.getBoundingClientRect();
      var c = con.getBoundingClientRect();
      return { x: (left ? r.left : r.right - ball.offsetWidth) - c.left, y: r.top - c.top + (r.height - ball.offsetHeight) / 2 };
    };
    // One hop to an element: across at an even pace, up and then down
    var hop = function (t, el, lift, time, left) {
      t.to(ball, { x: function () { return spot(el, left).x; }, duration: time, ease: 'none' })
        .to(ball, { y: function () { return Math.min(gsap.getProperty(ball, 'y'), spot(el).y) - lift; }, duration: time * 0.45, ease: 'power2.out' }, '<')
        .to(ball, { y: function () { return spot(el).y; }, duration: time * 0.55, ease: 'power2.in' }, '>')
        .to(ball, { scaleX: 1.35, scaleY: 0.65, duration: 0.06 })
        .to(ball, { scaleX: 1, scaleY: 1, duration: 0.12 });
    };
    var reset = function () {
      gsap.set(msgs, { display: 'none', opacity: 1, y: 0 });
      fields.forEach(function (f) { f.innerHTML = '&nbsp;'; });
      scoreN.textContent = '0';
      gsap.set([score, booked, toast], { autoAlpha: 0 });
      gsap.set(tick, { opacity: 1 });
      gsap.set(ball, { autoAlpha: 0, transformOrigin: '50% 100%' });
    };
    var play = function () {
      reset();
      var t = run = gsap.timeline({ onComplete: function () { gsap.delayedCall(5, again); } });
      msgs.forEach(function (m) {
        var mine = m.classList.contains('en-msg--in');
        t.add(function () {
          dots.className = 'en-msg en-typing ' + (mine ? 'en-msg--in' : 'en-msg--out');
          chat.insertBefore(dots, m);
          bob.play();
        })
          .fromTo(dots, { scale: 0.6, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.3, ease: 'back.out(2)' })
          .to({}, { duration: B.lite ? 0.5 : Math.min(1.5, 0.45 + m.textContent.length / 90) })
          .add(function () { bob.pause(); if (dots.parentNode) dots.parentNode.removeChild(dots); gsap.set(m, { display: 'block' }); })
          .fromTo(m, { y: 18, scale: 0.8, opacity: 0, transformOrigin: mine ? '100% 100%' : '0% 100%' }, { y: 0, scale: 1, opacity: 1, duration: 0.5, ease: 'back.out(1.7)' })
          .to({}, { duration: 0.4 });
      });
      // The dot jumps out of the last message, across the line, and down the lead, filling it in.
      var last = msgs[msgs.length - 1];
      t.add(function () { var p = spot(last); gsap.set(ball, { x: p.x, y: p.y, scale: 0, autoAlpha: B.lite ? 0 : 1 }); })
        .to(ball, { scale: 1, duration: 0.35, ease: 'back.out(3)' });
      fields.forEach(function (f, i) {
        hop(t, f.parentNode, i ? 26 : 120, i ? 0.34 : 0.95);
        var o = { n: 0 };
        t.to(o, { n: full[i].length, duration: 0.36, ease: 'none', onUpdate: function () { f.textContent = full[i].slice(0, Math.max(1, Math.round(o.n))); } }, '-=0.1');
      });
      var s = { v: 0 };
      t.to(score, { autoAlpha: 1, duration: 0.2 }, '+=0.1')
        .to(s, { v: end, duration: 1, ease: 'power2.out', onUpdate: function () { scoreN.textContent = Math.round(s.v); } }, '<')
        .set(tick, { opacity: B.lite ? 1 : 0 })
        .fromTo(booked, { autoAlpha: 0, x: 26 }, { autoAlpha: 1, x: 0, duration: 0.5, ease: 'expo.out' });
      hop(t, tick, 60, 0.6, true);
      // It lands as the tick.
      t.set(tick, { opacity: 1 }).set(ball, { autoAlpha: 0 })
        .fromTo(toast, { autoAlpha: 0, y: 34, scale: 0.9 }, { autoAlpha: 1, y: 0, scale: 1, duration: 0.6, ease: 'back.out(1.6)' }, '+=0.25');
    };
    var again = function () {
      if (!live || document.hidden) { gsap.delayedCall(2, again); return; }
      pick((now + 1) % scenes.length);
    };
    var pick = function (i) {
      if (run) run.kill();
      gsap.killTweensOf(again);
      gsap.killTweensOf(play);
      bob.pause();
      if (dots.parentNode) dots.parentNode.removeChild(dots);
      var r = picks[i].getBoundingClientRect();
      if (i !== now) wall(tone(i), r.left + r.width / 2, r.top + r.height / 2);
      gsap.set(ball, { autoAlpha: 0 });
      run = gsap.timeline().to(msgs.concat([score, booked, toast]), { opacity: 0, duration: 0.3, stagger: 0.02 }).add(function () { load(i); play(); });
    };
    picks.forEach(function (p, i) { p.addEventListener('click', function () { pick(i); }); });
    reset();
    gsap.delayedCall(1.4, play);
    if (ST) ST.create({ trigger: con, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
  }

  if (!ST) return;
  B.part(title);

  /* 2. The night: the clock runs from 9pm to 3am with the scroll. The moon goes over, the wall gets darker
     from where it stands, and the messages nobody answers come in at their time. */
  var clock = $('.en-clock');
  if (clock) {
    B.near(clock, function () {
      var t = $('.en-clock__t', clock);
      var m = $('.en-clock__m', clock);
      var o = { v: 0 };
      var night = $('.en-night');
      var moon = $('.en-moon', night);
      var missed = $$('.en-missed li', night);
      var dusk = B.wall(night, [$('.b-wrap', night)]);
      var HOURS = [[0, 'lilac', false], [110, 'cobalt', true], [235, 'black', true]];
      var dark = 0;
      gsap.set(missed, { autoAlpha: 0, scale: 0.5 });
      gsap.timeline({ scrollTrigger: { trigger: night, start: 'top 70%', end: 'bottom 70%', scrub: B.lite ? true : 0.6, invalidateOnRefresh: true } })
        .fromTo(moon, { x: function () { return moon.getBoundingClientRect().width - moon.parentNode.offsetWidth; }, rotation: -300 }, { x: 0, rotation: 0, duration: 1, ease: 'none' }, 0)
        .fromTo(moon, { y: 40 }, { y: -14, duration: 0.55, ease: 'sine.out' }, 0)
        .to(moon, { y: 0, duration: 0.45, ease: 'sine.in' }, 0.55);
      gsap.from(clock, { yPercent: 40, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: clock, start: 'top 88%', once: true } });
      gsap.to(o, {
        v: 360, ease: 'none',
        scrollTrigger: { trigger: '.en-night', start: 'top 45%', end: 'bottom 70%', scrub: B.lite ? true : 0.6 },
        onUpdate: function () {
          var min = 21 * 60 + Math.round(o.v);
          var h = Math.floor(min / 60) % 24;
          t.textContent = (h % 12 || 12) + ':' + ('0' + (min % 60)).slice(-2);
          m.textContent = h < 12 ? 'am' : 'pm';
          missed.forEach(function (l) {
            var here = o.v >= +l.getAttribute('data-min');
            if (here === !!l.here) return;
            l.here = here;
            gsap.to(l, { autoAlpha: here ? 1 : 0, scale: here ? 1 : 0.5, duration: here ? 0.5 : 0.25, ease: here ? 'back.out(2)' : 'power2.in', overwrite: true });
          });
          var d = o.v >= HOURS[2][0] ? 2 : o.v >= HOURS[1][0] ? 1 : 0;
          if (d === dark) return;
          dark = d;
          var r = moon.getBoundingClientRect();
          dusk({ name: HOURS[d][1], deep: HOURS[d][2] }, r.left + r.width / 2, r.top + r.height / 2);
        }
      });
    });
  }

  /* 3. What it does: held still on wide screens, one job, one screen and one colour at a time */
  var does = $('.en-does');
  var steps = $$('.en-step');
  var screens = $$('.en-screen');
  var enter = function (sc) {
    if (sc.classList.contains('en-screen--answer')) gsap.fromTo($$('.en-q, .en-a', sc), { y: 20, scale: 0.8, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.6, ease: 'back.out(1.8)', stagger: 0.35 });
    if (sc.classList.contains('en-screen--qualify')) gsap.fromTo($$('.en-checks li', sc), { x: 40, opacity: 0 }, { x: 0, opacity: 1, duration: 0.7, ease: 'expo.out', stagger: 0.12 });
    if (sc.classList.contains('en-screen--pattern')) gsap.fromTo($$('.en-bars span', sc), { scaleY: 0 }, { scaleY: 1, duration: 0.9, ease: 'expo.out', stagger: 0.05 });
  };
  if (does && steps.length === screens.length) {
    var mm = gsap.matchMedia();
    var JOBS = ['sky', 'coral', 'signal'];
    var room = B.wall(does, [$('.en-does__in', does)]);
    mm.add('(min-width: 961px) and (min-height: 640px)', function () {
      var at = -1;
      does.classList.add('is-pinned');
      B.wear([does, $('.en-does__in', does)], { name: JOBS[0], deep: false });
      gsap.set(screens, { autoAlpha: 0, yPercent: -50 });
      var show = function (i) {
        if (i === at) return;
        var from = screens[at];
        var up = i > at ? 1 : -1;
        at = i;
        does.setAttribute('data-at', i);
        steps.forEach(function (s, k) { s.classList.toggle('is-on', k === i); });
        if (from) { var h = $('h3', steps[i]).getBoundingClientRect(); room({ name: JOBS[i], deep: false }, h.left + 40, h.top + h.height / 2); }
        if (from) gsap.to(from, { autoAlpha: 0, y: -90 * up, rotation: -5 * up, duration: 0.45, ease: 'power2.in' });
        gsap.fromTo(screens[i], { autoAlpha: 0, y: 140 * up, rotation: 6 * up }, { autoAlpha: 1, y: 0, rotation: 0, duration: 0.9, ease: 'expo.out', delay: from ? 0.2 : 0 });
        enter(screens[i]);
      };
      ST.create({
        trigger: does,
        start: 'top top',
        end: '+=' + Math.round(window.innerHeight * 0.8 * steps.length),
        pin: $('.en-does__pin', does),
        onUpdate: function (self) { show(Math.min(steps.length - 1, Math.floor(self.progress * steps.length))); }
      });
      show(0);
      return function () {
        does.classList.remove('is-pinned');
        does.removeAttribute('data-at');
        B.wear([does, $('.en-does__in', does)], { name: 'black', deep: true });
        steps.forEach(function (s) { s.classList.remove('is-on'); });
        gsap.set(screens, { clearProps: 'all' });
      };
    });
    mm.add('(max-width: 960px), (max-height: 639px)', function () {
      screens.forEach(function (sc, i) {
        gsap.from(B.split($('h3', steps[i])), { yPercent: 110, duration: 1, ease: 'expo.out', stagger: 0.05, scrollTrigger: { trigger: steps[i], start: 'top 82%', once: true } });
        ST.create({ trigger: sc, start: 'top 80%', once: true, onEnter: function () { enter(sc); } });
      });
    });
  }
})();
