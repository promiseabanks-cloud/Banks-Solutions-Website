/* Page not found. The dot rolls down the road and into the hole, again and again, bouncing off the piece that
   fell out. Drag the piece back (or press the button) and it clicks into place, the wall changes colour and
   the dots roll home one after another. Mending works with reduced motion too, in one step. */
(function () {
  var gsap = window.gsap;
  var B = window.Banks || {};
  var hero = document.querySelector('.lo-hero');
  var svg = hero && hero.querySelector('.lo-road');
  if (!svg) return;
  var piece = svg.querySelector('.lo-piece');
  var grab = svg.querySelector('.lo-grab');
  var dot = svg.querySelector('.lo-dot');
  var way = svg.querySelector('.lo-in');
  var out = svg.querySelector('.lo-out');
  var fix = hero.querySelector('.lo-fix');
  var lede = hero.querySelector('.p-lede');
  var motion = !!gsap && !B.reduce;
  var GAP = { x: 690, y: 204 };
  var UP = 53; // half the road and the dot's own radius: how far above the line it rolls
  var R = 30;
  var mended = false;
  var at = { x: 700, y: 372, r: -7 };
  var lay = function () { piece.setAttribute('transform', 'translate(' + at.x + ' ' + at.y + ') rotate(' + at.r + ')'); };
  var set = function (el, x, y) { el.setAttribute('cx', x); el.setAttribute('cy', y); };
  var wall = motion && !B.lite ? B.wall(hero, [hero.querySelector('.b-wrap')]) : function (f) { if (B.wear) B.wear([hero], f); };

  fix.hidden = false;

  if (motion) {
    B.heroIn(hero.querySelector('.lo-title'))
      .from('.lo-hero .p-lede, .lo-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
      .fromTo(fix.firstElementChild, { scale: 0.6, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.6, ease: 'back.out(2)' }, 1.2);
  }

  /* Where the dot's middle is as it rolls along a piece of road, as a list of points, so that a rolling dot
     costs next to nothing */
  var points = function (path, n) {
    var len = path.getTotalLength();
    var a = [];
    for (var i = 0; i <= n; i++) {
      var p = path.getPointAtLength(len * i / n);
      var b = path.getPointAtLength(Math.max(0, len * i / n - 1));
      var c = path.getPointAtLength(Math.min(len, len * i / n + 1));
      var d = Math.hypot(c.x - b.x, c.y - b.y) || 1;
      a.push([p.x + (c.y - b.y) / d * UP, p.y - (c.x - b.x) / d * UP]);
    }
    return a;
  };
  var along = function (list, p) {
    var f = Math.min(Math.max(p, 0), 1) * (list.length - 1);
    var i = Math.min(Math.floor(f), list.length - 2);
    var k = f - i;
    return [list[i][0] + (list[i + 1][0] - list[i][0]) * k, list[i][1] + (list[i + 1][1] - list[i][1]) * k];
  };

  /* Broken: down the road, over the edge, off the piece and out of the picture */
  var fall = null;
  if (motion) {
    var into = points(way, 60);
    var o = { p: 0 };
    var xy = { x: 0, y: 0 };
    var put = function () { set(dot, xy.x, xy.y); };
    var roll = function () { var a = along(into, o.p); xy.x = a[0]; xy.y = a[1]; put(); };
    roll();
    fall = gsap.timeline({ repeat: -1, repeatDelay: 0.7, delay: 0.7 })
      .fromTo(o, { p: 0 }, { p: 1, duration: 2.1, ease: 'power1.in', onUpdate: roll })
      .to(xy, { x: 960, duration: 1.05, ease: 'none', onUpdate: put })
      .to(xy, { y: function () { return 372 - UP - 12; }, duration: 0.42, ease: 'power2.in' }, '<')
      .to(at, { y: 384, r: -4, duration: 0.09, onUpdate: function () { if (!held && !mended) lay(); } }, '>')
      .to(at, { y: 372, r: -7, duration: 0.6, ease: 'elastic.out(1.2,.4)', onUpdate: function () { if (!held && !mended) lay(); } }, '>')
      .to(xy, { y: 250, duration: 0.3, ease: 'power2.out' }, '<')
      .to(xy, { x: 1140, y: 560, duration: 0.6, ease: 'power2.in', onUpdate: put }, '>');
  }

  /* Mended: dots of every colour roll home through the front door */
  var traffic = function () {
    var road = points(way, 60).concat([[GAP.x + 130, GAP.y - UP]], points(out, 60).filter(function (p) { return p[0] < 1330; }));
    var tones = ['signal', 'white', 'cobalt', 'coral', 'lilac'];
    var n = B.lite ? 2 : 5;
    for (var i = 0; i < n; i++) {
      (function (i) {
        var d = i ? dot.cloneNode() : dot;
        if (i) svg.insertBefore(d, dot);
        d.style.fill = 'var(--b-' + tones[i] + ')';
        var s = { p: 0 };
        var step = function () {
          var a = along(road, s.p);
          // A little hop over each join, and smaller as it goes in at the door.
          var bump = Math.max(0, 1 - Math.min(Math.abs(a[0] - GAP.x), Math.abs(a[0] - GAP.x - 260)) / 26) * 9;
          var in_ = Math.min(1, Math.max(0, (1328 - a[0]) / 70));
          var r = R * (0.62 + 0.38 * in_);
          d.setAttribute('r', r);
          set(d, a[0], a[1] - bump + (R - r));
          d.style.opacity = in_ > 0.04 ? 1 : 0;
        };
        step();
        gsap.to(s, { p: 1, duration: 3.6, ease: 'power1.inOut', delay: 0.25 + i * 0.95, repeat: -1, repeatDelay: n * 0.95 - 3.6 > 0 ? n * 0.95 - 3.6 : 1.2, onUpdate: step });
      })(i);
    }
  };

  var mend = function () {
    if (mended) return;
    mended = true;
    hero.classList.add('is-mended');
    piece.classList.remove('is-free');
    if (fall) fall.kill();
    var ok = function () {
      var g = grab.getBoundingClientRect();
      wall({ name: 'sky', deep: false }, g.left + g.width / 2, g.top + g.height / 2);
      lede.textContent = lede.getAttribute('data-mended');
      if (motion) traffic();
      else set(dot, 1228, 132 - UP);
    };
    if (!motion) { at = { x: GAP.x, y: GAP.y, r: 0 }; lay(); ok(); return; }
    gsap.to(dot, { opacity: 0, duration: 0.2, onComplete: function () { dot.style.opacity = 1; } });
    gsap.killTweensOf(at);
    gsap.to(at, { x: GAP.x, y: GAP.y, r: 0, duration: 0.55, ease: 'back.out(1.8)', onUpdate: lay, onComplete: ok });
  };
  fix.querySelector('button').addEventListener('click', mend);

  /* Dragging the piece */
  var held = null;
  piece.classList.add('is-free');
  piece.addEventListener('pointerdown', function (e) {
    if (mended) return;
    held = { x: e.clientX, y: e.clientY, ax: at.x, ay: at.y, k: 1440 / svg.getBoundingClientRect().width, far: 0 };
    if (piece.setPointerCapture) try { piece.setPointerCapture(e.pointerId); } catch (err) {}
    if (motion) gsap.killTweensOf(at);
    fix.style.opacity = '0';
  });
  piece.addEventListener('pointermove', function (e) {
    if (!held) return;
    var dx = (e.clientX - held.x) * held.k;
    var dy = (e.clientY - held.y) * held.k;
    held.far = Math.max(held.far, Math.abs(dx) + Math.abs(dy));
    at.x = held.ax + dx;
    at.y = held.ay + dy;
    // It straightens as it gets near its place.
    var near = Math.min(1, Math.hypot(at.x - GAP.x, at.y - GAP.y) / 170);
    at.r = -7 * near;
    lay();
  });
  var drop = function () {
    if (!held) return;
    var tap = held.far < 8;
    held = null;
    fix.style.opacity = '';
    if (tap || Math.hypot(at.x - GAP.x, at.y - GAP.y) < 95) { mend(); return; }
    if (motion) gsap.to(at, { x: 700, y: 372, r: -7, duration: 0.8, ease: 'bounce.out', onUpdate: lay });
    else { at = { x: 700, y: 372, r: -7 }; lay(); }
  };
  piece.addEventListener('pointerup', drop);
  piece.addEventListener('pointercancel', drop);
})();
