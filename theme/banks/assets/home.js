/* Homepage choreography. Start states are set here (or under .js-motion), so the page reads in full
   without JS. The through-line is one yellow dot, an enquiry waiting for an answer: it lands as the
   headline's full stop and the wall takes a new colour, then carries on down the page. */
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

  /* ---------- The clocks: the time in each country now, kept up to date ---------- */
  var numbers = $('.h-numbers');
  var times = numbers && window.Intl && (function () {
    var list = $$('.h-clock', numbers);
    var read = function (c) {
      var p = {};
      new Intl.DateTimeFormat('en-GB', { timeZone: c.getAttribute('data-zone'), hour: 'numeric', minute: 'numeric', hourCycle: 'h23' }).formatToParts(new Date()).forEach(function (x) { p[x.type] = +x.value; });
      return { h: p.hour, m: p.minute, hour: (p.hour % 12) * 30 + p.minute / 2, minute: p.minute * 6 };
    };
    var set = function () {
      list.forEach(function (c) {
        var t = read(c);
        $('.is-h', c).style.transform = 'rotate(' + t.hour + 'deg)';
        $('.is-m', c).style.transform = 'rotate(' + t.minute + 'deg)';
        $('.h-clock__time', c).textContent = (t.h % 12 || 12) + ':' + (t.m < 10 ? '0' : '') + t.m + (t.h < 12 ? ' am' : ' pm');
        c.classList.toggle('is-night', t.h < 6 || t.h > 18);
      });
      setTimeout(set, 60050 - Date.now() % 60000);
    };
    try { read(list[0]); } catch (err) { return null; }
    $$('.is-s', numbers).forEach(function (s) { s.style.animationDelay = '-' + (Date.now() % 60000) / 1000 + 's'; });
    set();
    numbers.classList.add('is-ticking');
    if (window.IntersectionObserver) new IntersectionObserver(function (e) { numbers.classList.toggle('is-near', e[0].isIntersecting); }).observe(numbers);
    return { read: read };
  })();

  /* ---------- The assistant's card: ask it one of three things. All of it is written in the page ---------- */
  var talk = $('.h-talk');
  var chat = talk && (function () {
    var log = $('.h-talk__log', talk);
    var asks = $('.h-talk__asks', talk);
    var buttons = $$('button', asks);
    var calm = !gsap || B.reduce;
    var next = null;
    var say = function (kind, text, label) {
      var p = document.createElement('p');
      p.className = 'h-talk__' + kind;
      if (label) { var b = document.createElement('b'); b.textContent = label; p.appendChild(b); }
      p.appendChild(document.createTextNode(text));
      log.appendChild(p);
      if (!calm) gsap.from(p, { scale: 0.5, opacity: 0, duration: 0.5, ease: 'back.out(1.8)' });
      return p;
    };
    var play = function (b) {
      buttons.forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      clearTimeout(next);
      log.textContent = '';
      say('in', b.textContent);
      var answer = function () { say('out', b.getAttribute('data-a')); };
      var land = function () { say('lead', b.getAttribute('data-n'), b.getAttribute('data-t')); };
      if (calm) { answer(); land(); return; }
      next = setTimeout(function () {
        var dots = say('out h-talk__wait', '');
        next = setTimeout(function () { dots.remove(); answer(); next = setTimeout(land, 900); }, 1000);
      }, 400);
    };
    buttons.forEach(function (b) { b.addEventListener('click', function () { play(b); }); });
    asks.hidden = false;
    log.setAttribute('role', 'log');
    return { log: log, first: function () { play(buttons[0]); } };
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
    var cap = $('.h-cap');
    var tag = $('.h-tag');
    var tags = $$('i', tag);
    var stop = $('.h-stop');
    var dot = $('.h-dot');
    var wash = $('.h-flood');
    var tl = null;
    var BEAT = 2; // one story: opening, then reading
    var at = function (i) { return 0.15 + i * BEAT; };

    /* The introduction makes way for the picture on a phone and follows the film there */
    var more = document.createElement('div');
    more.className = 'h-more b-wrap';
    mm.add(UPRIGHT, function () {
      var lead = $('.h-lead', intro).cloneNode(true); // said again, so the introduction reads whole down here
      lead.setAttribute('aria-hidden', 'true');
      more.appendChild(lead);
      var moved = [$('.h-lede', intro), $('.h-actions .b-more', intro), $('.h-assure', intro)];
      var homes = moved.map(function (el) { return [el.parentNode, el.nextSibling]; });
      moved.forEach(function (el) { more.appendChild(el); });
      hero.after(more);
      return function () { moved.slice().reverse().forEach(function (el, i) { var h = homes[moved.length - 1 - i]; h[0].insertBefore(el, h[1]); }); lead.remove(); more.remove(); };
    });

    /* He steps into the headline and moves "count." over, the cards slide in behind him (CSS moves them, so a
       busy phone keeps it smooth), and the sticker is slapped on his back. */
    var enter = function () {
      if (hero.classList.contains('is-in')) return;
      hero.classList.add('is-in');
      gsap.timeline({ delay: 0.95 })
        .fromTo(tag, { scale: 1.9, opacity: 0, rotation: 9 }, { scale: 1, opacity: 1, rotation: -5, duration: 0.34, ease: 'power3.in' })
        .fromTo(face, { y: 5, rotation: 0.35 }, { y: 0, rotation: 0, duration: 0.5, ease: 'elastic.out(1, 0.4)', immediateRender: false }, 0.34)
        .fromTo(tag, { scaleY: 0.92 }, { scaleY: 1, duration: 0.45, ease: 'elastic.out(1.1, 0.4)', immediateRender: false }, 0.34);
    };
    var face = $('img', man);
    if (face.decode) face.decode().then(enter, enter);
    setTimeout(enter, 1200);

    /* His question waits with a dot on it. The dot jumps to the end of the headline: one more enquiry
       that counts. The last letters feel it land, and the wall takes a new colour from that very spot. */
    var chars = window.SplitText ? window.SplitText.create('.h-title b', { type: 'chars', aria: 'none' }).chars.filter(function (c) { return !c.closest('.h-stop'); }).reverse() : [];
    stop = $('.h-stop');
    var spot = function (el, fx, fy) {
      var s = stage.getBoundingClientRect();
      var r = el.getBoundingClientRect();
      return { x: r.left - s.left + r.width * fx, y: r.top - s.top + r.height * fy };
    };
    var lines = ['Hello, are you open today?', 'How much for 50 pieces?', 'Can I book for Friday?'];
    var walls = ['var(--b-lilac)', 'var(--b-coral)', 'var(--b-sky)'];
    var flood = function (wall) {
      var c = spot(stop, 0.5, 0.5);
      var at = 'px at ' + c.x + 'px ' + c.y + 'px)';
      var far = Math.hypot(Math.max(c.x, stage.clientWidth - c.x), Math.max(c.y, stage.clientHeight - c.y));
      gsap.set(wash, { '--p': wall });
      gsap.fromTo(wash, { clipPath: 'circle(0' + at }, { clipPath: 'circle(' + Math.ceil(far) + at, duration: 1.15, ease: 'power2.inOut', onComplete: function () { hero.style.setProperty('--wall', wall); gsap.set(wash, { clipPath: 'circle(0' + at }); } });
    };
    var hello = gsap.timeline({ delay: 1.5 });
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
          .to(chars, { y: 0, duration: 0.6, ease: 'bounce.out', stagger: 0.02 }, 1.85)
          .add(function () { flood(walls[n]); }, 1.72);
      }, t + 0.5);
      if (n < lines.length - 1) hello.to(ask, { scale: 0.5, opacity: 0, duration: 0.25, ease: 'power2.in' }, t + 3.9);
    });

    /* Setting the whole film up in one go would hold a weak phone up for half a second just after it loads. So
       the cards are put in place first, and the rest is added in small pieces, one per task. Whoever scrolls
       before that is done gets the remainder at once. */
    var jobs = [];
    var pump = 0;
    var finish = function () { while (jobs.length) jobs.shift()(); };
    var spread = function () { if (!jobs.length) return; jobs.shift()(); pump = setTimeout(spread, 0); };

    var build = function (wide) {
      var later = function (fn) { var c = gsap.context(function () {}); jobs.push(function () { c.add(fn); }); return c; };
      var W = stage.clientWidth;
      var H = stage.clientHeight;
      var R = parseFloat(getComputedStyle(stage).getPropertyValue('--cr')) || 20;
      var cards = worlds.map(function (w) { var c = $('.h-card', w); return { x: c.offsetLeft, y: c.offsetTop, w: c.offsetWidth, h: c.offsetHeight }; });
      var step = cards[1].x - cards[0].x;
      // The next world looks in from the right edge while this one is open.
      var edge = W - (wide ? Math.min(W * 0.045, 80) : 22);
      var stand = wide ? [-0.055, -0.08, -0.06, 0.1] : [0, -0.02, 0, 0.02];
      // From his place in the headline to his place in front of a world.
      var from = { x: man.offsetLeft, y: man.offsetTop, h: face.offsetHeight };
      var size = wide ? Math.min(H * 0.91, W * 0.62) : from.h;
      var to = wide ? { x: W * 0.386 - from.x, y: H * 1.09 - size - from.y } : { x: 0, y: 0 };
      var strides = wide ? 4 : 3;

      tl = gsap.timeline({ defaults: { ease: 'none' }, paused: true });

      // The words scroll away like any page. He stays.
      gsap.set(tags.slice(1), { yPercent: 100, visibility: 'visible' });
      tl.to(intro, { y: -H * 0.72, duration: 0.66, ease: 'power1.in' }, 0)
        .set(intro, { visibility: 'hidden' }, 0.7)
        // (said from start to end: at this moment both may still be waiting for him, unseen)
        .fromTo(cap, { autoAlpha: 1 }, { autoAlpha: 0, duration: 0.12, immediateRender: false }, 0.01)
        .fromTo(ask, { opacity: 1, y: 0 }, { opacity: 0, y: -20, duration: 0.15, immediateRender: false }, 0.02)
        .fromTo(index, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.25 }, 0.85);

      var frame = stage.getBoundingClientRect();
      var looks = worlds.map(function (w) {
        var css = getComputedStyle(w);
        // Where the styles put the picture inside its card
        var put = new DOMMatrixReadOnly(getComputedStyle($('.h-scene', w)).transform);
        var words = $('.h-say', w).getBoundingClientRect();
        return { x: put.e, y: put.f, s: put.a, k: css.getPropertyValue('--k').trim(), left: words.left - frame.left, top: words.top - frame.top };
      });
      worlds.forEach(function (w, i) {
        var t = at(i);
        var c = cards[i];
        var look = looks[i];
        var pic = $('.h-pic', w);
        var scene = $('.h-scene', w);
        var card = $('.h-card', w);
        var say = $('.h-say', w);

        gsap.set(pic, { clipPath: 'inset(' + c.y + 'px ' + (W - c.x - c.w) + 'px ' + (H - c.y - c.h) + 'px ' + c.x + 'px round ' + R + 'px)' });
        gsap.set(scene, { x: look.x, y: look.y, scale: look.s, transformOrigin: '0 0' });

        // Waiting: each opening brings the next card to the edge.
        later(function () {
          for (var k = 0; k < i; k++) tl.to([pic, card], { x: edge + (i - k - 1) * step - c.x, duration: 0.9, ease: 'power2.inOut' }, at(k));

          // Opening
          tl.to(pic, { x: 0, clipPath: 'inset(0px 0px 0px 0px round 0px)', duration: 1, ease: 'power2.inOut' }, t)
            .to(scene, { x: 0, y: 0, scale: 1, duration: 1, ease: 'power2.inOut' }, t)
            .to(card, { autoAlpha: 0, duration: 0.2 }, t + 0.02);
        });

        // He walks over: the shoulders rise and fall with each step.
        later(function () {
          var grown = size / from.h * (w === you && !wide ? 1.06 : 1);
          tl.to(man, { x: to.x + W * stand[i], y: to.y + (w === you ? H * (wide ? 0.08 : -0.135) : 0), scale: grown, transformOrigin: '0% 0%', duration: 1, ease: 'sine.inOut' }, t)
            // His sticker turns over: a new customer every time.
            .to(tags[i], { yPercent: -100, duration: 0.2, ease: 'power2.in' }, t + 0.3)
            .to(tags[i + 1], { yPercent: 0, duration: 0.26, ease: 'back.out(1.4)' }, t + 0.42);
          for (var s = 0; s < strides; s++) {
            var d = 1 / strides;
            tl.to(face, { y: -H * 0.011, rotation: s % 2 ? 0.5 : -0.5, duration: d / 2, ease: 'sine.out' }, t + s * d)
              .to(face, { y: 0, rotation: 0, duration: d / 2, ease: 'sine.in' }, t + s * d + d / 2);
          }
        });

        // The story: who, what we built, then his question and the answer to it. The words belong to the new
        // picture and only show where it has arrived, so they never run through the words of the last one.
        later(function () {
          var arrived = function (top, left) { return 'inset(' + (top - look.top) + 'px -3000px -3000px ' + (left - look.left) + 'px)'; };
          tl.set(say, { visibility: 'visible' }, t + 0.6)
            .fromTo(say, { clipPath: arrived(c.y, i ? edge : c.x) }, { clipPath: arrived(0, 0), duration: 1, ease: 'power2.inOut', immediateRender: false }, t);
          var who = $('.h-say__who', w);
          if (who) tl.from(who, { y: 26, opacity: 0, duration: 0.3, ease: 'power2.out' }, t + 0.6);
          tl.from(B.split($('.h-say__line', w)), { yPercent: 112, duration: 0.42, ease: 'power3.out', stagger: 0.025 }, t + 0.62);
        });
        later(function () {
          var q = $('.h-chat__q', w);
          var a = $('.h-chat__a', w);
          tl.from(q, { scale: 0.6, opacity: 0, transformOrigin: wide ? '100% 100%' : '0% 100%', duration: 0.24, ease: 'back.out(1.6)' }, t + 0.98)
            .fromTo(q, { '--wait': 0 }, { '--wait': 1, duration: 0.12 }, t + 1.12)
            .from(a, { scale: 0.6, opacity: 0, transformOrigin: wide ? '0% 100%' : '100% 100%', duration: 0.24, ease: 'back.out(1.6)' }, t + 1.3)
            .to(q, { '--wait': 0, duration: 0.1 }, t + 1.32)
            .from($$('.h-say__foot, .h-name', w), { opacity: 0, y: 12, duration: 0.18, stagger: 0.05 }, w === you ? t + 0.95 : t + 1.44);

          tl.fromTo(marks[i], { '--p': 0 }, { '--p': 1, duration: BEAT }, i ? t : 0.15)
            .set(index, { color: look.k }, t + (i ? 0.66 : 0)); // as the picture's edge runs under it
        });
      });
      // 1904: the farm comes up last, the book and the cup turn, and the suds blow up one by one.
      var n = worlds[1];
      later(function () {
        tl.from($('.n-col--farm', n), { yPercent: 100, duration: 0.7, ease: 'power2.out' }, at(1) + 0.3)
          .to($('.n-col--kids img', n), { rotation: 9, y: -H * 0.03, duration: BEAT }, at(1))
          .to($('.n-col--cafe img', n), { rotation: -8, y: H * 0.03, duration: BEAT }, at(1))
          .from($$('.n-suds circle', n), { scale: 0, transformOrigin: '50% 50%', duration: 0.5, ease: 'back.out(1.8)', stagger: 0.09 }, at(1) + 0.75)
          .to($$('.n-suds circle', n), { y: function (i) { return -H * (0.02 + (i % 3) * 0.02); }, duration: 1.2 }, at(1) + 0.9);
      });
      later(function () {
        // The visitor's own: a blank card, until it opens on a wall with room for a name.
        tl.from($('.h-you span'), { opacity: 0, duration: 0.3 }, at(3) + 0.35);
        // Bimbo Mesele: the clock comes in once her card is open, and runs to midnight.
        tl.from('.m-clock', { opacity: 0, duration: 0.4 }, at(2) + 0.3);
        gsap.set('.m-hour, .m-min', { svgOrigin: '100 100' });
        tl.fromTo('.m-hour', { rotation: -77 }, { rotation: 2, duration: 1.4, ease: 'power1.out' }, at(2) + 0.1)
          .fromTo('.m-min', { rotation: -924 }, { rotation: 24, duration: 1.4, ease: 'power1.out' }, at(2) + 0.1);
        tl.to({}, { duration: 0.01 }, at(worlds.length) - 0.01);
      });
      later(own.fit);
      later(function () {
        ST.create({ animation: tl, trigger: hero, start: 'top top', end: 'bottom bottom', scrub: 0.6 });
        ST.create({ trigger: hero, start: function () { return 'top top-=' + (hero.offsetHeight - H) * (at(3) + 0.8) / tl.duration(); }, end: 'bottom center', onToggle: function (self) { if (self.isActive) own.start(); else own.stop(); } });
        ST.sort();
      });
      if (window.scrollY > 4) finish(); else pump = setTimeout(spread, 60);
    };
    window.addEventListener('scroll', finish, { once: true, passive: true });

    /* The cards and the index are the same stories: a click scrolls the film to one */
    var goTo = function (i) {
      finish();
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
          clearTimeout(pump);
          jobs = [];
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
        return function () { window.removeEventListener('resize', again); clearTimeout(wait); clearTimeout(pump); jobs = []; if (ctx) ctx.revert(); };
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

  /* ---------- 3. Client work: the wheel ----------
     The scroll gives one number, p: which name is in the middle, with fractions while it turns. Names sit
     on a drum around that point; both screens roll to the same project, the computer up, the phone down. */
  var wheel = $('.h-wheel');
  if (wheel && film) B.near(wheel, function () {
    var face = $('.h-wheel__stage', wheel);
    var names = $$('.h-cl', wheel);
    var last = names.length - 1;
    var foot = $('.h-wheel__foot', wheel);
    var field = $('span', foot);
    var go = $('a', foot);
    var STEP = 17 * Math.PI / 180;
    var tall = window.matchMedia(UPRIGHT);

    var screens = [['desk', 1], ['phone', -1]].map(function (s) {
      var view = $('.h-' + s[0] + '__view', wheel);
      return {
        key: s[0], dir: s[1], bar: $('.h-' + s[0] + '__bar span', wheel),
        cells: names.map(function (li) {
          var c = document.createElement('div');
          c.className = 'h-cell';
          c._pic = li.getAttribute('data-' + s[0]);
          c._film = li.getAttribute('data-' + s[0] + '-film');
          view.appendChild(c);
          return c;
        })
      };
    });
    // A picture is fetched when its project is one or two turns away.
    var fetch = function (i) {
      screens.forEach(function (s) {
        var c = s.cells[i];
        if (!c || !c._pic) return;
        var im = document.createElement('img');
        im.alt = '';
        im.decoding = 'async';
        im.src = c._pic;
        c._pic = '';
        c.appendChild(im);
      });
    };

    // Measured with every name at its boldest, so the one in the middle can grow as far as there is room.
    var size = 0;
    var grow = [];
    var measure = function () {
      size = parseFloat(getComputedStyle($('.h-cl__a', wheel)).fontSize);
      var room = tall.matches ? face.clientWidth - 40 : face.clientWidth * 0.49 - names[0].getBoundingClientRect().left - $('.h-phone', wheel).offsetWidth * 0.34 - 16;
      grow = names.map(function (li) {
        var n = $('.h-cl__name', li);
        n.style.fontWeight = 700;
        var k = Math.min(1.95, room / n.offsetWidth);
        n.style.fontWeight = '';
        return k;
      });
    };

    var on = -1;
    var playing = null;
    var rest = null;
    var play = function (i) {
      clearTimeout(rest);
      if (playing) { playing.forEach(function (v) { v.pause(); }); playing = null; }
      if (i < 0) return;
      // Only once somebody stays on a project, so a quick scroll past costs no data.
      rest = setTimeout(function () {
        playing = screens.filter(function (s) { return s.key === 'phone' || !tall.matches; }).map(function (s) {
          var c = s.cells[i];
          var v = c._v;
          if (!v && c._film) {
            v = c._v = document.createElement('video');
            v.muted = true; v.loop = true; v.playsInline = true; v.tabIndex = -1;
            v.addEventListener('playing', function () { v.classList.add('is-on'); }, { once: true });
            v.src = c._film;
            c.appendChild(v);
          }
          if (v) { var p = v.play(); if (p) p.catch(function () {}); }
          return v;
        }).filter(Boolean);
      }, 550);
    };
    var pick = function (i) {
      if (i === on) return;
      var up = i > on ? 1 : -1;
      on = i;
      names.forEach(function (li, n) { li.classList.toggle('is-on', n === i); });
      for (var k = -1; k < 3; k++) fetch(i + k * up);
      go.href = $('a', names[i]).href;
      gsap.fromTo([field].concat(screens.map(function (s) { return s.bar; })), { yPercent: 110 * up }, { yPercent: 0, duration: 0.5, ease: 'expo.out' });
      field.textContent = $('.h-cl__field', names[i]).textContent;
      screens.forEach(function (s) { s.bar.textContent = names[i].getAttribute('data-domain'); });
      if (live) play(i);
    };

    var spin = { in: -2.4 }; // the wheel spins in as the section arrives
    var p = 0;
    var draw = function () {
      var at = p + spin.in;
      // The bigger the name in the middle, the further the others step back.
      var mid = Math.max(0, Math.min(last, Math.round(p)));
      var push = 0.12 + (grow[mid] - 1) * 0.38;
      names.forEach(function (li, i) {
        // The drum has no ends: after the last name comes the first again.
        var d = i - at;
        d -= Math.round(d / names.length) * names.length;
        var a = d * STEP;
        var hid = Math.abs(a) > 1.45;
        li.style.visibility = hid ? 'hidden' : '';
        if (hid) return;
        var near = Math.max(0, 1 - Math.abs(d));
        near = near * near * (3 - 2 * near);
        var R = size * 4.55;
        var y = R * Math.sin(a) + size * push * Math.max(-1, Math.min(1, d));
        li.style.transform = 'translate3d(0,' + y.toFixed(1) + 'px,' + (R * Math.cos(a) - R).toFixed(1) + 'px) rotateX(' + (-a * 57.3).toFixed(2) + 'deg)';
        li.style.opacity = Math.min(1, (1.42 - Math.abs(a)) * 1.7).toFixed(3);
        var n = li._n || (li._n = $('.h-cl__name', li));
        var w = Math.round(400 + near * 300);
        if (li._w !== w) { n.style.fontWeight = w; li._w = w; }
        n.style.transform = near ? 'scale(' + (1 + (grow[i] - 1) * near).toFixed(4) + ')' : '';
      });
      screens.forEach(function (s) {
        s.cells.forEach(function (c, i) {
          var d = i - p;
          var show = d > -1 && d < 1;
          c.style.visibility = show ? 'visible' : 'hidden';
          if (!show) return;
          // The next one slides over; the one before gives way at a third of the speed.
          c.style.zIndex = i;
          c.style.transform = 'translate3d(0,' + ((d > 0 ? d : d * 0.34) * 100 * s.dir).toFixed(2) + '%,0)';
        });
      });
      pick(Math.max(0, Math.min(last, Math.round(p))));
    };

    var live = false;
    measure();
    draw();
    // Each project holds for a moment before the next one turns in.
    var turn = function (raw) {
      var i = Math.min(last, Math.floor(raw));
      var t = gsap.utils.clamp(0, 1, (raw - i - 0.24) / 0.52);
      return Math.min(last, i + t * t * (3 - 2 * t));
    };
    ST.create({
      trigger: wheel, start: 'top top', end: 'bottom bottom', invalidateOnRefresh: true,
      onRefresh: function () { measure(); draw(); },
      onUpdate: function (self) { p = turn(Math.max(0, self.progress * (last + 0.35) - 0.05)); draw(); }
    });
    ST.create({ trigger: wheel, start: 'top 40%', end: 'bottom 60%', onToggle: function (self) { live = self.isActive; play(live ? on : -1); } });
    gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: { trigger: wheel, start: 'top bottom', end: 'top top', scrub: true } })
      .to(spin, { in: 0, ease: 'power2.out', onUpdate: draw }, 0)
      .fromTo('.h-desk', { xPercent: 46, rotation: 5 }, { xPercent: 0, rotation: 0, ease: 'power1.out' }, 0)
      .fromTo('.h-phone', { yPercent: 80, rotation: -12 }, { yPercent: 0, rotation: 0, ease: 'power1.out' }, 0);
    // Reached with the keyboard: the wheel turns to that name.
    names.forEach(function (li, i) {
      $('a', li).addEventListener('focus', function () {
        if (!this.matches(':focus-visible')) return;
        var y = wheel.getBoundingClientRect().top + window.scrollY + (i + 0.1) / (last + 0.35) * (wheel.offsetHeight - face.offsetHeight);
        if (B.lenis) B.lenis.scrollTo(y, { duration: 0.8 }); else window.scrollTo(0, y);
      });
    });
  });

  /* ---------- 4. The problem: everything on the desk is filed into one list ---------- */
  var mess = $('.h-mess__run');
  if (mess && film) B.near(mess, function () {
    var desk = $('.h-mess__stage', mess);
    var scraps = $$('.h-scrap', mess);
    var rows = $$('.h-tidy li', mess);
    var lie = [-9, 8, 5, -12, 11]; // how each one lies, in degrees
    var home = function (el) { var d = desk.getBoundingClientRect(); var r = el.getBoundingClientRect(); return { x: r.left - d.left + r.width / 2, y: r.top - d.top + r.height / 2 }; };
    var spot = function (el) { return { x: el.offsetLeft, y: el.offsetTop }; };

    // Thrown down as the section arrives.
    gsap.set(scraps, { rotation: function (i) { return lie[i]; } });
    gsap.from(scraps.map(function (s) { return s.firstElementChild; }), {
      y: function () { return -desk.clientHeight * 0.9; }, rotation: function (i) { return lie[i] * -4; }, scale: 1.25,
      duration: 0.85, ease: 'expo.out', stagger: 0.09, scrollTrigger: once(mess, 'top 52%')
    });

    gsap.set($$('.h-tidy i', mess), { scale: 0 });
    gsap.set($$('.h-tidy b, .h-tidy li > span', mess), { x: 26, opacity: 0 });
    var tl = gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: { trigger: mess, start: 'top top', end: 'bottom bottom', scrub: 0.4, invalidateOnRefresh: true } });
    tl.fromTo('.h-tidy', { y: function () { return desk.clientHeight * 0.95; } }, { y: 0, duration: 0.24, ease: 'power2.out' }, 0.04);
    scraps.forEach(function (s, i) {
      var t = 0.2 + i * 0.13;
      var row = rows[i];
      var tick = $('i', row);
      var to = function (axis) { return function () { var y = gsap.getProperty('.h-tidy', 'y'); var p = home(tick); if (axis === 'y') p.y -= y; return p[axis] - spot(s)[axis]; }; };
      tl.to(s, { x: to('x'), duration: 0.2, ease: 'sine.inOut' }, t)
        .to(s, { y: to('y'), duration: 0.2, ease: 'power2.in' }, t)
        .to(s, { rotation: 0, scale: 0.12, duration: 0.2, ease: 'power2.in' }, t)
        .set(s, { autoAlpha: 0 }, t + 0.2)
        .to(tick, { scale: 1, duration: 0.09, ease: 'back.out(2.4)' }, t + 0.19)
        .to($$('b, span', row), { x: 0, opacity: 1, duration: 0.1, stagger: 0.015, ease: 'power2.out' }, t + 0.17);
    });
    tl.to({}, { duration: 0.1 });

    // They shift a little under the pointer, each at its own depth.
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      var moves = scraps.map(function (s, i) { var k = 10 + (i * 7) % 16; return [gsap.quickTo(s.firstElementChild, 'x', { duration: 1.1, ease: 'power3.out' }), k]; });
      desk.addEventListener('mousemove', function (e) { var d = e.clientX / window.innerWidth - 0.5; moves.forEach(function (m) { m[0](d * -m[1]); }); });
    }
  });
  if (mess && !film) B.near(mess, function () {
    gsap.from('.h-tidy li', { y: 30, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.08, scrollTrigger: once('.h-tidy', 'top 80%') });
  });

  /* ---------- 5. One enquiry, followed ----------
     The full stop of the headline jumps off and presses Send. Every stop after that opens out of the dot
     like an iris, and the clock in the corner says how little time it all takes. */
  var follow = $('.o-run');
  if (follow) B.near(follow, function () {
    var board = $('.o-stage', follow);
    var stops = $$('.o-scene', follow);
    var web = $('.o-web', follow);
    var typed = $$('[data-type]', web);
    var presses = $$('.o-press', follow);
    var msgs = $$('.o-msg', follow);
    var stages = $$('.o-crm__stages li', follow);
    var clocks = $$('.o-time', follow);
    var hours = clocks.map(function (c) { return c.textContent; });
    var full = $('.o-stop', follow);
    var ball = $('.o-dot', follow);

    // The form fills itself in once.
    var fill = function () {
      var tl = gsap.timeline({ delay: 0.2 });
      typed.forEach(function (el) {
        var text = el.getAttribute('data-text') || el.textContent;
        var o = { n: 0 };
        el.setAttribute('data-text', text);
        el.style.minHeight = el.offsetHeight + 'px';
        el.textContent = '';
        tl.to(o, { n: text.length, duration: text.length * 0.032, ease: 'none', onUpdate: function () { el.textContent = text.slice(0, Math.round(o.n)); }, onComplete: function () { el.textContent = text; } });
      });
      return tl;
    };
    var press = function (tl, el, at) {
      tl.to(el, { '--p': 1, duration: 0.22, ease: 'power2.out' }, at)
        .to($('.o-press__a', el), { opacity: 0, duration: 0.08 }, at + 0.04)
        .to($('.o-press__b', el), { opacity: 1, duration: 0.08 }, at + 0.08)
        .to(el, { scale: 0.94, duration: 0.06 }, at).to(el, { scale: 1, duration: 0.14 }, at + 0.06);
    };
    var stageAt = function (n) { stages.forEach(function (s, i) { s.classList.toggle('is-on', i === n); }); };
    var hold = function () {
      gsap.set(presses, { '--p': 0 });
      gsap.set($$('.o-press__a', follow), { opacity: 1 });
      gsap.set($$('.o-press__b', follow), { opacity: 0 });
      gsap.set(msgs, { '--on': 0 });
      stageAt(0);
    };
    var settle = function () {
      gsap.set(presses.concat($$('.o-press__a, .o-press__b', follow), msgs), { clearProps: 'all' });
      stageAt(1);
    };

    // Seconds of the day, 21:41:00 to 07:58:00 the next morning
    var now = { t: 78060 };
    var tell = function () {
      var t = Math.round(now.t) % 86400;
      var text = [Math.floor(t / 3600), Math.floor(t / 60) % 60, t % 60].map(function (n) { return (n < 10 ? '0' : '') + n; }).join(':');
      clocks.forEach(function (c) { c.textContent = text; });
    };

    if (film) mm.add(WIDE, function () {
      var typing = null;
      var ctx = null;
      var at = function (el, fx, fy) {
        var s = board.getBoundingClientRect();
        var r = el.getBoundingClientRect();
        return { x: r.left - s.left + r.width * (fx === undefined ? 0.5 : fx), y: r.top - s.top + r.height * (fy === undefined ? 0.5 : fy) };
      };
      var build = function () {
        if (ctx) ctx.revert();
        ctx = gsap.context(function () {
          hold();
          var W = board.clientWidth;
          var H = board.clientHeight;
          var says = $$('.o-say', follow);
          var words = $$('.o-word', follow);
          var size = full.offsetWidth;
          var small = Math.max(18, size * 0.72);

          /* Where the dot has to be. Read with every stop at rest, before anything is moved. */
          var home = at(full);
          var send = at(presses[0]);
          var s0 = at(stages[0], 0.5, 0);
          var s1 = at(stages[1], 0.5, 0);
          var marks = msgs.map(function (m) { var c = getComputedStyle(m, '::before'); var p = at(m, 0, 0); return { x: p.x + parseFloat(c.left) + parseFloat(c.width) / 2, y: p.y + parseFloat(c.top) + parseFloat(c.height) / 2 }; });
          var yes = at(presses[1]);

          gsap.set(ball, { width: size, height: size, xPercent: -50, yPercent: -50, x: home.x, y: home.y, autoAlpha: 0 });
          var tl = gsap.timeline({ defaults: { ease: 'none' }, onUpdate: tell, scrollTrigger: { trigger: follow, start: 'top top', end: 'bottom bottom', scrub: 0.6 } });
          var move = function (p, t, d, lift) {
            // x runs evenly, y arcs: the dot is thrown, not dragged.
            tl.to(ball, { x: p.x, duration: d, ease: 'sine.inOut' }, t);
            if (lift) tl.to(ball, { y: '-=' + lift, duration: d * 0.42, ease: 'sine.out' }, t).to(ball, { y: p.y, duration: d * 0.58, ease: 'sine.in' }, t + d * 0.42);
            else tl.to(ball, { y: p.y, duration: d, ease: 'power1.inOut' }, t);
          };
          var squash = function (t) { tl.to(ball, { scaleX: 1.45, scaleY: 0.65, duration: 0.06 }, t).to(ball, { scaleX: 1, scaleY: 1, duration: 0.14 }, t + 0.06); };
          var iris = function (scene, p, t) {
            var far = Math.hypot(Math.max(p.x, W - p.x), Math.max(p.y, H - p.y)) + 10;
            var on = 'px at ' + p.x + 'px ' + p.y + 'px)';
            tl.set(scene, { visibility: 'visible' }, t)
              .fromTo(scene, { clipPath: 'circle(0' + on }, { clipPath: 'circle(' + far + on, duration: 0.95, ease: 'power2.in', immediateRender: false }, t);
          };
          var arrive = function (n, t, from) {
            tl.from(says[n], { x: from, duration: 0.6, ease: 'power2.out' }, t)
              .from(words[n], { xPercent: n % 2 ? 12 : -12, duration: 1.1, ease: 'power2.out' }, t);
          };

          /* Website: the dot leaves the headline and presses Send */
          tl.set(full, { opacity: 0 }, 0.16).set(ball, { autoAlpha: 1 }, 0.16);
          tl.to(ball, { width: small, height: small, duration: 0.5 }, 0.2);
          tl.to(words[0], { xPercent: -6, duration: 1.6 }, 0);
          move(send, 0.16, 0.8, H * 0.16);
          tl.set(ball, { autoAlpha: 0 }, 0.98);
          press(tl, presses[0], 0.96);

          /* CRM: opens from Send, the record slides in, the dot moves the lead along */
          tl.set(ball, { x: send.x, y: send.y, autoAlpha: 1 }, 1.4).to(now, { t: 78061, duration: 0.3 }, 1.4);
          iris(stops[1], send, 1.4);
          arrive(1, 1.65, W * 0.3);
          tl.from('.o-crm', { x: W * 0.5, rotation: 5, duration: 0.8, ease: 'power2.out' }, 1.55);
          move(s0, 1.5, 0.85, H * 0.12);
          squash(2.35);
          move(s1, 2.55, 0.4, H * 0.1);
          tl.add(function () { stageAt(tl.time() >= 2.94 ? 1 : 0); }, 2.95);
          squash(2.95);

          /* Automation: three messages leave one after another, the dot marks each as it goes */
          iris(stops[2], s1, 3.4);
          tl.to(now, { t: 78063, duration: 0.5 }, 3.4);
          arrive(2, 3.65, -W * 0.3);
          tl.from(msgs, { x: W * 0.6, duration: 0.7, ease: 'power2.out', stagger: 0.3 }, 3.65);
          move(marks[0], 3.5, 0.95, H * 0.1);
          tl.set(msgs[0], { '--on': 1 }, 4.45);
          squash(4.45);
          move(marks[1], 4.55, 0.35, H * 0.05);
          tl.set(msgs[1], { '--on': 1 }, 4.9);
          squash(4.9);
          move(marks[2], 5, 0.35, H * 0.05);
          tl.set(msgs[2], { '--on': 1 }, 5.35);
          squash(5.35);

          /* AI: the night runs by, and in the morning a draft is waiting. The dot is the person's approval. */
          iris(stops[3], marks[2], 5.8);
          tl.to(now, { t: 115080, duration: 1.15, ease: 'power1.inOut' }, 5.7);
          arrive(3, 6.05, -W * 0.3);
          tl.from('.o-ai', { y: H * 0.7, rotation: 4, duration: 0.85, ease: 'power2.out' }, 5.95);
          tl.from('.o-ai__text', { opacity: 0, y: 20, duration: 0.3 }, 6.6);
          tl.to(ball, { y: H * 0.16, x: W * 0.5, duration: 0.7, ease: 'sine.inOut' }, 5.9);
          move(yes, 6.85, 0.4);
          tl.set(ball, { autoAlpha: 0 }, 7.26);
          press(tl, presses[1], 7.25);
          tl.to({}, { duration: 0.45 }, 7.6);
          ST.create({ trigger: follow, start: 'top 55%', once: true, onEnter: function () { typing = typing || fill(); } });
          ST.create({ trigger: follow, start: 'top top-=6%', onEnter: function () { if (typing) typing.progress(1); } });
        });
      };
      build();
      // The path is measured, so it is measured again when the window or the fonts change.
      var w = window.innerWidth;
      var h = window.innerHeight;
      var wait;
      var again = function () { clearTimeout(wait); wait = setTimeout(function () { if (Math.abs(window.innerWidth - w) < 2 && Math.abs(window.innerHeight - h) < 2) return; w = window.innerWidth; h = window.innerHeight; if (typing) typing.progress(1); build(); ST.sort(); ST.refresh(); }, 200); };
      window.addEventListener('resize', again);
      return function () { window.removeEventListener('resize', again); clearTimeout(wait); if (typing) typing.progress(1); if (ctx) ctx.revert(); settle(); gsap.set(full, { clearProps: 'opacity' }); clocks.forEach(function (c, i) { c.textContent = hours[i]; }); };
    });

    /* Phones, tablets and weak machines: each slab plays its own part as it comes up */
    mm.add(film ? UPRIGHT : '(min-width: 1px)', function (self) {
      hold();
      stops.forEach(function (scene, i) {
        var tl = gsap.timeline({ scrollTrigger: once(scene, 'top 55%') });
        if (i) tl.from($('.o-say', scene), { y: 40, opacity: 0, duration: 0.7, ease: 'expo.out' }, 0);
        tl.from($('.o-word', scene), { yPercent: 60, duration: 1, ease: 'expo.out' }, 0);
        if (i !== 2) tl.from($('.o-ui', scene), { y: 70, rotation: i % 2 ? -4 : 4, opacity: 0, duration: 0.9, ease: 'expo.out' }, 0.1);
        if (i === 0) { tl.add(fill(), 0.2); press(tl, presses[0], '>'); }
        if (i === 1) tl.add(function () { stageAt(1); }, 1.1);
        if (i === 2) tl.from(msgs, { x: 80, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.22 }, 0.1).to(msgs, { '--on': 1, duration: 0.4, ease: 'back.out(3)', stagger: 0.22 }, 0.45);
        if (i === 3) press(tl, presses[1], 1.3);
      });
      return settle;
    });
  });

  /* ---------- 6. Six ways: pinned, runs sideways on large screens; the cards swing in ---------- */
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
      var span = { trigger: section, start: 'top top', end: function () { return '+=' + dist() * 0.8; }, invalidateOnRefresh: true };
      var run = gsap.to(track, { x: function () { return -dist(); }, ease: 'none', scrollTrigger: Object.assign({ pin: true, scrub: 0.8, anticipatePin: 1 }, span) });
      gsap.fromTo(bar, { scaleX: 0 }, { scaleX: 1, ease: 'none', scrollTrigger: Object.assign({ scrub: true }, span) });
      banks.forEach(function (bank, i) {
        var tl = play(bank);
        if (i < 2) ST.create({ trigger: section, start: 'top 55%', once: true, onEnter: function () { gsap.delayedCall(i * 0.25, function () { tl.play(); }); } });
        else ST.create({ trigger: bank, containerAnimation: run, start: 'left 82%', once: true, onEnter: function () { tl.play(); } });
        if (i > 1) gsap.fromTo($('.h-bank__in', bank), { rotation: 7, y: function () { return window.innerHeight * 0.09; }, transformOrigin: '0% 100%' }, { rotation: 0, y: 0, ease: 'none', scrollTrigger: { trigger: bank, containerAnimation: run, start: 'left 104%', end: 'left 58%', scrub: true } });
        // The drawing drifts against the run for depth.
        gsap.fromTo($('.h-bank__art', bank), { xPercent: 9 }, { xPercent: -5, ease: 'none', scrollTrigger: { trigger: bank, containerAnimation: run, start: 'left right', end: 'right left', scrub: true } });
      });
      gsap.from(banks.slice(0, 2).map(function (b) { return $('.h-bank__in', b); }), { rotation: 7, y: 160, transformOrigin: '0% 100%', duration: 1.4, ease: 'expo.out', stagger: 0.12, scrollTrigger: once(section, 'top 60%') });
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

  /* ---------- 7. Numbers roll like a counter ---------- */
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
  if (times) B.near(numbers, function () {
    $$('.h-clock').forEach(function (c, i) {
      var now = times.read(c);
      var tl = gsap.timeline({ scrollTrigger: once('.h-clocks', 'top 84%'), delay: i * 0.08 });
      tl.from($('.h-clock__face', c), { scale: 0, duration: 0.9, ease: 'back.out(1.5)' }, 0)
        .fromTo($('.is-h', c), { rotation: 0 }, { rotation: 360 + now.hour, duration: 2, ease: 'expo.inOut' }, 0)
        .fromTo($('.is-m', c), { rotation: 0 }, { rotation: 1080 + now.minute, duration: 2, ease: 'expo.inOut' }, 0)
        .from(c.children[1], { y: 18, opacity: 0, duration: 0.7, ease: 'expo.out' }, 0.35)
        .from(c.children[2], { opacity: 0, duration: 0.7 }, 0.5);
    });
  });

  /* ---------- 8. How a project runs: the dot jumps from step to step, and the next screen opens out of it ---------- */
  var steps = $('.h-steps');
  if (steps) B.near(steps, function () {
    var rows = $$('.h-step', steps);
    var orb = $('.h-steps__ball', steps);
    var shots = $$('.h-shot', steps);
    // What happens on each screen the first time it is seen.
    var acts = shots.map(function (shot, i) {
      var card = $('.o-ui', shot);
      var tl = gsap.timeline({ paused: true });
      tl.from(card, { y: 90, rotation: [-5, 4, -4, 0][i], duration: 1.1, ease: 'expo.out' }, 0);
      if (i === 0) {
        var ticks = $$('.q-tiles li', shot);
        tl.from($('.q-bar i', shot), { width: '4%', duration: 0.9, ease: 'expo.inOut' }, 0.5).from(ticks, { scale: 0.7, opacity: 0, duration: 0.6, ease: 'back.out(1.7)', stagger: 0.07 }, 0.2);
        ticks.forEach(function (t, n) {
          if (!t.classList.contains('is-on')) return;
          tl.set(t, { className: '' }, 0).set(t, { className: 'is-on' }, 0.95 + n * 0.22).to(t, { scale: 0.93, duration: 0.08 }, 0.95 + n * 0.22).to(t, { scale: 1, duration: 0.3, ease: 'back.out(3)' }, 1.03 + n * 0.22);
        });
      }
      if (i === 1) tl.from($$('.q-find li', shot), { x: 50, opacity: 0, duration: 0.8, ease: 'expo.out', stagger: 0.16 }, 0.35);
      if (i === 2) {
        var pct = $('[data-pct]', shot);
        var end = +pct.textContent;
        var o = { n: 0 };
        var ok = $('.o-press', shot);
        tl.to(o, { n: end, duration: 1.5, ease: 'expo.inOut', onUpdate: function () { pct.textContent = Math.round(o.n); } }, 0.3)
          .from($('.q-track i', shot), { scaleX: 0, transformOrigin: '0 50%', duration: 1.5, ease: 'expo.inOut' }, 0.3)
          .from($$('.q-portal li', shot), { y: 26, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.1 }, 0.7)
          .fromTo(ok, { '--p': 0 }, { '--p': 1, duration: 0.3, ease: 'power2.out' }, 2.2)
          .fromTo($('.o-press__a', ok), { opacity: 1 }, { opacity: 0, duration: 0.1 }, 2.25)
          .fromTo($('.o-press__b', ok), { opacity: 0 }, { opacity: 1, duration: 0.1 }, 2.3)
          .to(ok, { scale: 0.92, duration: 0.07 }, 2.2).to(ok, { scale: 1, duration: 0.3, ease: 'back.out(3)' }, 2.27);
      }
      if (i === 3) {
        var bits = $$('.q-party i', shot);
        tl.from(bits, {
          x: function (n, el) { return shot.clientWidth / 2 - el.offsetLeft; }, y: function (n, el) { return shot.clientHeight * 0.5 - el.offsetTop; },
          scale: 0, rotation: function (n) { return n % 2 ? 260 : -260; }, duration: 1.5, ease: 'expo.out', stagger: { each: 0.012, from: 'random' }
        }, 0.35).from($$('.q-live li', shot), { x: 40, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.12 }, 0.5);
        if (!B.lite) tl.to(bits, { y: function (n) { return n % 2 ? 16 : -16; }, rotation: function (n) { return n % 2 ? '+=24' : '-=24'; }, duration: 2.6, ease: 'sine.inOut', stagger: { each: 0.09, repeat: 5, yoyo: true } }, 1.9);
      }
      return tl;
    });

    mm.add('(min-width: 1000px)', function () {
      if (B.lite) return;
      steps.classList.add('is-stage');
      var now = -1;
      var spot = function (i) { // the full stop after figure i
        var t = steps.getBoundingClientRect();
        var r = $('.h-step__num', rows[i]).getBoundingClientRect();
        return { x: r.right - t.left + orb.offsetWidth * 0.12, y: r.bottom - t.top - orb.offsetHeight };
      };
      var go = function (i, still) {
        var from = now;
        now = i;
        rows.forEach(function (r, n) { r.classList.toggle('is-on', n <= i); r.classList.toggle('is-now', n === i); });
        var to = spot(i);
        gsap.killTweensOf(orb);
        if (still) { gsap.set(orb, { x: to.x, y: to.y, scaleX: 1, scaleY: 1 }); return; }
        var at = +gsap.getProperty(orb, 'y');
        var top = Math.min(at, to.y) - window.innerHeight * 0.16;
        gsap.timeline()
          .to(orb, { x: to.x, duration: 0.62, ease: 'power1.inOut' }, 0)
          .to(orb, { y: top, duration: 0.24, ease: 'power2.out' }, 0)
          .to(orb, { y: to.y, duration: 0.38, ease: 'power2.in' }, 0.24)
          .to(orb, { scaleX: 1.4, scaleY: 0.62, duration: 0.07, transformOrigin: '50% 100%' }, 0.62)
          .to(orb, { scaleX: 1, scaleY: 1, duration: 0.5, ease: 'elastic.out(1, 0.5)' }, 0.69);
        gsap.delayedCall(i > from ? 0.45 : 0, function () { if (now === i) acts[i].play(); });
      };
      gsap.set(orb, { transformOrigin: '50% 100%' });
      go(0, true);
      rows.forEach(function (r, i) {
        var words = $('.h-step__text', r);
        if (i) ST.create({ trigger: words, start: 'top 42%', onEnter: function () { go(i); }, onLeaveBack: function () { go(i - 1); } });
        gsap.from([$('h3', r), $('p', r)], { y: 50, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: once(r.querySelector('h3'), 'top 86%') });
      });
      ST.create({ trigger: steps, start: 'top 62%', once: true, onEnter: function () { acts[0].play(); } });
      gsap.from(shots[0], { clipPath: 'circle(0% at 50% 60%)', duration: 1.3, ease: 'expo.inOut', clearProps: 'clipPath', scrollTrigger: once(steps, 'top 84%') });
      ST.addEventListener('refresh', rest);
      function rest() { go(now, true); }
      return function () {
        ST.removeEventListener('refresh', rest);
        steps.classList.remove('is-stage');
        rows.forEach(function (r) { r.classList.remove('is-on', 'is-now'); });
        gsap.set(orb, { clearProps: 'all' });
      };
    });
    mm.add(B.lite ? '(min-width: 1px)' : '(max-width: 999px)', function () {
      rows.forEach(function (r, i) {
        gsap.from($('.h-step__num', r), { yPercent: 40, opacity: 0, duration: 0.9, ease: 'expo.out', scrollTrigger: once($('.h-step__text', r), 'top 90%') });
        ST.create({ trigger: shots[i], start: 'top 62%', once: true, onEnter: function () { acts[i].play(); } });
      });
    });
  });

  /* ---------- 9. Products: the cards swing up, the assistant can be asked, the needle swings to fast ---------- */
  var products = $('.h-products');
  if (products) B.near(products, function () {
    gsap.from('.h-product', { y: 120, rotation: function (i) { return [-3, 4, -4][i]; }, duration: 1.3, ease: 'expo.out', stagger: 0.12, clearProps: 'transform', scrollTrigger: once('.h-products__grid', 'top 88%') });
    gsap.from('.x-box', { y: 90, rotation: function (i) { return [-14, 12, 20][i]; }, transformOrigin: '50% 100%', opacity: 0, duration: 1, ease: 'back.out(1.4)', stagger: 0.12, delay: 0.35, clearProps: 'transform,opacity', scrollTrigger: once('.h-product--2', 'top 72%') });
    if (chat) {
      gsap.set(chat.log.children, { opacity: 0 });
      ST.create({ trigger: chat.log, start: 'top 78%', once: true, onEnter: chat.first });
    }
    var needle = $('.x-needle', products);
    if (needle) {
      gsap.set(needle, { svgOrigin: '210 162' });
      var swing = gsap.timeline({ paused: true }).fromTo(needle, { rotation: -118 }, { rotation: 14, duration: 1.1, ease: 'power3.inOut' }).to(needle, { rotation: 0, duration: 1.4, ease: 'elastic.out(1, 0.35)' });
      gsap.set(needle, { rotation: -118 });
      ST.create({ trigger: '.h-product--3', start: 'top 70%', once: true, onEnter: function () { swing.play(); } });
      $('.h-product--3').addEventListener('mouseenter', function () { if (!swing.isActive()) swing.restart(); });
    }
  });

})();
