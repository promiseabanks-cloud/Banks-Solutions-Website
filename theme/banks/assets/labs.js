/* Banks Labs choreography. Every start state is set here, so the page reads in full without
   JS: every check, every rule and the full flask are in the HTML in their final state. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var calm = !gsap || B.reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* 5. The flask: every part that is ticked is poured in as a layer of its own colour, in the order it was
     ticked. The line beside it says what that would make, and the list goes along to the brief (start.js
     fills it in). Works with motion off. */
  var mix = $('.lb-mix');
  if (mix) (function () {
    var boxes = $$('.lb-parts input', mix);
    var line = $('.lb-mix__line', mix);
    var button = $('.b-btn', mix);
    var count = $('.lb-flask__n', mix);
    var drop = $('.lb-drop', mix);
    var float = $('.lb-float', mix);
    var layers = {};
    $$('.lb-layer', mix).forEach(function (l) { layers[l.getAttribute('data-mix')] = l; });
    var FLOOR = 366;
    var STEP = 36;
    var picks = [];
    // What a few parts make together. The first line whose parts are all in the flask is the one.
    var MAKES = [
      ['bookings payments whatsapp', 'A booking system that takes its own deposits and reminds people to come.'],
      ['bookings payments', 'A booking system that takes its own deposits.'],
      ['stock payments', 'A shop that knows what it has left.'],
      ['accounts payments', 'A portal customers sign in to and pay from.'],
      ['invoices whatsapp', 'Invoices that chase themselves.'],
      ['invoices payments', 'Invoices with a pay button on them.'],
      ['staff stock', 'A store room the whole team can check from a phone.'],
      ['staff reports', 'A dashboard the whole team works from.'],
      ['stock reports', 'A stock room that tells you what sells.'],
      ['bookings staff', 'A rota and a diary that finally agree.'],
      ['bookings', 'A diary that fills itself.'],
      ['accounts', 'A place customers can sign in to.'],
      ['payments', 'A way to get paid while you sleep.'],
      ['staff', 'One place for the whole team.'],
      ['stock', 'An end to counting shelves by hand.'],
      ['invoices', 'Invoices nobody has to type twice.'],
      ['whatsapp', 'A tap on the shoulder when something matters.'],
      ['reports', 'Monday’s numbers, ready on Monday.']
    ];
    var names = {};
    boxes.forEach(function (b) { names[b.value] = b.nextElementSibling.textContent; });
    var list = function (all) { var l = all.slice(); var end = l.pop(); return l.length ? l.join(', ') + ' and ' + end : end; };
    var move = function (el, y, time, ease) {
      if (calm) el.setAttribute('transform', 'translate(0 ' + y + ')');
      else gsap.to(el, { y: y, duration: time, ease: ease, overwrite: true });
    };
    var top = function () { return FLOOR - STEP * picks.length; };
    var tell = function (mine) {
      var n = picks.length;
      count.textContent = n + (n === 1 ? ' part' : ' parts');
      if (!n) line.textContent = 'Empty. Pour something in.';
      else if (n > 5) line.textContent = 'That is a whole business in one system. We build those.';
      else {
        var fits = MAKES.filter(function (m) { return m[0].split(' ').every(function (p) { return picks.indexOf(p) >= 0; }); });
        var says = fits[0][1];
        // No line for this very mix: say what two of its parts do.
        if (n > 1 && fits[0][0].indexOf(' ') < 0) says = says.replace(/\.$/, ', and ') + fits[1][1].replace(/^(?!Monday)./, function (c) { return c.toLowerCase(); });
        line.textContent = says;
      }
      if (!mine) return;
      button.firstChild.textContent = n ? 'Start a brief with this mix' : 'Start a brief';
      try { sessionStorage.setItem('banks-ticks', n ? 'We need one tool with ' + list(picks.map(function (p) { return names[p]; })).toLowerCase().replace('whatsapp', 'WhatsApp') + '.' : ''); } catch (err) {}
    };
    // The lowest layer is drawn last, so it covers the foot of the one above it.
    var stack = function () {
      picks.forEach(function (p, i) { move(layers[p], FLOOR - STEP * (i + 1), 0.9, 'elastic.out(1, 0.6)'); });
      for (var i = picks.length - 1; i >= 0; i--) layers[picks[i]].parentNode.appendChild(layers[picks[i]]);
      move(float, top(), 1.1, 'elastic.out(1, 0.45)');
    };
    var slosh = function () {
      gsap.fromTo($$('.lb-layer path', mix), { x: 0 }, { x: function (i) { return i % 2 ? 150 : -150; }, duration: 2.6, ease: 'power2.out', overwrite: true });
    };
    var pour = function (part, mine) {
      picks.push(part);
      if (calm) { stack(); tell(mine); return; }
      // It lies in wait just under the surface, behind the others, until its drop lands.
      var l = layers[part];
      var from = top() + STEP;
      gsap.killTweensOf(l);
      gsap.set(l, { y: from + 14 });
      l.parentNode.insertBefore(l, float.nextSibling);
      drop.setAttribute('fill', $('path', l).getAttribute('fill'));
      gsap.timeline()
        .set(drop, { autoAlpha: 1, y: 0, scaleY: 1.25, transformOrigin: '50% 50%' })
        .to(drop, { y: from + 24, duration: 0.42, ease: 'power2.in' })
        .set(drop, { autoAlpha: 0 })
        .add(function () { if (picks.indexOf(part) >= 0) { stack(); slosh(); tell(mine); } });
    };
    var draw = function (part, mine) {
      picks.splice(picks.indexOf(part), 1);
      move(layers[part], FLOOR + 30, 0.5, 'power2.in');
      stack();
      if (!calm) slosh();
      tell(mine);
    };
    var touched = false;
    Object.keys(layers).forEach(function (k) { if (calm) layers[k].setAttribute('transform', 'translate(0 ' + (FLOOR + 30) + ')'); else gsap.set(layers[k], { y: FLOOR + 30, x: 0 }); });
    move(float, FLOOR, 0, 'none');
    $('.lb-parts', mix).hidden = false;
    line.hidden = false;
    tell();
    boxes.forEach(function (b) {
      b.checked = false;
      b.addEventListener('change', function () { touched = true; if (b.checked) pour(b.value, true); else draw(b.value, true); });
    });
    // It starts with a mix of its own, poured in front of the visitor.
    var first = ['bookings', 'payments', 'whatsapp'];
    var start = function () {
      first.forEach(function (p, i) {
        var go = function () { if (touched) return; boxes.forEach(function (b) { if (b.value === p) b.checked = true; }); pour(p); };
        if (calm) go(); else gsap.delayedCall(0.5 + i * 0.95, go);
      });
    };
    if (calm || !ST) start();
    else ST.create({ trigger: $('.lb-flask', mix), start: 'top 72%', once: true, onEnter: start });
  })();

  if (calm) return;

  /* 1. Opening: the headline rises, the checks slide in, and then a release runs through them. The dot is the
     cursor while the command is typed, then it falls from check to check, and each one it passes lights up. */
  var title = $('.lb-title');
  var run = $('.lb-run');
  var tl = B.heroIn(title);
  tl.from('.lb-hero .p-lede, .lb-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35);

  if (run) (function () {
    var cmd = $('.lb-type', run);
    var text = cmd.textContent;
    var bars = $$('.lb-bar', run);
    var ball = $('.lb-ball', run);
    var bug = $('.lb-bug', run);
    var toy = $('.lb-toy', run);
    var sneak = $('.lb-sneak', run);
    var say = $('.lb-toy__say', run);
    var live = true;
    var now = null;
    var inside = false;
    var IDLE = { name: 'black', deep: true };
    var checks = bars.map(function (b) {
      var inner = $('.lb-bar__in', b);
      var name = b.className.match(/f-([a-z]+)/)[1];
      return { el: b, inner: inner, mark: $('.lb-mark', b), said: $('.lb-bar__s', b), word: $('.lb-bar__s', b).textContent, wear: { name: name, deep: name === 'cobalt' }, wall: B.wall(b, [inner]), lit: true };
    });
    var at = function (el) { var c = run.getBoundingClientRect(); var r = el.getBoundingClientRect(); return { x: r.left - c.left, y: r.top - c.top, w: r.width, h: r.height }; };
    var middle = function (el) { var r = el.getBoundingClientRect(); return [r.left + r.width / 2, r.top + r.height / 2]; };
    var size = function () { return ball.offsetWidth; };
    var on = function (c) { var m = at(c.mark); return { x: m.x + (m.w - size()) / 2, y: m.y + (m.h - size()) / 2 }; };
    // After the last typed letter
    var cursor = function () {
      var range = document.createRange();
      range.selectNodeContents(cmd);
      var all = range.getClientRects();
      var c = run.getBoundingClientRect();
      var r = all.length ? all[all.length - 1] : cmd.getBoundingClientRect();
      return { x: r.right - c.left + 8, y: r.top - c.top + (r.height - size()) / 2 };
    };
    var squash = function (t) { t.to(ball, { scaleX: 1.4, scaleY: 0.6, duration: 0.06 }).to(ball, { scaleX: 1, scaleY: 1, duration: 0.16, ease: 'back.out(3)' }); };
    var light = function (c, wear, word) {
      var m = middle(c.mark);
      c.said.textContent = word;
      c.lit = true;
      c.el.classList.toggle('is-bad', wear.name === 'coral');
      c.wall(wear, m[0], m[1]);
      gsap.fromTo(c.said, { x: 26, opacity: 0 }, { x: 0, opacity: 1, duration: 0.45, ease: 'back.out(2)', delay: 0.35 });
    };

    var go = function (withBug) {
      if (now) now.kill();
      gsap.killTweensOf([bug, ball, again]);
      inside = !!withBug;
      var stop = 1 + Math.floor(Math.random() * 3);
      gsap.set(bug, { autoAlpha: 0 });
      bug.classList.remove('is-caught');
      var t = now = gsap.timeline({ onComplete: function () { inside = false; sneak.disabled = false; gsap.delayedCall(7, again); } });
      // Everything goes dark, from the right
      checks.forEach(function (c, i) {
        t.add(function () {
          var r = c.el.getBoundingClientRect();
          c.el.classList.remove('is-bad');
          if (c.lit) c.wall(IDLE, r.right, r.top + r.height / 2);
          c.lit = false;
        }, i * 0.06);
      });
      var o = { n: 0 };
      t.add(function () { cmd.textContent = '\u00a0'; var p = cursor(); gsap.set(ball, { x: p.x - 8, y: p.y, scale: 1, autoAlpha: B.lite ? 0 : 1, transformOrigin: '50% 100%' }); }, 0.1)
        .to(o, { n: text.length, duration: B.lite ? 0.4 : 1, ease: 'none', onUpdate: function () {
          cmd.textContent = text.slice(0, Math.max(1, Math.round(o.n)));
          var p = cursor();
          gsap.set(ball, { x: p.x, y: p.y });
        } }, 0.25);
      if (withBug) t.add(function () { walk(checks[stop]); }, 0.3);
      t.to({}, { duration: 0.15 });
      checks.forEach(function (c, i) {
        // Down to the next check: a small hop to the side for the first, a straight fall after that
        t.to(ball, { x: function () { return on(c).x; }, duration: i ? 0.3 : 0.5, ease: 'power1.inOut' })
          .to(ball, { y: function () { return on(c).y; }, duration: i ? 0.3 : 0.5, ease: 'power2.in' }, '<');
        if (withBug && i === stop) caught(t, c);
        t.add(function () { light(c, c.wear, c.word); });
        squash(t);
        t.to({}, { duration: 0.14 });
      });
      t.set(ball, { autoAlpha: 0 });
      if (withBug) t.add(function () { cmd.textContent = 'released, bug free'; say.textContent = 'It didn’t. Nothing ships until every check passes.'; $('span', sneak).textContent = 'Try another bug'; });
    };

    // The bug walks in along the check that is going to catch it
    var walk = function (c) {
      var b = at(c.el);
      var y = b.y + (b.h - bug.getBoundingClientRect().height) / 2;
      gsap.set(bug, { autoAlpha: 1, x: b.w + 20, y: y, rotation: 0, scaleX: 1, scaleY: 1, transformOrigin: '50% 100%' });
      gsap.to(bug, { x: b.w * (window.innerWidth < 768 ? 0.73 : 0.66), duration: 2.1, ease: 'none' });
      gsap.fromTo($$('.lb-legs', bug), { rotation: -9, transformOrigin: '50% 50%' }, { rotation: 9, duration: 0.09, repeat: 23, yoyo: true, ease: 'none', stagger: 0.045 });
    };
    // The check stops the release, the dot deals with the bug, and only then does it carry on
    var caught = function (t, c) {
      var over = function () { var b = at(bug); return { x: b.x + b.w / 2 - size() / 2, y: b.y + b.h * 0.3 - size() / 2 }; };
      t.add(function () {
        gsap.delayedCall(0.6, function () { bug.classList.add('is-caught'); });
        light(c, { name: 'coral', deep: false }, window.innerWidth < 768 ? 'bug!' : 'bug found');
        cmd.textContent = 'stopped, 1 bug found';
      });
      squash(t);
      t.fromTo(c.inner, { x: -7 }, { x: 7, duration: 0.06, repeat: 5, yoyo: true, ease: 'none', clearProps: 'transform' }, '<')
        .to({}, { duration: 0.5 })
        .to(ball, { x: function () { return over().x; }, duration: 0.55, ease: 'none' })
        .to(ball, { y: function () { return over().y - at(c.el).h * 1.1; }, duration: 0.27, ease: 'power2.out' }, '<')
        .to(ball, { y: function () { return over().y; }, duration: 0.28, ease: 'power2.in' }, '<0.27')
        .to(bug, { scaleY: 0.25, duration: 0.07 })
        .to(bug, { scaleY: 1, duration: 0.12 })
        .to(bug, { rotation: 215, duration: 0.8, ease: 'power1.in' }, '<')
        .to(bug, { y: function () { return run.offsetHeight + 80; }, duration: 0.8, ease: 'power2.in' }, '<')
        .add(function () { c.said.textContent = 'fixed'; cmd.textContent = 'fixed, carrying on'; }, '<')
        .to(ball, { x: function () { return on(c).x; }, duration: 0.5, ease: 'none' }, '<')
        .to(ball, { y: function () { return on(c).y - at(c.el).h * 0.9; }, duration: 0.24, ease: 'power2.out' }, '<')
        .to(ball, { y: function () { return on(c).y; }, duration: 0.26, ease: 'power2.in' }, '<0.24');
    };
    var again = function () {
      if (!live || document.hidden) { gsap.delayedCall(2, again); return; }
      go(false);
    };

    // First they come in the way they will end: all five in colour
    checks.forEach(function (c, i) { gsap.from(c.el, { xPercent: 104, duration: 1.1, ease: 'expo.out', delay: 0.3 + i * 0.07, clearProps: 'transform' }); });
    gsap.from([cmd.parentNode, toy], { opacity: 0, duration: 0.8, delay: 0.9 });
    toy.hidden = false;
    sneak.addEventListener('click', function () { if (inside) return; sneak.disabled = true; say.textContent = 'Quiet now. Here it goes.'; go(true); });
    gsap.delayedCall(2.4, function () { if (!now) go(false); });
    if (ST) ST.create({ trigger: run, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
  })();

  if (!ST) return;
  B.part(title);

  /* 4. Four rules: the dot falls through the gates with the scroll, closing each one behind it */
  var gates = $('.lb-gates');
  if (gates) B.near(gates, function () {
    var rules = $$('.lb-rule', gates);
    rules.forEach(function (r) {
      gsap.from(B.split($('h3', r)), { yPercent: 110, duration: 1, ease: 'expo.out', stagger: 0.04, scrollTrigger: { trigger: r, start: 'top 90%', once: true } });
      gsap.from($('p', r), { y: 30, opacity: 0, duration: 1, ease: 'expo.out', delay: 0.15, scrollTrigger: { trigger: r, start: 'top 90%', once: true } });
    });
    if (B.lite) return;
    var drop = $('.lb-gates__ball', gates);
    var mid = function (g) { var a = gates.getBoundingClientRect(); var b = g.getBoundingClientRect(); return b.top - a.top + (b.height - drop.offsetHeight) / 2; };
    var last = rules.length - 1;
    gsap.fromTo(drop, { y: function () { return -drop.offsetHeight * 2; } }, {
      y: function () { return mid($('.lb-gate', rules[last])); }, ease: 'none',
      scrollTrigger: {
        trigger: gates, start: 'top 72%', end: 'bottom 74%', scrub: 0.4, invalidateOnRefresh: true
      },
      onUpdate: function () {
        var y = parseFloat(gsap.getProperty(drop, 'y'));
        rules.forEach(function (r, i) {
          var m = mid($('.lb-gate', r));
          r.classList.toggle('is-on', i === last ? y >= m - 2 : y > m + drop.offsetHeight * 0.7);
        });
        gsap.set(drop, { opacity: rules[last].classList.contains('is-on') ? 0 : 1 });
      }
    });
  });
})();
