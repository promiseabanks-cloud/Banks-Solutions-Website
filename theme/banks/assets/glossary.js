/* Glossary. The search and the A to Z highlight are added here and work with reduced motion
   too, and so does turning a word over; without JS every term shows and the sentence has its meaning under it. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};

  /* Search: hide terms that don't match, and letters left empty */
  var wrap = document.querySelector('.gl-search');
  var input = wrap && wrap.querySelector('input');
  var groups = Array.prototype.slice.call(document.querySelectorAll('.gl-group'));
  var empty = document.querySelector('.gl-empty');
  var letters = Array.prototype.slice.call(document.querySelectorAll('.gl-az__list a'));
  if (input && groups.length) {
    wrap.hidden = false;
    var t;
    input.addEventListener('input', function () {
      clearTimeout(t);
      t = setTimeout(function () {
        var q = input.value.trim().toLowerCase();
        var any = false;
        groups.forEach(function (g, i) {
          var n = 0;
          g.querySelectorAll('.gl-item').forEach(function (it) { var ok = !q || it.getAttribute('data-text').indexOf(q) !== -1; it.hidden = !ok; if (ok) n++; });
          g.hidden = n === 0;
          if (letters[i]) letters[i].parentNode.style.opacity = n ? '' : '0.3';
          if (n) any = true;
        });
        if (empty) empty.hidden = any;
        if (ST) ST.refresh();
      }, 120);
    });
  }

  /* The letter being read, marked in the A to Z bar */
  if ('IntersectionObserver' in window && letters.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        var i = groups.indexOf(e.target);
        letters.forEach(function (a, k) { a.classList.toggle('is-on', k === i); });
      });
    }, { rootMargin: '-35% 0px -55% 0px' });
    groups.forEach(function (g) { io.observe(g); });
  }

  /* 1. The sentence. Every hard word is a tile: turn it over and it says the same thing in plain words, the
     wall takes its colour, and its definition shows underneath. With motion the dot does it by itself, hopping
     from word to word and back to the end of the sentence, until somebody takes over. */
  var motion = !!gsap && !B.reduce;
  var title = document.querySelector('.gl-title');
  var hero = document.querySelector('.gl-hero');
  var say = document.querySelector('.gl-say');
  var tl = motion ? B.heroIn(title) : null;
  if (tl) tl.from('.gl-hero .p-lede, .gl-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from(say, { yPercent: 104, duration: 1.2, ease: 'expo.out', clearProps: 'transform' }, 0.4);

  var lines = say ? JSON.parse(say.getAttribute('data-lines')) : [];
  if (lines.length) {
    var line = say.querySelector('.gl-say__line');
    var who = say.querySelector('.gl-say__who');
    var def = say.querySelector('.gl-say__def');
    var more = say.querySelector('.gl-say__next');
    var wall = motion ? B.wall(hero, [hero.querySelector('.b-wrap')]) : function (f) { if (B.wear) B.wear([hero], f); };
    var ball = document.createElement('i');
    ball.className = 'gl-ball';
    ball.setAttribute('aria-hidden', 'true');
    var at = 0;
    var words = [];
    var parts = [];
    var stop;
    var hint = 'Tap a word, and it says the same thing in plain English.';
    var write = function (i) {
      at = i;
      words = [];
      line.textContent = '';
      lines[i].forEach(function (p, k) {
        if (k) line.appendChild(document.createTextNode(' '));
        if (typeof p !== 'string') {
          var w = document.createElement('button');
          w.type = 'button';
          w.className = 'gl-word';
          w.style.setProperty('--c', 'var(--b-' + p.tone + ')');
          w.textContent = p.word;
          line.appendChild(w);
          words.push({ el: w, is: p, plain: false });
          return;
        }
        p.split(' ').forEach(function (t, n) {
          if (n) line.appendChild(document.createTextNode(' '));
          var s = document.createElement('span');
          s.className = 'gl-w';
          s.textContent = t;
          line.appendChild(s);
        });
      });
      stop = document.createElement('span');
      stop.className = 'gl-stop';
      line.appendChild(stop);
      line.appendChild(ball);
      parts = Array.prototype.slice.call(line.querySelectorAll('.gl-w, .gl-word, .gl-stop'));
      words.forEach(function (w) { w.el.addEventListener('click', function () { mine(); flip(w); }); });
      who.textContent = 'What they say';
      def.textContent = hint;
    };
    var flip = function (w) {
      var was = parts.map(function (p) { return p.getBoundingClientRect(); });
      w.plain = !w.plain;
      w.el.textContent = w.plain ? w.is.plain : w.is.word;
      w.el.classList.toggle('is-plain', w.plain);
      who.textContent = words.every(function (x) { return x.plain; }) ? 'What it means' : 'What they say';
      if (w.plain) {
        def.innerHTML = '<b></b><span></span> <a>Why it matters</a>';
        def.children[0].textContent = w.is.title + '.';
        def.children[1].textContent = w.is.def;
        def.children[2].href = w.is.url;
        var r = w.el.getBoundingClientRect();
        wall({ name: w.is.tone, deep: false }, r.left + r.width / 2, r.top + r.height / 2);
      }
      if (!motion) return;
      if (w.plain) gsap.fromTo(def, { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, ease: 'expo.out' });
      // The rest of the sentence slides to its new place instead of jumping there.
      parts.forEach(function (p, i) {
        var n = p.getBoundingClientRect();
        var x = was[i].left - n.left;
        var y = was[i].top - n.top;
        if (p === w.el) gsap.fromTo(p, { scale: 0.84, rotation: -3, x: 0, y: 0 }, { scale: 1, rotation: 0, duration: 0.7, ease: 'back.out(2.6)', overwrite: true });
        else if (x || y) gsap.fromTo(p, { x: x, y: y }, { x: 0, y: 0, duration: 0.8, ease: 'expo.out', overwrite: true });
      });
    };
    var auto = true;
    var run = null;
    var live = true;
    var home = function () { if (run) run.kill(); if (gsap) { gsap.killTweensOf(ball); gsap.set(ball, { autoAlpha: 0 }); } stop.style.visibility = ''; };
    var mine = function () { auto = false; home(); };
    // The band keeps the height of its longest sentence, so the page below never moves.
    var tall = 0;
    lines.forEach(function (l, i) {
      write(i);
      tall = Math.max(tall, line.offsetHeight);
      words.forEach(function (w) { w.el.textContent = w.is.plain; });
      tall = Math.max(tall, line.offsetHeight);
    });
    line.style.minHeight = tall + 'px';
    var deep = 0;
    lines.forEach(function (l) { l.forEach(function (p) { if (p.def) { def.innerHTML = '<b>' + p.title.replace(/[<&]/g, '') + '.</b> <a>Why it matters</a>'; def.insertBefore(document.createTextNode(p.def), def.lastChild); deep = Math.max(deep, def.offsetHeight); } }); });
    def.style.minHeight = deep + 'px';
    write(0);
    more.hidden = lines.length < 2;
    var next = function () {
      var i = (at + 1) % lines.length;
      if (!motion) { write(i); return; }
      home();
      gsap.timeline()
        .to(parts, { yPercent: -60, opacity: 0, duration: 0.35, ease: 'power2.in', stagger: 0.015 })
        .add(function () {
          write(i);
          gsap.from(parts, { yPercent: 70, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.03 });
          if (auto) gsap.delayedCall(1.6, play);
        });
    };
    more.addEventListener('click', function () { auto = false; next(); });

    var size = function () { return ball.offsetWidth; };
    var onTop = function (el) { return { x: el.offsetLeft + el.offsetWidth / 2 - size() / 2, y: el.offsetTop - size() * 0.8 }; };
    var atEnd = function () { return { x: stop.offsetLeft + stop.offsetWidth / 2 - size() / 2, y: stop.offsetTop + stop.offsetHeight / 2 - size() / 2 }; };
    // One hop to a place that is only known when the dot sets off
    var hop = function (t, where, time, lift) {
      var to;
      t.add(function () { to = where(); gsap.to(ball, { x: to.x, duration: time, ease: 'none' }); gsap.to(ball, { keyframes: { y: [gsap.getProperty(ball, 'y'), Math.min(gsap.getProperty(ball, 'y'), to.y) - lift, to.y], easeEach: 'sine.inOut' }, duration: time }); })
        .to({}, { duration: time });
    };
    var play = function () {
      if (!auto) return;
      if (!live || document.hidden) { gsap.delayedCall(2, play); return; }
      var lift = line.offsetHeight * 0.16 + 14;
      var t = run = gsap.timeline();
      t.add(function () { var p = atEnd(); gsap.set(ball, { x: p.x, y: p.y, scale: 0.6, autoAlpha: 1, transformOrigin: '50% 100%' }); stop.style.visibility = 'hidden'; gsap.to(ball, { scale: 1, duration: 0.3 }); });
      words.forEach(function (w) {
        hop(t, function () { return onTop(w.el); }, 0.75, lift);
        t.to(ball, { scaleX: 1.4, scaleY: 0.6, duration: 0.07 })
          .add(function () { flip(w); })
          .to(ball, { scaleX: 1, scaleY: 1, duration: 0.16 })
          .to({}, { duration: 1.15 });
      });
      hop(t, atEnd, 0.8, lift);
      t.to(ball, { scale: 0.6, duration: 0.2 })
        .add(function () { home(); run = null; gsap.delayedCall(4.4, function () { if (auto) next(); }); });
    };
    if (motion) {
      gsap.delayedCall(2.6, play);
      if (ST) ST.create({ trigger: say, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
    }
  }

  if (!motion) return;

  if (!ST) return;
  B.part(title);

  /* 2. Each letter tumbles onto its place, and its terms follow */
  groups.forEach(function (g) {
    B.near(g, function () {
      gsap.from(g.querySelector('.gl-letter'), { rotation: -70, scale: 0.3, y: 70, opacity: 0, duration: 0.9, ease: 'back.out(1.7)', clearProps: 'transform,opacity', scrollTrigger: { trigger: g, start: 'top 88%', once: true } });
      gsap.from(Array.prototype.slice.call(g.querySelectorAll('.gl-item')).slice(0, 8), { y: 60, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.06, scrollTrigger: { trigger: g, start: 'top 84%', once: true } });
    });
  });
})();
