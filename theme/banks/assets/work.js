/* Work choreography. Every start state is set here, so the page reads in full without JS:
   the reel is a list, the index shows every project, the hero shows the first one. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var hold = function (screen, on) { if (B.hold) B.hold(screen, on); };
  var wake = function (screen) { if (B.screen) B.screen(screen); };
  var chips = document.querySelector('.wk-chips');
  var rows = Array.prototype.slice.call(document.querySelectorAll('.wk-row'));

  /* Filters work with reduced motion too; only the animation is skipped */
  if (chips) {
    chips.hidden = false;
    chips.addEventListener('click', function (e) {
      var chip = e.target.closest('.wk-chip');
      if (!chip) return;
      var tag = chip.getAttribute('data-tag');
      chips.querySelectorAll('.wk-chip').forEach(function (c) {
        var on = c === chip;
        c.classList.toggle('is-on', on);
        c.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      var shown = rows.filter(function (r) {
        var keep = !tag || (' ' + r.getAttribute('data-tags') + ' ').indexOf(' ' + tag + ' ') > -1;
        r.hidden = !keep;
        return keep;
      });
      if (gsap && !B.reduce) gsap.fromTo(shown, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, ease: 'expo.out', stagger: 0.05, clearProps: 'transform,opacity' });
      if (ST) ST.refresh();
    });
  }

  if (!gsap || B.reduce) return;

  /* 1. Hero: the headline rises and its full stop drops in, the line draws itself, and the laptop
     opens up from lying flat on it with the phone landing beside it */
  var hero = document.querySelector('.wk-hero');
  var tl = B.heroIn(document.querySelector('.wk-hero__title'));
  tl.from('.wk-hero .p-lede, .wk-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from('.wk-desk', { clipPath: 'inset(-40px 100% 0px 0px)', duration: 1.1, ease: 'expo.inOut', clearProps: 'clipPath' }, 0.2)
    .from('.wk-show .wk-device--laptop .wk-device__body', { rotationX: -88, duration: 1.5, ease: 'expo.out', transformPerspective: 1800, transformOrigin: '50% 100%', clearProps: 'transform' }, 0.6)
    .from('.wk-show .wk-device__base', { scaleX: 0, duration: 0.8, ease: 'expo.out' }, 0.45)
    .from('.wk-show .wk-device--phone', { y: -160, rotation: 9, opacity: 0, duration: 0.9, ease: 'bounce.out', transformOrigin: '50% 100%' }, 0.95);

  // The dot rolls along the line. At each name both screens wipe to that project, and the page
  // floods with the client's colour from the spot where the dot is.
  var show = document.querySelector('.wk-show');
  if (show) {
    var screens = Array.prototype.slice.call(show.querySelectorAll('[data-screen]'));
    var bar = show.querySelector('.wk-bar em');
    var desk = document.querySelector('.wk-desk');
    var ball = desk.querySelector('.wk-desk__ball');
    var names = Array.prototype.slice.call(desk.querySelectorAll('li'));
    var ground = document.querySelector('.wk-ground');
    var flood = ground.cloneNode(false);
    ground.parentNode.insertBefore(flood, ground.nextSibling);
    gsap.set(flood, { autoAlpha: 0 });
    var HOLD = B.lite ? 6 : 5;
    var total = screens[0] ? screens[0].querySelectorAll('.wk-view').length : 0;
    var at = 0;
    var inView = true;
    if (total > 1) {
      screens.forEach(function (s) {
        var views = s.querySelectorAll('.wk-view');
        s.classList.add('is-cycling');
        gsap.set(views, { autoAlpha: 0, zIndex: 0 });
        gsap.set(views[0], { autoAlpha: 1, zIndex: 1 });
        views[0].classList.add('is-on');
      });
      var mark = function (i) {
        if (window.innerWidth < 1000) return (window.innerWidth - ball.offsetWidth) * i / total;
        return names[i] ? names[i].offsetLeft : window.innerWidth;
      };
      var colour = function (to) {
        var c = names[to].querySelector('button').getAttribute('data-ground');
        var x = ball.getBoundingClientRect().left + ball.offsetWidth / 2;
        var y = desk.offsetTop;
        flood.style.background = c;
        gsap.killTweensOf(flood);
        if (B.lite) { gsap.fromTo(flood, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.8, onComplete: settle, onCompleteParams: [c] }); return; }
        gsap.fromTo(flood, { autoAlpha: 1, clipPath: 'circle(0px at ' + x + 'px ' + y + 'px)' }, { clipPath: 'circle(' + Math.round(Math.hypot(window.innerWidth, hero.offsetHeight)) + 'px at ' + x + 'px ' + y + 'px)', duration: 1.2, ease: 'power2.inOut', onComplete: settle, onCompleteParams: [c] });
      };
      var settle = function (c) { ground.style.background = c; hero.style.setProperty('--ground', c); gsap.set(flood, { autoAlpha: 0 }); };
      // Fetch a project's pictures one turn ahead of time.
      var fetchNext = function (i) { screens.forEach(function (s) { s.querySelectorAll('.wk-view')[i % total].classList.remove('is-later'); }); };
      gsap.delayedCall(2.5, fetchNext, [1]);
      var next = function (to) {
        fetchNext(to);
        fetchNext(to + 1);
        if (to !== at) {
          colour(to);
          names.forEach(function (n, k) { n.classList.toggle('is-on', k === to); });
          screens.forEach(function (s, k) {
            var views = s.querySelectorAll('.wk-view');
            var from = views[at];
            var into = views[to];
            from.classList.remove('is-on');
            into.classList.add('is-on');
            gsap.set(into, { autoAlpha: 1, zIndex: 2 });
            gsap.fromTo(into, { clipPath: 'inset(100% 0% 0% 0%)' }, {
              clipPath: 'inset(0% 0% 0% 0%)', duration: 1.1, ease: 'expo.inOut', delay: k * 0.12,
              onComplete: function () { gsap.set(from, { autoAlpha: 0, zIndex: 0 }); gsap.set(into, { zIndex: 1, clearProps: 'clipPath' }); }
            });
            wake(s);
          });
          if (bar) bar.textContent = screens[0].querySelectorAll('.wk-view')[to].getAttribute('data-domain');
          at = to;
        }
        roll();
      };
      // From where it is to the next name; after the last one it hops back to the first.
      var ride = null;
      var roll = function () {
        if (ride) ride.kill();
        var last = at === total - 1;
        ride = gsap.timeline({ paused: !inView, onComplete: function () { next((at + 1) % total); } });
        ride.fromTo(ball, { x: function () { return mark(at) - (window.innerWidth < 1000 ? 0 : mark(0)); }, y: 0 }, { x: function () { return mark(last ? total : at + 1) - (window.innerWidth < 1000 ? 0 : mark(0)); }, rotation: '+=360', duration: HOLD, ease: 'none' });
        if (last) ride.to(ball, { x: 0, duration: 0.9, ease: 'power1.inOut' }).to(ball, { keyframes: { y: [0, -150, 0], easeEach: 'sine.inOut' }, duration: 0.9 }, '<');
      };
      if (window.innerWidth < 1000) ball.style.left = '0px';
      names.forEach(function (n, k) { n.firstChild.addEventListener('click', function () { if (k !== at) next(k); }); });
      tl.from(ball, { y: -420, duration: 0.9, ease: 'bounce.out' }, 1.1).add(roll);
      var pause = function () { if (ride) ride[inView && !document.hidden ? 'resume' : 'pause'](); };
      document.addEventListener('visibilitychange', pause);
      if (ST) ST.create({ trigger: hero, start: 'top bottom', end: 'bottom top', onToggle: function (self) { inView = self.isActive; pause(); } });
    }
  }

  if (!ST) return;
  var once = function (trigger, start) { return { trigger: trigger, start: start || 'top 85%', once: true }; };

  /* Hero exit: the lines of the headline part ways while the machines stay on their line */
  B.part(document.querySelector('.wk-hero__title'));

  /* 2. The reel */
  var reel = document.querySelector('.wk-reel');
  var slides = Array.prototype.slice.call(document.querySelectorAll('.wk-slide'));
  if (reel && slides.length) {
    var mm = gsap.matchMedia();

    // Wide screens: held still. Names roll past like a counter; the machines wait in a line on the
    // right, step up to the middle and leave to the left.
    mm.add('(min-width: 1024px) and (min-height: 640px)', function () {
      var n = slides.length;
      var track = reel.querySelector('.wk-reel__track');
      var pin = reel.querySelector('.wk-reel__pin');
      var bar = reel.querySelector('.wk-reel__bar');
      var dot = bar.querySelector('span');
      var active = -1;
      var tilt = { x: 0, y: 0 };
      var at = 0;
      reel.classList.add('is-3d');
      slides.forEach(function (s) {
        s._screens = s.querySelectorAll('[data-screen]');
        s._rig = s.querySelector('.wk-slide__rig');
        s._name = s.querySelector('.wk-slide__name a');
        s._text = s.querySelector('.wk-slide__text');
        s._phone = s.querySelector('.wk-device--phone');
      });

      var place = function (p) {
        var w = slides[0]._rig.offsetWidth;
        at = p;
        slides.forEach(function (s, i) {
          var d = i - p;
          var ad = Math.abs(d);
          var gone = d < 0;
          var far = gone ? ad > 1.05 : ad > 3.2;
          s.style.visibility = far ? 'hidden' : '';
          if (far) return;
          s.style.zIndex = 100 - Math.round(ad * 10);
          gsap.set(s._rig, {
            xPercent: -50, yPercent: -50,
            x: gone ? d * w * 1.5 : d * w * 0.78,
            y: gone ? ad * w * 0.06 : 0,
            z: gone ? ad * 260 : -ad * 420,
            rotationZ: gone ? d * 8 : 0,
            rotationY: (gone ? ad * 34 : -Math.min(ad, 2) * 26) + tilt.y,
            rotationX: tilt.x,
            opacity: gone ? Math.min(1, (1.05 - ad) * 3) : Math.min(1, 3.2 - ad),
            '--dim': gone ? 0 : Math.min(0.7, ad * 0.45)
          });
          gsap.set(s._phone, { yPercent: gone ? 0 : Math.min(1, ad * 1.4) * 40, opacity: gone ? 1 : Math.max(0, 1 - ad * 1.6) });
          // Names hand over in the middle of the move, one pushing the other out.
          var roll = gsap.utils.clamp(-1, 1, d);
          var ease = Math.sign(roll) * gsap.parseEase('power2.inOut')(Math.abs(roll));
          gsap.set(s._name, { yPercent: ease * 118 });
          gsap.set(s._text, { opacity: Math.max(0, 1 - ad * 2.6), y: d * 60 });
        });
        var a = Math.round(p);
        if (a !== active) {
          active = a;
          slides.forEach(function (s, i) {
            s.classList.toggle('is-active', i === a);
            s._screens.forEach(function (sc) { hold(sc, i !== a); });
          });
        }
        gsap.set(dot, { x: (bar.offsetWidth - dot.offsetWidth) * (n > 1 ? p / (n - 1) : 1) });
      };

      var st = ST.create({
        trigger: pin,
        start: 'top top',
        end: '+=' + Math.round((n - 1) * window.innerHeight * 0.6),
        pin: pin,
        scrub: 0.6,
        snap: n > 1 ? { snapTo: 1 / (n - 1), duration: { min: 0.25, max: 0.7 }, ease: 'power2.inOut', delay: 0.08 } : false,
        invalidateOnRefresh: true,
        onUpdate: function (self) { place(self.progress * (n - 1)); },
        onRefresh: function (self) { place(self.progress * (n - 1)); }
      });
      place(0);

      // The machines lean a little toward the cursor.
      var lean = function (e) {
        gsap.to(tilt, { y: (e.clientX / window.innerWidth - 0.5) * 9, x: -(e.clientY / window.innerHeight - 0.5) * 6, duration: 1, ease: 'power3.out', overwrite: true, onUpdate: function () { place(at); } });
      };
      if (fine) reel.addEventListener('mousemove', lean);

      // A side project is one click (or one Tab) away: scroll it to the front instead of opening it.
      var goTo = function (i) {
        var y = st.start + (st.end - st.start) * (n > 1 ? i / (n - 1) : 0);
        if (B.lenis) B.lenis.scrollTo(y, { duration: 1.1 });
        else window.scrollTo({ top: y, behavior: 'smooth' });
      };
      var onClick = function (e) {
        var s = e.target.closest('.wk-slide');
        if (!s || s.classList.contains('is-active')) return;
        e.preventDefault();
        goTo(slides.indexOf(s));
      };
      var onFocus = function (e) {
        var s = e.target.closest('.wk-slide');
        if (s && !s.classList.contains('is-active')) goTo(slides.indexOf(s));
      };
      track.addEventListener('click', onClick);
      track.addEventListener('focusin', onFocus);

      return function () {
        reel.classList.remove('is-3d');
        reel.removeEventListener('mousemove', lean);
        track.removeEventListener('click', onClick);
        track.removeEventListener('focusin', onFocus);
        gsap.killTweensOf(tilt);
        slides.forEach(function (s) { s.style.visibility = s.style.zIndex = ''; gsap.set([s._rig, s._name, s._text, s._phone], { clearProps: 'all' }); s.classList.remove('is-active'); s._screens.forEach(function (sc) { hold(sc, false); }); });
      };
    });

    // Phones and tablets: swipe the row; each project turns to face you as it reaches the middle.
    mm.add('(max-width: 1023px)', function () {
      var track = reel.querySelector('.wk-reel__track');
      var count = reel.querySelector('.wk-reel__now');
      var active = -1;
      var ticking = false;
      reel.classList.add('is-swipe');
      var turn = function () {
        ticking = false;
        var mid = track.scrollLeft + track.clientWidth / 2;
        slides.forEach(function (s, i) {
          var d = (s.offsetLeft + s.offsetWidth / 2 - mid) / s.offsetWidth;
          var c = Math.max(-1, Math.min(1, d));
          gsap.set(s.querySelector('.wk-slide__rig'), { rotationY: -c * 26, scale: 1 - Math.abs(c) * 0.08, transformPerspective: 1000 });
        });
        var a = Math.max(0, Math.min(slides.length - 1, Math.round(track.scrollLeft / (slides[0].offsetWidth + 20))));
        if (a !== active) {
          active = a;
          if (count) count.textContent = a + 1;
          slides.forEach(function (s, i) { s.querySelectorAll('[data-screen]').forEach(function (sc) { hold(sc, i !== a); }); });
        }
      };
      var onScroll = function () { if (!ticking) { ticking = true; requestAnimationFrame(turn); } };
      track.addEventListener('scroll', onScroll, { passive: true });
      window.addEventListener('resize', onScroll);
      turn();
      gsap.from(slides.slice(0, 2), { x: 90, opacity: 0, duration: 1.3, ease: 'expo.out', stagger: 0.12, scrollTrigger: once(track, 'top 85%') });
      return function () {
        reel.classList.remove('is-swipe');
        track.removeEventListener('scroll', onScroll);
        window.removeEventListener('resize', onScroll);
        slides.forEach(function (s) { gsap.set(s.querySelector('.wk-slide__rig'), { clearProps: 'all' }); s.querySelectorAll('[data-screen]').forEach(function (sc) { hold(sc, false); }); });
      };
    });

    // Wide but short windows: the list, each project tipping up as it arrives.
    mm.add('(min-width: 1024px) and (max-height: 639px)', function () {
      slides.forEach(function (s) {
        gsap.from(s.querySelector('.wk-device--laptop'), { y: 70, rotationX: 24, opacity: 0, duration: 1.3, ease: 'expo.out', transformPerspective: 1200, transformOrigin: '50% 100%', scrollTrigger: once(s, 'top 88%') });
        gsap.from(s.querySelectorAll('.wk-slide__copy > *'), { y: 24, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.06, delay: 0.2, scrollTrigger: once(s, 'top 88%') });
      });
    });
  }

  /* 3. The index: names rise out of their lines; on a mouse, a live preview follows the cursor and
     the row fills from the side the cursor came in */
  rows.forEach(function (r) {
    B.near(r, function () {
      gsap.from(r.querySelectorAll('.wk-row__link > *'), { y: 60, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.07, clearProps: 'transform,opacity', scrollTrigger: once(r, 'top 94%') });
    });
    if (fine) {
      var side = function (e) { var b = r.getBoundingClientRect(); r.style.setProperty('--from', e.clientY < b.top + b.height / 2 ? '0%' : '100%'); };
      r.addEventListener('mouseenter', side);
      r.addEventListener('mouseleave', side);
    }
  });
  var index = document.querySelector('.wk-index');
  var peek = document.querySelector('.wk-peek');
  if (index && peek && fine) {
    var items = peek.querySelectorAll('.wk-peek__item');
    index.classList.add('js-peek');
    gsap.set(peek, { yPercent: -50, autoAlpha: 0, scale: 0.7, transformOrigin: '0% 50%' });
    // Beside the cursor, so the name stays readable, and never off the right edge.
    var spot = function (x) { return Math.min(x + 56, window.innerWidth - peek.offsetWidth - 24); };
    gsap.set(items, { autoAlpha: 0 });
    items.forEach(function (it) { it._screen = it.querySelector('[data-screen]'); hold(it._screen, true); });
    var px = gsap.quickTo(peek, 'x', { duration: 0.55, ease: 'power3.out' });
    var py = gsap.quickTo(peek, 'y', { duration: 0.55, ease: 'power3.out' });
    var pr = gsap.quickTo(peek, 'rotation', { duration: 0.8, ease: 'power3.out' });
    var lastX = 0;
    var on = -1;
    var list = index.querySelector('.wk-list');
    list.addEventListener('mousemove', function (e) {
      px(spot(e.clientX));
      py(e.clientY);
      pr(Math.max(-8, Math.min(8, (e.clientX - lastX) * 0.4)));
      lastX = e.clientX;
    });
    list.addEventListener('mouseover', function (e) {
      var row = e.target.closest('.wk-row');
      if (!row) return;
      var i = parseInt(row.getAttribute('data-peek'), 10);
      if (i === on) return;
      if (on > -1) { gsap.to(items[on], { autoAlpha: 0, duration: 0.3 }); hold(items[on]._screen, true); }
      if (on === -1) { gsap.set(peek, { x: spot(e.clientX), y: e.clientY }); lastX = e.clientX; }
      on = i;
      gsap.fromTo(items[i], { autoAlpha: 0, scale: 1.08 }, { autoAlpha: 1, scale: 1, duration: 0.45, ease: 'expo.out' });
      gsap.to(peek, { autoAlpha: 1, scale: 1, duration: 0.5, ease: 'expo.out' });
      hold(items[i]._screen, false);
    });
    list.addEventListener('mouseleave', function () {
      gsap.to(peek, { autoAlpha: 0, scale: 0.7, duration: 0.4, ease: 'power2.in' });
      if (on > -1) { hold(items[on]._screen, true); gsap.set(items[on], { autoAlpha: 0, delay: 0.4 }); }
      on = -1;
    });
  }
})();
