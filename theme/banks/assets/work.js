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

  // The dot rolls along the line. At each name both screens wipe to that project, and the wall takes that
  // client's colour from the spot where the dot is. Anyone can take the dot and roll it by hand.
  var show = document.querySelector('.wk-show');
  if (show) {
    var screens = Array.prototype.slice.call(show.querySelectorAll('[data-screen]'));
    var bar = show.querySelector('.wk-bar em');
    var desk = document.querySelector('.wk-desk');
    var ball = desk.querySelector('.wk-desk__ball');
    var names = Array.prototype.slice.call(desk.querySelectorAll('li'));
    var fields = names.map(function (n) { var b = n.querySelector('button'); return { name: b.getAttribute('data-field'), deep: b.hasAttribute('data-deep') }; });
    var HOLD = B.lite ? 6 : 5;
    var total = screens[0] ? screens[0].querySelectorAll('.wk-view').length : 0;
    var at = 0;
    var inView = true;
    if (total > 1) {
      var wall = B.wall(hero, [document.querySelector('.wk-hero__copy'), desk]);
      screens.forEach(function (s) {
        var views = s.querySelectorAll('.wk-view');
        s.classList.add('is-cycling');
        gsap.set(views, { autoAlpha: 0, zIndex: 0 });
        gsap.set(views[0], { autoAlpha: 1, zIndex: 1 });
        views[0].classList.add('is-on');
      });
      // Where the dot stands for each name, from its home at the first one. Past the last is the end of the line.
      var narrow = function () { return window.innerWidth < 1000; };
      var stand = function (i) {
        if (narrow()) return (window.innerWidth - ball.offsetWidth) * i / total;
        return (names[i] ? names[i].offsetLeft : window.innerWidth) - names[0].offsetLeft;
      };
      // Fetch a project's pictures one turn ahead of time.
      var fetchNext = function (i) { screens.forEach(function (s) { s.querySelectorAll('.wk-view')[i % total].classList.remove('is-later'); }); };
      gsap.delayedCall(2.5, fetchNext, [1]);
      var turn = function (to) {
        fetchNext(to);
        fetchNext(to + 1);
        if (to === at) return;
        var dot = ball.getBoundingClientRect();
        wall(fields[to], dot.left + dot.width / 2, dot.bottom);
        ball.classList.remove('is-new');
        names.forEach(function (n, k) { n.classList.toggle('is-on', k === to); });
        screens.forEach(function (s, k) {
          var views = s.querySelectorAll('.wk-view');
          var into = views[to];
          gsap.killTweensOf(views);
          views.forEach(function (v, n) {
            v.classList.toggle('is-on', n === to);
            if (n !== to) gsap.set(v, { autoAlpha: n === at ? 1 : 0, zIndex: n === at ? 1 : 0, clipPath: 'none' });
          });
          gsap.set(into, { autoAlpha: 1, zIndex: 2 });
          gsap.fromTo(into, { clipPath: 'inset(100% 0% 0% 0%)' }, {
            clipPath: 'inset(0% 0% 0% 0%)', duration: 1.1, ease: 'expo.inOut', delay: k * 0.12,
            onComplete: function () { views.forEach(function (v) { if (v !== into) gsap.set(v, { autoAlpha: 0, zIndex: 0 }); }); gsap.set(into, { zIndex: 1, clearProps: 'clipPath' }); }
          });
          wake(s);
        });
        if (bar) bar.textContent = screens[0].querySelectorAll('.wk-view')[to].getAttribute('data-domain');
        at = to;
      };
      // From where it is to the next name; from the end of the line it hops back to the first.
      var ride = null;
      var roll = function () {
        if (ride) ride.kill();
        var last = at === total - 1;
        var x = gsap.getProperty(ball, 'x');
        var end = stand(at + 1);
        ride = gsap.timeline({ paused: !inView, onComplete: function () { turn((at + 1) % total); roll(); } });
        ride.to(ball, { x: end, y: 0, duration: Math.max(0.6, HOLD * (end - x) / (end - stand(at))), ease: 'none' });
        if (last) ride.to(ball, { x: 0, duration: 0.9, ease: 'power1.inOut' }).to(ball, { keyframes: { y: [0, -150, 0], easeEach: 'sine.inOut' }, duration: 0.9 }, '<');
      };
      if (narrow()) ball.style.left = '0px';
      names.forEach(function (n, k) { n.firstChild.addEventListener('click', function () { if (k === at) return; gsap.to(ball, { x: stand(k), duration: 0.5, ease: 'power3.inOut', overwrite: true, onStart: function () { if (ride) ride.kill(); }, onComplete: function () { turn(k); roll(); } }); }); });

      var held = null;
      if (!B.lite) {
        ball.classList.add('is-live');
        ball.addEventListener('pointerdown', function (e) {
          if (e.button || held || !ride) return;
          ride.kill();
          gsap.killTweensOf(ball);
          gsap.to(ball, { y: 0, duration: 0.2 });
          ball.setPointerCapture(e.pointerId);
          held = { from: e.clientX, x: gsap.getProperty(ball, 'x') };
          desk.classList.add('is-held');
        });
        ball.addEventListener('pointermove', function (e) {
          if (!held) return;
          var x = Math.max(0, Math.min(stand(total) - (narrow() ? 0 : ball.offsetWidth * 2), held.x + e.clientX - held.from));
          gsap.set(ball, { x: x });
          var to = 0;
          for (var i = 1; i < total; i++) if (x + ball.offsetWidth / 2 >= stand(i)) to = i;
          if (to !== at) turn(to);
        });
        var drop = function () {
          if (!held) return;
          held = null;
          desk.classList.remove('is-held');
          roll();
        };
        ball.addEventListener('pointerup', drop);
        ball.addEventListener('pointercancel', drop);
      }
      tl.from(ball, { y: -420, duration: 0.9, ease: 'bounce.out' }, 1.1).add(function () { roll(); ball.classList.add('is-new'); });
      var pause = function () { if (ride && !held) ride[inView && !document.hidden ? 'resume' : 'pause'](); };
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

    // Wide screens: held still, and the scroll walks past the rooms. Each wall slides across from the right
    // behind the machines; what is written on it shows only as far as the wall reaches.
    mm.add('(min-width: 1024px) and (min-height: 640px)', function () {
      var n = slides.length;
      var track = reel.querySelector('.wk-reel__track');
      var pin = reel.querySelector('.wk-reel__pin');
      var active = -1;
      var tilt = { x: 0, y: 0 };
      var at = 0;
      var W = 0;
      var w = 0;
      var line = 0;
      reel.classList.add('is-3d');
      slides.forEach(function (s, i) {
        s._screens = s.querySelectorAll('[data-screen]');
        s._rig = s.querySelector('.wk-slide__rig');
        s._copy = s.querySelector('.wk-slide__copy');
        s._name = s.querySelector('.wk-slide__name a');
        s._phone = s.querySelector('.wk-device--phone');
        if (!s._wall) {
          s._wall = document.createElement('i');
          s._wall.className = 'wk-wall';
          s._bar = document.createElement('i');
          s._bar.className = 'wk-reel__bar';
          s._bar.appendChild(document.createElement('span'));
          s.insertBefore(s._wall, s.firstChild);
          s._copy.appendChild(s._bar);
        }
        s._wall.style.zIndex = i;
      });
      var measure = function () {
        W = pin.offsetWidth;
        w = slides[0]._rig.offsetWidth;
        line = slides[0]._bar.offsetWidth - slides[0]._bar.firstChild.offsetWidth;
      };

      // The left edge of a room, d rooms away: off to the right, then a strip, then sliding across to fill the screen.
      var edge = function (d) {
        var strip = W * 0.022;
        if (d <= 0) return 0;
        if (d >= 2) return W;
        return d >= 1 ? W - strip * (2 - d) : (W - strip) * d;
      };

      var place = function (p) {
        at = p;
        slides.forEach(function (s, i) {
          var d = i - p;
          var ad = Math.abs(d);
          var gone = d < 0;
          var far = gone ? ad > 1.05 : ad > 3.2;
          s.style.visibility = far ? 'hidden' : '';
          if (far) return;
          var from = edge(d);
          var to = i < n - 1 ? edge(d + 1) : W;
          s._rig.style.zIndex = 100 - Math.round(ad * 10);
          gsap.set(s._wall, { x: from });
          s._copy.style.clipPath = 'inset(0px ' + (W - to) + 'px 0px ' + from + 'px)';
          gsap.set(s._name, { x: Math.max(-1, Math.min(1, d)) * W * 0.12 });
          gsap.set(s._bar.firstChild, { x: line * (n > 1 ? p / (n - 1) : 1) });
          gsap.set(s._rig, {
            xPercent: -50, yPercent: -50, transformPerspective: 2200,
            x: gone ? d * w * 1.5 : d * w * 0.78,
            y: gone ? ad * w * 0.06 : 0,
            z: gone ? ad * 260 : -ad * 420,
            rotationZ: gone ? d * 8 : 0,
            rotationY: (gone ? ad * 34 : -Math.min(ad, 2) * 26) + tilt.y,
            rotationX: tilt.x,
            opacity: gone ? Math.min(1, (1.05 - ad) * 3) : Math.min(1, 3.2 - ad),
            '--dim': gone ? 0 : Math.min(0.6, ad * 0.42)
          });
          gsap.set(s._phone, { yPercent: gone ? 0 : Math.min(1, ad * 1.4) * 40, opacity: gone ? 1 : Math.max(0, 1 - ad * 1.6) });
        });
        var a = Math.round(p);
        if (a !== active) {
          active = a;
          slides.forEach(function (s, i) {
            s.classList.toggle('is-active', i === a);
            s._screens.forEach(function (sc) { hold(sc, i !== a); });
          });
        }
      };

      measure();
      var st = ST.create({
        trigger: pin,
        start: 'top top',
        end: '+=' + Math.round((n - 1) * window.innerHeight * 0.7),
        pin: pin,
        scrub: 0.6,
        snap: n > 1 ? { snapTo: 1 / (n - 1), duration: { min: 0.25, max: 0.7 }, ease: 'power2.inOut', delay: 0.08 } : false,
        invalidateOnRefresh: true,
        onUpdate: function (self) { place(self.progress * (n - 1)); },
        onRefresh: function (self) { measure(); place(self.progress * (n - 1)); }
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
        slides.forEach(function (s) { s.style.visibility = s._rig.style.zIndex = s._copy.style.clipPath = ''; gsap.set([s._rig, s._name, s._phone], { clearProps: 'all' }); s.classList.remove('is-active'); s._screens.forEach(function (sc) { hold(sc, false); }); });
      };
    });

    // Phones and tablets: swipe from room to room; each project turns to face you as it reaches the middle.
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
        var a = Math.max(0, Math.min(slides.length - 1, Math.round(track.scrollLeft / slides[0].offsetWidth)));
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
      gsap.from(slides.slice(0, 2), { x: function (i) { return window.innerWidth * (i ? 0.5 : 0.25); }, duration: 1.3, ease: 'expo.out', scrollTrigger: once(track, 'top 85%') });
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

  /* 3. The index: names rise out of their lines; on a mouse, a live preview follows the cursor and the row
     fills with the client's colour from the side the cursor came in; on touch it fills as it is read */
  rows.forEach(function (r) {
    B.near(r, function () {
      gsap.from(r.querySelectorAll('.wk-row__link > *'), { y: 60, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.07, clearProps: 'transform,opacity', scrollTrigger: once(r, 'top 94%') });
    });
    if (!fine) { ST.create({ trigger: r, start: 'top 58%', end: 'bottom 58%', toggleClass: 'is-on' }); return; }
    var side = function (e) { var b = r.getBoundingClientRect(); r.style.setProperty('--from', e.clientY < b.top + b.height / 2 ? '0%' : '100%'); };
    r.addEventListener('mouseenter', side);
    r.addEventListener('mouseleave', side);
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
