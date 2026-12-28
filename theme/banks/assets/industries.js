/* Industries hub. Without JS (or with reduced motion) the headline keeps its first field and the index is a
   plain list. Motion: the fields roll through the headline letter by letter while the full stop hops to the end
   of the next one; where it lands, the wall takes that field's colour. A preview of each field follows the pointer. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  if (!gsap || B.reduce) return;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* 1. Opening */
  var hero = $('.ix-hero');
  var roll = $('.ix-roll');
  var words = $$('.ix-roll__word');
  var ball = $('.ix-ball');
  var tl = gsap.timeline({ delay: 0.1 });
  if (words.length > 1) {
    // Letters roll inside their own line; the full stop is drawn by one ball that belongs to no word.
    var chars = words.map(function (w) {
      var stop = $('.ix-stop', w);
      var set = Array.prototype.slice.call(w.childNodes).filter(function (n) { return n.nodeType === 3; }).map(function (n) { return n.nodeValue; }).join('').trim().split('');
      w.textContent = '';
      var out = set.map(function (c) {
        var m = document.createElement('span');
        var i = document.createElement('span');
        m.className = 'ix-m';
        m.style.cssText = 'display:inline-block;overflow:clip;overflow-clip-margin:.06em;white-space:pre';
        i.style.cssText = 'display:inline-block';
        i.textContent = c;
        m.appendChild(i);
        w.appendChild(m);
        return i;
      });
      stop.style.visibility = 'hidden';
      w.appendChild(stop);
      return out;
    });
    var at = 0;
    var live = true;
    var spot = function (i) {
      var s = $('.ix-stop', words[i]).getBoundingClientRect();
      var r = roll.getBoundingClientRect();
      return { x: s.left - r.left, y: s.top - r.top, k: s.width / ball.offsetWidth };
    };
    words.forEach(function (w, i) { gsap.set(w, { visibility: 'visible' }); gsap.set(chars[i], { yPercent: 115 }); });
    gsap.set(ball, { transformOrigin: '0% 0%' });

    // The first word rises and the ball drops in at its end.
    tl.from('.ix-title__line', { y: 60, opacity: 0, duration: 1, ease: 'expo.out' })
      .to(chars[0], { yPercent: 0, duration: 1.1, ease: 'expo.out', stagger: 0.035 }, 0.1)
      .add(function () { var p = spot(0); gsap.set(ball, { visibility: 'visible', x: p.x, scale: p.k, y: p.y - window.innerHeight }); }, 0.6)
      .to(ball, { y: function () { return spot(0).y; }, duration: 0.55, ease: 'power2.in' }, 0.62)
      .to(ball, { y: function () { return spot(0).y - 70; }, duration: 0.2, ease: 'power2.out' })
      .to(ball, { y: function () { return spot(0).y; }, duration: 0.18, ease: 'power2.in' })
      .from('.ix-hero .p-lede, .ix-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.45);

    // The wall takes the next field's colour from where the dot lands. The text changes tone halfway through.
    var wall = $('.ix-wall');
    var body = $('.ix-hero > .b-wrap');
    var fields = words.map(function (w) { return { name: w.getAttribute('data-field'), deep: w.hasAttribute('data-deep') }; });
    var tone = function (f) {
      body.className = 'b-wrap ix-tone f-' + f.name;
      document.body.classList.toggle('b-hero-dark', f.deep);
      document.body.classList.toggle('b-hero-bright', !f.deep);
    };
    var settle = function (f) {
      hero.className = hero.className.replace(/\bf-[a-z]+\b/, 'f-' + f.name);
      hero.toggleAttribute('data-dark', f.deep);
      wall.style.visibility = 'hidden';
    };
    var flood = function (i) {
      var f = fields[i];
      if (B.lite) { tone(f); settle(f); return; }
      var h = hero.getBoundingClientRect();
      var b = ball.getBoundingClientRect();
      var x = b.left - h.left + b.width / 2;
      var y = b.top - h.top + b.height / 2;
      var far = Math.ceil(Math.hypot(Math.max(x, h.width - x), Math.max(y, h.height - y))) + 4;
      wall.style.background = 'var(--b-' + f.name + ')';
      gsap.set(wall, { visibility: 'visible' });
      gsap.fromTo(wall, { clipPath: 'circle(0px at ' + x + 'px ' + y + 'px)' }, { clipPath: 'circle(' + far + 'px at ' + x + 'px ' + y + 'px)', duration: 0.95, ease: 'power3.inOut', onComplete: settle, onCompleteParams: [f] });
      gsap.delayedCall(0.42, tone, [f]);
    };

    // The drawing sinks and the next field's rises in its place.
    var arts = $$('.ix-art .fd');
    var swap = function (from, to) {
      if (arts.length !== words.length || !arts[from].getBoundingClientRect().width) return;
      gsap.to(arts[from], { yPercent: 108, duration: 0.5, ease: 'power3.in', onComplete: function () { arts[from].classList.remove('is-on'); } });
      gsap.fromTo(arts[to], { yPercent: 108 }, { yPercent: 0, duration: 1.1, ease: 'expo.out', delay: 0.5, onStart: function () { arts[to].classList.add('is-on'); } });
    };
    if (arts[0]) tl.from(arts[0], { yPercent: 108, duration: 1.2, ease: 'expo.out' }, 0.3);

    var next = function () {
      if (!live || document.hidden) { gsap.delayedCall(1, next); return; }
      var from = at;
      at = (at + 1) % words.length;
      var a = spot(from);
      var b = spot(at);
      swap(from, at);
      var t = gsap.timeline({ onComplete: function () { gsap.delayedCall(1.5, next); } });
      t.to(chars[from], { yPercent: -115, duration: 0.55, ease: 'power3.in', stagger: 0.025 }, 0)
        .fromTo(chars[at], { yPercent: 115 }, { yPercent: 0, duration: 0.85, ease: 'expo.out', stagger: 0.03 }, 0.45);
      if (B.lite) { t.to(ball, { x: b.x, y: b.y, scale: b.k, duration: 0.7, ease: 'power2.inOut' }, 0.2).add(function () { flood(at); }, 0.9); return; }
      t.to(ball, { x: b.x, scale: b.k, duration: 0.95, ease: 'none' }, 0.15)
        .to(ball, { y: Math.min(a.y, b.y) - window.innerHeight * 0.3, duration: 0.47, ease: 'power2.out' }, 0.15)
        .to(ball, { y: b.y, duration: 0.48, ease: 'power2.in' }, 0.62)
        .add(function () { flood(at); }, 1.1)
        .to(ball, { y: b.y - 34, duration: 0.14, ease: 'power2.out' }, 1.1)
        .to(ball, { y: b.y, duration: 0.13, ease: 'power2.in' });
    };
    gsap.delayedCall(3, next);
    window.addEventListener('resize', function () { var p = spot(at); gsap.set(ball, { x: p.x, y: p.y, scale: p.k }); });
    if (ST) ST.create({ trigger: hero, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
  }

  if (!ST) return;

  // On the way out the two halves of the headline part ways.
  if (!B.lite) {
    var out = { trigger: hero, start: 'top top', end: 'bottom top', scrub: true };
    gsap.to('.ix-title__line', { x: function () { return window.innerWidth * 0.12; }, ease: 'none', scrollTrigger: out });
    gsap.to(roll, { x: function () { return -window.innerWidth * 0.08; }, ease: 'none', scrollTrigger: out });
  }

  /* 2. A preview of each field follows the pointer over the index */
  var index = $('.ix-index');
  var peek = $('.ix-peek');
  if (index && peek && !B.lite && window.matchMedia('(pointer: fine) and (min-width: 1100px)').matches) {
    // Fixed to the screen, so it must not sit inside anything that moves.
    document.body.appendChild(peek);
    document.body.classList.add('js-peek');
    var cards = $$('.ix-peek__card', peek);
    gsap.set(peek, { yPercent: -50, autoAlpha: 0, scale: 0.7, transformOrigin: '0% 50%' });
    gsap.set(cards, { autoAlpha: 0 });
    var px = gsap.quickTo(peek, 'x', { duration: 0.55, ease: 'power3.out' });
    var py = gsap.quickTo(peek, 'y', { duration: 0.55, ease: 'power3.out' });
    var pr = gsap.quickTo(peek, 'rotation', { duration: 0.8, ease: 'power3.out' });
    var lastX = 0;
    var shown = -1;
    index.addEventListener('mousemove', function (e) {
      px(Math.min(e.clientX + 48, window.innerWidth - peek.offsetWidth - 24));
      py(e.clientY);
      pr(Math.max(-8, Math.min(8, (e.clientX - lastX) * 0.4)));
      lastX = e.clientX;
    });
    $$('[data-peek]', index).forEach(function (row) {
      var i = parseInt(row.getAttribute('data-peek'), 10);
      row.addEventListener('mouseenter', function () {
        if (shown !== i) {
          if (cards[shown]) gsap.to(cards[shown], { autoAlpha: 0, duration: 0.2 });
          gsap.set(cards[i], { autoAlpha: 1 });
          gsap.fromTo(cards[i].children, { opacity: 0, y: 40, scale: 0.8 }, { opacity: 1, y: 0, scale: 1, duration: 0.5, ease: 'back.out(1.7)', stagger: 0.08 });
          shown = i;
        }
        gsap.to(peek, { autoAlpha: 1, scale: 1, duration: 0.45, ease: 'expo.out' });
      });
      row.addEventListener('mouseleave', function () { gsap.to(peek, { autoAlpha: 0, scale: 0.85, duration: 0.3, ease: 'power2.in' }); });
    });
  }
})();
