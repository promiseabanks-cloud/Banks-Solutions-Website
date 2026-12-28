/* Homepage choreography. Start states are set here (or under .js-motion), so the page reads in full
   without JS. The through-line is one yellow dot: it lands as the headline's full stop, carries an
   enquiry through the four stops, runs down the process rail and opens the closing call. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var $ = function (s, el) { return (el || document).querySelector(s); };
  var $$ = function (s, el) { return Array.prototype.slice.call((el || document).querySelectorAll(s)); };
  var root = document.documentElement;
  var film = !!gsap && !!ST && root.classList.contains('js-film');
  // The same two layouts as in home.css
  var UPRIGHT = '(max-width: 899px), (max-width: 1080px) and (orientation: portrait)';
  var WIDE = '(min-width: 1081px), (min-width: 900px) and (orientation: landscape)';

  /* ---------- The visitor's own world: typing a business name fills the wall with it ----------
     Works without motion too, only the paint then changes at once. The name stays in this browser until
     they send the brief at /start/ (start.js picks it up there). */
  var you = $('.h-world--you');
  var own = you && (function () {
    var field = $('#h-name');
    var wall = $('.h-pic', you);
    var big = $('.h-you span', you);
    var paint = $('.h-paint', you);
    var ask = $('.h-chat__q', you);
    var index = $('.h-index');
    var ink = 'var(--b-ink)';
    var white = 'var(--b-white)';
    var shades = [['#FF9EC4', ink], ['#1F4FE0', white], ['#FF6A3D', ink], ['#0B7A4B', white], ['#9AD7F5', ink], ['#B0133A', white], ['#F5B72E', ink]];
    var shown = -1;
    var tour = null;

    var fit = function () {
      var room = wall.clientWidth;
      var tall = window.matchMedia(UPRIGHT).matches;
      var text = big.textContent.replace(/\n/g, ' ');
      // A long name goes on two lines, broken at the space nearest the middle.
      if (text.length > (tall ? 9 : 17)) {
        var mid = text.length / 2;
        var gap = -1;
        for (var k = 0; k < text.length; k++) if (text[k] === ' ' && Math.abs(k - mid) < Math.abs(gap - mid)) gap = k;
        if (gap > 0) text = text.slice(0, gap) + '\n' + text.slice(gap + 1);
      }
      big.textContent = text;
      big.style.fontSize = '100px';
      var most = wall.clientHeight * (tall ? 0.16 : 0.27) * (text.indexOf('\n') > 0 ? (tall ? 0.78 : 0.52) : 1);
      big.style.fontSize = Math.min(room * 0.93 / big.offsetWidth * 100, most) + 'px';
    };
    var dress = function (set, named) {
      you.style.setProperty('--k', set[1]);
      if (film) index.style.color = set[1];
      you.classList.toggle('is-named', named);
    };
    var show = function (name, shade) {
      big.textContent = name || 'Your name here';
      fit();
      ask.textContent = name ? 'Hi, is ' + name + ' open on Saturday?' : 'Hi, are you open on Saturday?';
      if (shown === shade) return;
      shown = shade;
      var set = shades[shade] || [white, ink];
      if (!film) { you.style.setProperty('--f', set[0]); dress(set, shade > -1); return; }
      var from = 'circle(0% at 56% 62%)';
      gsap.killTweensOf(paint);
      gsap.set(paint, { '--p': set[0] });
      gsap.fromTo(paint, { clipPath: from }, { clipPath: 'circle(80% at 56% 62%)', duration: 0.75, ease: 'power2.inOut', onComplete: function () { you.style.setProperty('--f', set[0]); gsap.set(paint, { clipPath: from }); } });
      gsap.delayedCall(0.22, function () { if (shown === shade) dress(set, shade > -1); });
    };
    // Until they type, a few kinds of business show the idea.
    var stop = function () { if (tour) { tour.kill(); tour = null; } };
    var start = function () {
      if (tour || field.value) return;
      tour = gsap.timeline({ onComplete: function () { show('', -1); } });
      ['bakery', 'law firm', 'salon', 'clinic'].forEach(function (s, i) {
        tour.add(function () { show('your ' + s, i); big.textContent = 'Your ' + s; fit(); }, i * 1.9 + 0.3);
      });
      tour.to({}, { duration: 1.9 });
    };
    field.addEventListener('focus', function () { stop(); if (!field.value) show('', -1); });
    field.addEventListener('input', function () {
      stop();
      var name = field.value.replace(/\s+/g, ' ').trim();
      show(name, name ? name.toUpperCase().charCodeAt(0) % shades.length : -1);
    });
    field.form.addEventListener('submit', function () { try { sessionStorage.setItem('banks-name', field.value.trim()); } catch (err) {} });
    return { fit: fit, start: start, stop: stop };
  })();

  if (!gsap || B.reduce) return;

  var once = function (trigger, start) { return { trigger: trigger, start: start || 'top 82%', once: true }; };

  /* ---------- 1. Hero: he walks from world to world ---------- */
  var hero = $('.h-hero');
  var stage = $('.h-stage');
  var man = $('.h-man');
  var worlds = $$('.h-world');
  var mm = gsap.matchMedia();

  // Pictures start at card size. The full-screen ones are fetched once the page has settled, or at the first scroll.
  var grown = false;
  var grow = function () {
    if (grown) return;
    grown = true;
    window.removeEventListener('scroll', grow);
    $$('.h-pic picture').forEach(function (p) {
      $('img', p).decoding = 'sync'; // the small one stays up until the large one can be painted
      $$('source, img', p).forEach(function (s) { s.sizes = s.closest('.h-world--bimbo') ? '(max-width:899px) 84vw, 48vw' : s.closest('.h-world--1904') ? '(max-width:899px) 34vw, 18vw' : '100vw'; });
    });
  };
  if (hero) {
    window.addEventListener('scroll', grow, { passive: true });
    window.addEventListener('load', function () { setTimeout(grow, 2500); });
  }

  if (hero && film) (function () {
    var intro = $('.h-intro');
    var index = $('.h-index');
    var marks = $$('a', index);
    var ask = $('.h-ask');
    var askText = $('span', ask);
    var stop = $('.h-stop');
    var dot = $('.h-dot');
    var tl = null;
    var BEAT = 2; // one story: opening, then reading
    var at = function (i) { return 0.15 + i * BEAT; };

    /* The introduction makes way for the picture on a phone and follows the film there */
    var more = document.createElement('div');
    more.className = 'h-more b-wrap';
    mm.add(UPRIGHT, function () {
      var moved = [$('.h-lede', intro), $('.h-actions .b-more', intro), $('.h-assure', intro)];
      var homes = moved.map(function (el) { return [el.parentNode, el.nextSibling]; });
      moved.forEach(function (el) { more.appendChild(el); });
      hero.after(more);
      return function () { moved.slice().reverse().forEach(function (el, i) { var h = homes[moved.length - 1 - i]; h[0].insertBefore(el, h[1]); }); more.remove(); };
    });

    /* He steps in, the cards slide in behind him (CSS moves them, so a busy phone keeps it smooth) */
    var enter = function () { hero.classList.add('is-in'); };
    var face = $('img', man);
    if (face.decode) face.decode().then(enter, enter);
    setTimeout(enter, 1200);

    /* His question waits with a dot on it. The dot jumps to the end of the headline: one more enquiry
       that counts, and the last letters feel it land. */
    var chars = window.SplitText ? window.SplitText.create('.h-title b', { type: 'chars', aria: 'none' }).chars.filter(function (c) { return !c.closest('.h-stop'); }).reverse() : [];
    stop = $('.h-stop');
    var spot = function (el, fx, fy) {
      var s = stage.getBoundingClientRect();
      var r = el.getBoundingClientRect();
      return { x: r.left - s.left + r.width * fx, y: r.top - s.top + r.height * fy };
    };
    var lines = ['Hello, are you open today?', 'How much for 50 pieces?', 'Can I book for Friday?'];
    var hello = gsap.timeline({ delay: 1.1 });
    lines.forEach(function (line, n) {
      var t = n * 4.2;
      hello.add(function () { askText.textContent = line; }, t);
      hello.fromTo(ask, { scale: 0.5, opacity: 0, transformOrigin: '0% 100%' }, { scale: 1, opacity: 1, duration: 0.55, ease: 'back.out(1.7)' }, t + 0.02);
      hello.add(function () {
        var size = stop.offsetWidth;
        var a = spot(ask, 1, 0);
        var b = spot(stop, 0.5, 0.5);
        a.x -= size * 0.35; a.y += size * 0.25;
        if (window.scrollY > 4) return;
        gsap.timeline()
          .set(dot, { width: size, height: size, xPercent: -50, yPercent: -50, x: a.x, y: a.y, scale: 0, autoAlpha: 1 })
          .to(dot, { scale: 1, duration: 0.4, ease: 'back.out(3)' })
          .to(dot, { x: b.x, duration: 0.72, ease: 'sine.inOut' }, 0.95)
          .to(dot, { y: Math.min(a.y, b.y) - stage.clientHeight * 0.07, duration: 0.26, ease: 'sine.out' }, 0.95)
          .to(dot, { y: b.y, duration: 0.46, ease: 'sine.in' }, 1.21)
          .set(dot, { autoAlpha: 0 }, 1.67)
          .fromTo(stop, { scaleX: 1.6, scaleY: 0.55, yPercent: 24 }, { scaleX: 1, scaleY: 1, yPercent: 0, duration: 0.8, ease: 'elastic.out(1.2, 0.4)', immediateRender: false }, 1.67)
          .to(chars, { y: function (i) { return -(0.2 - i * 0.03) * size * 5; }, duration: 0.18, ease: 'power2.out', stagger: 0.02 }, 1.66)
          .to(chars, { y: 0, duration: 0.6, ease: 'bounce.out', stagger: 0.02 }, 1.85);
      }, t + 0.5);
      if (n < lines.length - 1) hello.to(ask, { scale: 0.5, opacity: 0, duration: 0.25, ease: 'power2.in' }, t + 3.9);
    });

    var build = function (wide) {
      var W = stage.clientWidth;
      var H = stage.clientHeight;
      var R = parseFloat(getComputedStyle(stage).getPropertyValue('--cr')) || 20;
      var cards = worlds.map(function (w) { var c = $('.h-card', w); return { x: c.offsetLeft, y: c.offsetTop, w: c.offsetWidth, h: c.offsetHeight }; });
      var step = cards[1].x - cards[0].x;
      // The next world looks in from the right edge while this one is open.
      var edge = W - (wide ? Math.min(W * 0.045, 80) : 22);
      var stand = wide ? [-0.055, -0.08, -0.06, 0.1] : [0, -0.02, 0, 0.02];
      var strides = wide ? 4 : 3;

      tl = gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom bottom', scrub: 0.6 } });

      tl.to(intro.children, { y: -H * 0.16, opacity: 0, duration: 0.42, ease: 'power2.in', stagger: 0.035 }, 0)
        .set(intro, { visibility: 'hidden' }, 0.62)
        .to(ask, { opacity: 0, y: -20, duration: 0.15 }, 0.02)
        .fromTo(index, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.25 }, 0.85);

      worlds.forEach(function (w, i) {
        var t = at(i);
        var c = cards[i];
        var pic = $('.h-pic', w);
        var scene = $('.h-scene', w);
        var card = $('.h-card', w);
        var say = $('.h-say', w);
        var css = getComputedStyle(w);
        var num = function (n) { return parseFloat(css.getPropertyValue(n)); };

        gsap.set(pic, { clipPath: 'inset(' + c.y + 'px ' + (W - c.x - c.w) + 'px ' + (H - c.y - c.h) + 'px ' + c.x + 'px round ' + R + 'px)' });
        gsap.set(scene, { x: c.x + c.w / 2 - num('--fx') * num('--fs') * W, y: c.y + c.h / 2 - num('--fy') * num('--fs') * H, scale: num('--fs'), transformOrigin: '0 0' });

        // Waiting: each opening brings the next card to the edge.
        for (var k = 0; k < i; k++) tl.to([pic, card], { x: edge + (i - k - 1) * step - c.x, duration: 0.9, ease: 'power2.inOut' }, at(k));

        // Opening
        tl.to(pic, { x: 0, clipPath: 'inset(0px 0px 0px 0px round 0px)', duration: 1, ease: 'power2.inOut' }, t)
          .to(scene, { x: 0, y: 0, scale: 1, duration: 1, ease: 'power2.inOut' }, t)
          .to(card, { autoAlpha: 0, duration: 0.2 }, t + 0.02);

        // He walks over: the shoulders rise and fall with each step.
        tl.to(man, { x: W * stand[i], y: w === you ? H * (wide ? 0.08 : -0.12) : 0, scale: w === you && !wide ? 1.2 : 1, transformOrigin: '50% 0%', duration: 1, ease: 'sine.inOut' }, t);
        for (var s = 0; s < strides; s++) {
          var d = 1 / strides;
          tl.to(face, { y: -H * 0.011, rotation: s % 2 ? 0.5 : -0.5, duration: d / 2, ease: 'sine.out' }, t + s * d)
            .to(face, { y: 0, rotation: 0, duration: d / 2, ease: 'sine.in' }, t + s * d + d / 2);
        }

        // The story: who, what we built, then his question and the answer to it.
        tl.set(say, { visibility: 'visible' }, t + 0.6);
        var who = $('.h-say__who', w);
        if (who) tl.from(who, { y: 26, opacity: 0, duration: 0.3, ease: 'power2.out' }, t + 0.6);
        tl.from(B.split($('.h-say__line', w), 'lines'), { yPercent: 112, duration: 0.42, ease: 'power3.out', stagger: 0.07 }, t + 0.62);
        var q = $('.h-chat__q', w);
        var a = $('.h-chat__a', w);
        tl.from(q, { scale: 0.6, opacity: 0, transformOrigin: wide ? '100% 100%' : '0% 100%', duration: 0.24, ease: 'back.out(1.6)' }, t + 0.98)
          .fromTo(q, { '--wait': 0 }, { '--wait': 1, duration: 0.12 }, t + 1.12)
          .from(a, { scale: 0.6, opacity: 0, transformOrigin: wide ? '0% 100%' : '100% 100%', duration: 0.24, ease: 'back.out(1.6)' }, t + 1.3)
          .to(q, { '--wait': 0, duration: 0.1 }, t + 1.32)
          .from($$('.h-say__foot, .h-name', w), { opacity: 0, y: 12, duration: 0.18, stagger: 0.05 }, w === you ? t + 0.95 : t + 1.44);

        tl.fromTo(marks[i], { '--p': 0 }, { '--p': 1, duration: BEAT }, i ? t : 0.15)
          .set(index, { color: css.getPropertyValue('--k').trim() }, t + (i ? 0.55 : 0));
      });
      // 1904: the farm comes up last, the book and the cup turn, and the suds blow up one by one.
      var n = worlds[1];
      tl.from($('.n-col--farm', n), { yPercent: 100, duration: 0.7, ease: 'power2.out' }, at(1) + 0.3)
        .to($('.n-col--kids img', n), { rotation: 9, y: -H * 0.03, duration: BEAT }, at(1))
        .to($('.n-col--cafe img', n), { rotation: -8, y: H * 0.03, duration: BEAT }, at(1))
        .from($$('.n-suds circle', n), { scale: 0, transformOrigin: '50% 50%', duration: 0.5, ease: 'back.out(1.8)', stagger: 0.09 }, at(1) + 0.75)
        .to($$('.n-suds circle', n), { y: function (i) { return -H * (0.02 + (i % 3) * 0.02); }, duration: 1.2 }, at(1) + 0.9);
      // Bimbo Mesele: the clock runs to midnight.
      gsap.set('.m-hour, .m-min', { svgOrigin: '100 100' });
      tl.fromTo('.m-hour', { rotation: -77 }, { rotation: 2, duration: 1.4, ease: 'power1.out' }, at(2) + 0.1)
        .fromTo('.m-min', { rotation: -924 }, { rotation: 24, duration: 1.4, ease: 'power1.out' }, at(2) + 0.1);
      tl.to({}, { duration: 0.01 }, at(worlds.length) - 0.01);
      own.fit();
      ST.create({ trigger: hero, start: function () { return 'top top-=' + (hero.offsetHeight - H) * (at(3) + 0.8) / tl.duration(); }, end: 'bottom center', onToggle: function (self) { if (self.isActive) own.start(); else own.stop(); } });
    };

    /* The cards and the index are the same stories: a click scrolls the film to one */
    var goTo = function (i) {
      var travel = hero.offsetHeight - stage.offsetHeight;
      B.scrollTo(hero.getBoundingClientRect().top + window.scrollY + travel * (at(i) + 1.55) / tl.duration());
    };
    var link = function (els) { els.forEach(function (a, i) { a.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); goTo(i); }); }); };
    link(worlds.map(function (w) { return $('.h-card', w); }));
    link(marks);

    [true, false].forEach(function (wide) {
      mm.add(wide ? WIDE : UPRIGHT, function () {
        var ctx = null;
        var w = window.innerWidth;
        var h = window.innerHeight;
        var wait;
        var make = function () {
          if (ctx) ctx.revert();
          // A phone turned on its side has no height for a film: it gets the plain panels.
          var low = window.innerHeight <= 480 && window.innerWidth > window.innerHeight;
          root.classList.toggle('js-film', !low);
          ctx = low ? null : gsap.context(function () { build(wide); });
        };
        var again = function () {
          clearTimeout(wait);
          // A phone's address bar changes the height all the time: only a real change is measured again.
          wait = setTimeout(function () { if (Math.abs(window.innerWidth - w) < 2 && (!wide || Math.abs(window.innerHeight - h) < 2)) return; w = window.innerWidth; h = window.innerHeight; make(); ST.sort(); ST.refresh(); }, 180);
        };
        make();
        window.addEventListener('resize', again);
        return function () { window.removeEventListener('resize', again); clearTimeout(wait); if (ctx) ctx.revert(); };
      });
    });
    // Line breaks move when the web font arrives.
    if (document.fonts && document.fonts.status !== 'loaded') document.fonts.ready.then(function () { window.dispatchEvent(new Event('resize')); });

    ST.create({ trigger: hero, start: 'top top-=4', end: 'max', onEnter: function () { hello.pause(); gsap.set(dot, { autoAlpha: 0 }); }, onLeaveBack: function () { hello.play(); } });
  })();

  if (!ST) return;

  /* ---------- 2. Marquee: drifts on its own, runs faster (and backwards) with the scroll ---------- */
  var mq = $('.h-marquee');
  if (mq) {
    // One line instead of a wrapped list: done at once, because it changes the height of the page.
    $$('.h-marquee__dupe', mq).forEach(function (li) { li.hidden = false; });
    mq.classList.add('is-running');
  }
  B.near(mq, function () {
    var loop = gsap.to($('.h-marquee__track', mq), { xPercent: -50, duration: B.lite ? 60 : 44, ease: 'none', repeat: -1 });
    var lean = !B.lite && gsap.quickTo($('.h-marquee__track', mq), 'skewX', { duration: 0.5 });
    ST.create({
      trigger: mq, start: 'top bottom', end: 'bottom top',
      onToggle: function (self) { loop.paused(!self.isActive); },
      onUpdate: B.lite ? null : function (self) {
        var dir = self.direction < 0 ? -1 : 1;
        var v = self.getVelocity();
        lean(gsap.utils.clamp(-10, 10, v / -260));
        gsap.to(loop, { timeScale: dir * Math.min(6, Math.max(1, Math.abs(v) / 300)), duration: 0.3, overwrite: true, onComplete: function () { lean(0); gsap.to(loop, { timeScale: dir, duration: 1.2 }); } });
      }
    });
    mq.addEventListener('mouseenter', function () { gsap.to(loop, { timeScale: 0.2, duration: 0.6 }); });
    mq.addEventListener('mouseleave', function () { gsap.to(loop, { timeScale: 1, duration: 0.6 }); });
  });

  /* ---------- 3. Work: recordings play only while their project is on screen ---------- */
  var jobs = $$('.h-job');
  if (jobs.length && 'IntersectionObserver' in window && !B.lite) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        var box = e.target;
        var v = $('video', box);
        if (e.isIntersecting) {
          if (!box.offsetWidth) return;
          if (!v) {
            v = document.createElement('video');
            v.muted = true; v.loop = true; v.playsInline = true; v.setAttribute('aria-hidden', 'true'); v.tabIndex = -1;
            v.src = box.getAttribute('data-film');
            v.style.opacity = 0;
            v.addEventListener('playing', function () { v.style.opacity = 1; }, { once: true });
            box.appendChild(v);
          }
          var p = v.play();
          if (p) p.catch(function () {});
        } else if (v) v.pause();
      });
    }, { threshold: 0.35 });
    $$('.h-job [data-film]').forEach(function (el) { if (el.getAttribute('data-film')) io.observe(el); });
  }
  jobs.forEach(function (job, i) { B.near(job, function () {
    var name = $('.h-job__name', job);
    gsap.timeline({ scrollTrigger: once(job, 'top 58%') })
      .from(B.split(name), { yPercent: 105, duration: 1.1, ease: 'expo.out', stagger: 0.07 }, 0)
      .from($$('.h-job__field, .h-job__lede, .h-job__go', job), { y: 30, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.07 }, 0.15);
    if (B.lite) return;
    // The screens slide in with the scroll, computer first, phone from below.
    gsap.fromTo($('.h-job__desk', job), { xPercent: 26, rotation: 3 }, { xPercent: 0, rotation: 0, ease: 'none', scrollTrigger: { trigger: job, start: 'top bottom', end: 'top 8%', scrub: true } });
    gsap.fromTo($('.h-job__phone', job), { yPercent: 70, rotation: -10 }, { yPercent: 0, rotation: 0, ease: 'none', scrollTrigger: { trigger: job, start: 'top 80%', end: 'top 4%', scrub: true } });
    // As the next project covers it, this one sinks back.
    if (jobs[i + 1]) gsap.fromTo($('.h-job__in', job), { scale: 1, opacity: 1 }, { scale: 0.92, opacity: 0.35, ease: 'none', immediateRender: false, scrollTrigger: { trigger: jobs[i + 1], start: 'top bottom', end: 'top top', scrub: true } });
  }); });

  /* ---------- 4. The problem: loose scraps come in off their angles and stack into one list ---------- */
  var scraps = $$('.h-scrap');
  var box = $('.h-scraps');
  B.near(box, function () {
    var loose = [[-0.2, -0.3, -11], [0.3, -0.55, 13], [-0.34, 0.7, 9], [0.34, 0.25, -15], [-0.1, 1.15, 12]];
    var k = window.innerWidth < 1000 ? 0.3 : 1;
    gsap.fromTo(box, { backgroundColor: 'rgba(11,59,64,0)' }, { backgroundColor: 'rgba(11,59,64,1)', ease: 'power2.in', scrollTrigger: { trigger: box, start: 'top 55%', end: 'top 22%', scrub: true } });
    scraps.forEach(function (s, i) {
      gsap.from(s, {
        x: function () { return loose[i][0] * box.offsetWidth * k; },
        y: function () { return loose[i][1] * box.offsetHeight * 0.42 * (k === 1 ? 1 : 0.5); },
        rotation: loose[i][2] * 1.6, scale: 1.12, ease: 'power2.inOut',
        scrollTrigger: { trigger: box, start: k === 1 ? 'top 108%' : 'top 96%', end: 'top 26%', scrub: 0.5, invalidateOnRefresh: true }
      });
    });
  });

  /* ---------- 5. Six banks: pinned, scrolls sideways on large screens ---------- */
  var section = $('.h-build');
  // What each drawing does as its panel arrives.
  var play = function (bank) {
    var art = $('.a', bank);
    var tl = gsap.timeline({ paused: true });
    if (!art) return tl;
    var pops = $$('.a-pop', art);
    if (pops.length) tl.from(pops, { scale: 0, transformOrigin: '50% 50%', duration: 0.7, ease: 'back.out(1.7)', stagger: 0.07 }, 0);
    var drops = $$('.a-drop', art);
    if (drops.length) tl.from(drops, { y: -320, opacity: 0, duration: 0.7, ease: 'bounce.out', stagger: 0.09 }, 0.35);
    var line = $('.a-draw', art);
    if (line) { var len = line.getTotalLength(); tl.fromTo(line, { strokeDasharray: len, strokeDashoffset: len }, { strokeDashoffset: 0, duration: 1.7, ease: 'power2.inOut' }, 0.1); }
    var bars = $$('.a-grow', art);
    if (bars.length) tl.from(bars, { scaleY: 0, transformOrigin: '50% 100%', duration: 0.9, ease: 'elastic.out(1, 0.6)', stagger: 0.05 }, 0);
    var you = $('.a-you', art);
    if (you) tl.fromTo(you, { y: 176 }, { y: 0, duration: 1.1, ease: 'expo.inOut' }, 0.5).from($$('.a-res', art), { y: -88, duration: 0.8, ease: 'expo.inOut', stagger: 0.1 }, 0.62);
    return tl;
  };
  if (section) {
    var track = $('.h-build__track', section);
    var bar = $('.h-build__bar span', section);
    var banks = $$('.h-bank', section);
    mm.add('(min-width: 981px)', function () {
      if (B.lite) return;
      section.classList.add('is-horizontal');
      var dist = function () { return Math.max(0, track.scrollWidth - window.innerWidth); };
      var span = { trigger: section, start: 'top top', end: function () { return '+=' + dist(); }, invalidateOnRefresh: true };
      var run = gsap.to(track, { x: function () { return -dist(); }, ease: 'none', scrollTrigger: Object.assign({ pin: true, scrub: 0.8, anticipatePin: 1 }, span) });
      gsap.fromTo(bar, { scaleX: 0 }, { scaleX: 1, ease: 'none', scrollTrigger: Object.assign({ scrub: true }, span) });
      banks.forEach(function (bank, i) {
        var tl = play(bank);
        if (i < 2) ST.create({ trigger: section, start: 'top 55%', once: true, onEnter: function () { gsap.delayedCall(i * 0.25, function () { tl.play(); }); } });
        else ST.create({ trigger: bank, containerAnimation: run, start: 'left 82%', once: true, onEnter: function () { tl.play(); } });
        // The drawing drifts against the run for depth.
        gsap.fromTo($('.h-bank__art', bank), { xPercent: 9 }, { xPercent: -5, ease: 'none', scrollTrigger: { trigger: bank, containerAnimation: run, start: 'left right', end: 'right left', scrub: true } });
      });
      gsap.from(track, { xPercent: 14, duration: 1.5, ease: 'expo.out', scrollTrigger: once(section, 'top 60%') });
      return function () { section.classList.remove('is-horizontal'); gsap.set(track, { clearProps: 'transform' }); };
    });
    mm.add(B.lite ? '(min-width: 1px)' : '(max-width: 980px)', function (self) {
      var off = banks.map(function (bank) {
        return B.near(bank, function () {
          self.add(function () {
            var tl = play(bank);
            gsap.from($('.h-bank__in', bank), { y: 60, duration: 0.9, ease: 'expo.out', scrollTrigger: Object.assign(once(bank, 'top 88%'), { onEnter: function () { tl.play(); } }) });
          });
        });
      });
      return function () { off.forEach(function (f) { f(); }); };
    });
  }

  /* ---------- 6. Numbers roll like a counter ---------- */
  $$('[data-roll]').forEach(function (el, n) { B.near(el, function () {
    var text = el.textContent.trim();
    el.setAttribute('aria-label', text);
    el.setAttribute('role', 'text');
    el.textContent = '';
    var strips = [];
    text.split('').forEach(function (ch) {
      if (!/\d/.test(ch)) { var s = document.createElement('span'); s.textContent = ch; s.setAttribute('aria-hidden', 'true'); el.appendChild(s); return; }
      var win = document.createElement('span');
      win.className = 'h-roll';
      win.setAttribute('aria-hidden', 'true');
      var strip = document.createElement('span');
      var steps = 10 + Number(ch);
      for (var i = 0; i <= steps; i++) { var d = document.createElement('i'); d.textContent = i % 10; strip.appendChild(d); }
      win.appendChild(strip);
      el.appendChild(win);
      strips.push([strip, steps]);
    });
    strips.forEach(function (s, i) {
      gsap.fromTo(s[0], { y: 0 }, { y: function () { return -s[1] * s[0].firstChild.offsetHeight; }, duration: 1.9 + i * 0.35, ease: 'expo.inOut', delay: (n % 4) * 0.1, scrollTrigger: once(el, 'top 88%') });
    });
  }); });
  // Type is set in viewport units, so a resize after the roll would leave the strip between digits.
  window.addEventListener('resize', function () {
    $$('.h-roll > span').forEach(function (s) { if (parseFloat(gsap.getProperty(s, 'y')) < -4) gsap.set(s, { y: -(s.children.length - 1) * s.firstChild.offsetHeight }); });
  });

  /* ---------- 7. Process: the dot runs down the rail, each number lights as it passes ---------- */
  var rail = $('.h-steps__rail');
  if (rail) B.near($('.h-process'), function () {
    var way = { trigger: '.h-steps', start: 'top 58%', end: 'bottom 62%', scrub: 0.4, invalidateOnRefresh: true };
    gsap.fromTo('.h-steps__fill', { scaleY: 0 }, { scaleY: 1, ease: 'none', scrollTrigger: way });
    gsap.fromTo('.h-steps__dot', { y: function () { return -rail.offsetHeight; } }, { y: 0, ease: 'none', scrollTrigger: Object.assign({}, way) });
    $$('.h-step').forEach(function (step) {
      ST.create({ trigger: step, start: 'top 58%', end: 'max', onToggle: function (self) { step.classList.toggle('is-on', self.isActive || self.progress > 0); } });
      gsap.from(step.children[1].children, { x: 60, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: once(step, 'top 80%') });
      gsap.from($('.h-step__num', step), { yPercent: 50, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: once(step, 'top 82%') });
    });
    gsap.from('.h-process__head > :not(h2)', { y: 30, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: once('.h-process', 'top 70%') });
  });

  /* ---------- 8. Products: the blocks swing up, then the assistant has its conversation ---------- */
  B.near($('.h-products'), function () {
    gsap.from('.h-product', { y: 120, rotation: function (i) { return [-3, 4, -4][i]; }, duration: 1.3, ease: 'expo.out', stagger: 0.12, clearProps: 'transform', scrollTrigger: once('.h-products__grid', 'top 88%') });
    gsap.from('.h-talk p', { y: 24, scale: 0.8, opacity: 0, transformOrigin: function (i) { return i ? '0% 100%' : '100% 100%'; }, duration: 0.6, ease: 'back.out(1.6)', stagger: 0.75, delay: 0.5, scrollTrigger: once('.h-talk', 'top 82%') });
  });
})();
