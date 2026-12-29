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
     rolls down the list to the area you are in and takes its colour. */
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
      dot.style.setProperty('--c', li.style.getPropertyValue('--c'));
      gsap.to(dot, { y: li.offsetTop + (li.offsetHeight - dot.offsetHeight) / 2, duration: now ? 0 : 0.7, ease: 'back.out(1.6)', overwrite: true });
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

  /* 1. Opening: the headline rises, then the product comes up from below and gets to work. Each one can be
     used: approve the project, change the invoice, wash the car. */
  var title = $('.lp-hero .p-title');
  var lv = $('.lv');
  if (title && lv) {
    var tl = B.heroIn(title);
    tl.from('.lp-hero .p-crumbs, .lp-hero .p-lede, .lp-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
      .from('.lv-phone, .lv-paper', { yPercent: 70, rotation: 7, duration: 1.3, ease: 'expo.out', clearProps: 'transform' }, 0.45)
      .from('.lv-desk', { yPercent: 105, duration: 1.3, ease: 'expo.out', clearProps: 'transform' }, 0.55);
    B.part(title);

    var hero = $('.lp-hero');
    var wall = B.wall(hero, [$('.b-wrap', hero)]);
    var paint = function (name, el) {
      var r = el.getBoundingClientRect();
      wall({ name: name, deep: false }, r.left + r.width / 2, r.top + r.height / 2);
    };
    var ball = $('.lv-ball', lv);
    var live = true;
    if (ST) ST.create({ trigger: lv, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
    // Later, once the drawing is on screen and the tab is open
    var later = function (wait, fn) {
      var go = function () { if (!live || document.hidden) call = gsap.delayedCall(2, go); else fn(); };
      var call = gsap.delayedCall(wait, go);
      return { stop: function () { call.kill(); } };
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
    // A part of the drawing that can really be pressed
    var button = function (el, label) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = el.className;
      b.innerHTML = el.innerHTML;
      if (label) b.setAttribute('aria-label', label);
      el.parentNode.replaceChild(b, el);
      return b;
    };
    var note = $('.lv-try', lv);
    if (note) { note.hidden = false; gsap.from(note, { scale: 0, duration: 0.7, ease: 'back.out(2)', delay: 2.2 }); }
    var thanks = function () { if (note) { gsap.to(note, { scale: 0, duration: 0.3, ease: 'back.in(2)' }); note = null; } };

    if (lv.classList.contains('lv--pd')) (function () {
      // Project Desk: every approval moves the project on a phase, the desk hears about it and the wall changes.
      var bar = $('.lv-progress span', lv);
      var phases = $$('.lv-phase', lv);
      var pct = $('.lv-pct', lv);
      var of = $('.lv-phase__of', lv);
      var ask = $('.lv-ask', lv);
      var news = $('.lv-news', lv);
      var job = $('.lv-job', lv);
      var due = $('.lv-due', lv);
      var big = $('.lv-desk__big', lv);
      var btn = button($('.lv-btn', lv));
      var word = $('span', btn);
      var tick = $('.lv-tick', btn);
      var STEPS = [
        { ask: 'Approve the homepage design', done: 'Homepage design approved', job: 'Homepage design', from: 55, to: 72, wall: 'sky' },
        { ask: 'Approve the test site', done: 'Test site approved', job: 'Test site', from: 72, to: 90, wall: 'coral' },
        { ask: 'Sign off the launch', done: 'Signed off. The site is live', job: 'Launch', from: 90, to: 100, wall: 'signal' }
      ];
      var at3 = 0;
      var busy = true;
      var wait = null;
      var phase = function (n) {
        phases.forEach(function (p, i) { p.className = 'lv-phase lv-phase--' + (i < n ? 'done' : i === n ? 'now' : 'next'); });
        of.textContent = n > 4 ? 'Finished' : 'Phase ' + (n + 1) + ' of 5';
      };
      var offer = function () {
        var s = STEPS[at3];
        if (!at3) { gsap.to(bar, { scaleX: s.from / 100, duration: 0.7, ease: 'power3.out' }); pct.textContent = s.from + '%'; due.textContent = '₦350,000'; big.textContent = '₦2,450,000'; }
        phase(at3 + 2);
        ask.textContent = s.ask;
        job.textContent = s.job;
        news.textContent = 'With the client';
        gsap.set(word, { opacity: 1 });
        gsap.set(tick, { opacity: 0 });
        gsap.fromTo('.lv-card--wait', { scale: 0.88 }, { scale: 1, duration: 0.6, ease: 'back.out(2.4)' });
        busy = false;
      };
      var approve = function (own) {
        if (busy) return;
        busy = true;
        if (wait) wait.stop();
        var s = STEPS[at3];
        var t = gsap.timeline();
        if (own) t.to(btn, { scale: 0.92, duration: 0.08 }).to(btn, { scale: 1, duration: 0.3, ease: 'back.out(3)' });
        else press(t, btn);
        t.set(tick, { opacity: 1 }).set(word, { opacity: 0 }).set(ball, { autoAlpha: 0 })
          .add(function () { ask.textContent = s.done; phase(at3 + 3); paint(s.wall, btn); }, own ? 0.1 : '>')
          .to(bar, { scaleX: s.to / 100, duration: 0.9, ease: 'expo.out' }, '<');
        count(t, pct, s.from, s.to, '', '<', '%');
        if (phases[at3 + 3]) t.fromTo(phases[at3 + 3], { x: 16 }, { x: 0, duration: 0.6, ease: 'back.out(2)' }, '<');
        t.add(function () { news.textContent = at3 === 2 ? 'Live' : 'Approved'; }, '<0.5')
          .fromTo(news.parentNode, { x: 30 }, { x: 0, duration: 0.7, ease: 'back.out(1.8)' }, '<');
        if (at3 === 2) {
          // Signed off: the balance lands
          count(t, big, 2450000, 2800000, '₦', '<0.2');
          t.add(function () { due.textContent = '₦0'; }, '<0.6').fromTo('.lv-mini span:last-child', { scaleY: 0.8 }, { scaleY: 1, duration: 1, ease: 'back.out(2)' }, '<');
        }
        t.add(function () {
          var last = at3 === 2;
          at3 = (at3 + 1) % 3;
          wait = later(last ? 3.4 : 1.6, function () {
            if (last) paint('lilac', btn);
            offer();
            wait = later(own ? 8 : 2.4, function () { approve(false); });
          });
        });
      };
      btn.addEventListener('click', function () { thanks(); approve(true); });
      gsap.set(bar, { scaleX: 0 });
      var t = gsap.timeline({ delay: 1.4 });
      t.from($$('.lv-mini span', lv), { scaleY: 0, duration: 0.9, stagger: 0.06, ease: 'expo.out' }, 0).to(bar, { scaleX: 0.55, duration: 1, ease: 'power3.out' }, 0);
      count(t, big, 0, 2450000, '₦', 0);
      count(t, pct, 0, 55, '', 0, '%');
      t.add(function () { busy = false; });
      wait = later(4.6, function () { approve(false); });
    })();

    else if (lv.classList.contains('lv--in')) (function () {
      // InvoiceNaija: change a quantity and the whole invoice follows, down to the amount in words. When it is
      // paid the dot lands as the stamp, the receipt slides out and the wall changes.
      var paper = $('.lv-paper', lv);
      var stamp = $('.lv-stamp', lv);
      var rcpt = $('.lv-rcpt', lv);
      var number = $('.lv-rcpt__no', lv);
      var words = $('.lv-words', lv);
      var sums = $$('.lv-totals dd', lv);
      var WALLS = ['lilac', 'sky', 'signal', 'coral'];
      var turn = 0;
      var no = 3;
      var lines = $$('.lv-line', lv).map(function (tr) {
        var cells = tr.children;
        return { q: +tr.getAttribute('data-q'), p: +tr.getAttribute('data-p'), name: cells[0].textContent, cell: cells[1], sum: cells[2] };
      });
      var naira = function (n) { return '₦' + n.toLocaleString('en-NG', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
      var ONES = 'Zero One Two Three Four Five Six Seven Eight Nine Ten Eleven Twelve Thirteen Fourteen Fifteen Sixteen Seventeen Eighteen Nineteen'.split(' ');
      var TENS = '0 0 Twenty Thirty Forty Fifty Sixty Seventy Eighty Ninety'.split(' ');
      var small = function (n) {
        var h = Math.floor(n / 100);
        var r = n % 100;
        var s = h ? ONES[h] + ' Hundred' : '';
        if (r) s += (h ? ' and ' : '') + (r < 20 ? ONES[r] : TENS[Math.floor(r / 10)] + (r % 10 ? '-' + ONES[r % 10] : ''));
        return s;
      };
      var spell = function (n) {
        var out = [];
        [[1e9, ' Billion'], [1e6, ' Million'], [1e3, ' Thousand'], [1, '']].forEach(function (u) {
          var k = Math.floor(n / u[0]);
          n -= k * u[0];
          if (k) out.push([small(k) + u[1], u[0] === 1 && k < 100]);
        });
        return out.reduce(function (all, o) { return all ? all + (o[1] ? ' and ' : ', ') + o[0] : o[0]; }, '') || 'Zero';
      };
      var was = null;
      var add = function (still) {
        var sub = 0;
        lines.forEach(function (l) { sub += l.q * l.p; l.sum.textContent = naira(l.q * l.p); l.show.textContent = l.q; });
        var off = Math.round(sub * 5) / 100;
        var vat = Math.round((sub - off) * 7.5) / 100;
        var now = [sub, off, vat, sub - off + vat];
        var kobo = Math.round(now[3] * 100);
        words.textContent = spell(Math.floor(kobo / 100)) + ' Naira' + (kobo % 100 ? ', ' + spell(kobo % 100) + ' Kobo' : '') + ' Only';
        var o = { k: still || !was ? 1 : 0 };
        var from = was || now;
        var draw = function () { sums.forEach(function (d, i) { d.textContent = (i === 1 ? '−' : '') + naira(from[i] + (now[i] - from[i]) * o.k); }); };
        if (o.k) draw(); else gsap.to(o, { k: 1, duration: 0.5, ease: 'power2.out', onUpdate: draw });
        was = now;
      };
      var paid = null;
      var rest = null;
      var lift = function () {
        if (paid) paid.kill();
        gsap.to(rcpt, { x: 190, rotation: 9, autoAlpha: 0, duration: 0.35, ease: 'power2.in', overwrite: true });
        gsap.to(stamp, { scale: 1.6, autoAlpha: 0, duration: 0.25, ease: 'power2.out', overwrite: true });
      };
      var land = function () {
        no++;
        number.textContent = 'Receipt RCP-2026-' + ('000' + no).slice(-4);
        paid = gsap.timeline();
        paid.fromTo(stamp, { autoAlpha: 1, y: -420, scale: 0.36, rotation: 0 }, { y: 0, duration: 0.5, ease: 'power2.in', immediateRender: false, overwrite: true })
          .add(function () { paint(WALLS[turn++ % WALLS.length], stamp); })
          .to(stamp, { scale: 1.12, scaleY: 0.9, duration: 0.1 })
          .to(stamp, { scale: 1, duration: 0.45, ease: 'back.out(3)' })
          .to(paper, { y: 7, duration: 0.08, yoyo: true, repeat: 1 }, '<-0.05')
          .fromTo(rcpt, { autoAlpha: 1, x: 190, rotation: 9 }, { x: 0, rotation: 0, duration: 1, ease: 'expo.out', immediateRender: false, overwrite: true }, '+=0.15')
          .add(function () { rest = later(6, demo); });
      };
      var change = function (l, by) {
        var q = Math.min(99, Math.max(1, l.q + by));
        if (q === l.q) return;
        l.q = q;
        if (rest) rest.stop();
        lift();
        add();
        gsap.fromTo(l.show, { y: by > 0 ? 12 : -12, opacity: 0 }, { y: 0, opacity: 1, duration: 0.35, ease: 'back.out(3)' });
        rest = later(1.5, land);
      };
      lines.forEach(function (l) {
        l.cell.innerHTML = '<span class="lv-q"><button type="button">−</button><b>' + l.q + '</b><button type="button">+</button></span>';
        l.show = $('b', l.cell);
        l.keys = $$('button', l.cell);
        [-1, 1].forEach(function (by, i) {
          l.keys[i].setAttribute('aria-label', (by > 0 ? 'One more: ' : 'One fewer: ') + l.name);
          l.keys[i].addEventListener('click', function () { thanks(); change(l, by); });
        });
      });
      // Left alone, the dot changes a number itself
      var demo = function () {
        var l = lines[turn % 2];
        var by = l.q > 11 ? -1 : 1;
        var t = gsap.timeline();
        press(t, l.keys[by > 0 ? 1 : 0]);
        t.add(function () { change(l, by); }, '-=0.3').to(ball, { autoAlpha: 0, duration: 0.2 });
      };
      add(true);
      var rows = $$('.lv-line, .lv-totals div, .lv-words, .lv-bank', lv);
      gsap.set([stamp, rcpt], { autoAlpha: 0 });
      gsap.fromTo(rows, { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: 0.45, stagger: 0.09, ease: 'power2.out', delay: 1.3 });
      rest = later(3.2, land);
    })();

    else if (lv.classList.contains('lv--cw')) (function () {
      // Car wash: pick a wash and it is booked, the car drives in dirty, and the dot (or the visitor, by rubbing)
      // washes it clean.
      var car = $('.lv-car', lv);
      var booked = $('.lv-card--booked', lv);
      var check = $('.lv-tick', booked);
      var toast = $('.lv-toast', lv);
      var purse = $('.lv-wallet', lv);
      var plate = $('.lv-plate', lv);
      var wheels = $$('.lv-car__spoke', lv);
      var hood = $('.lv-car__hood', lv);
      var suds = $$('.lv-car__suds i', lv);
      var WASHES = [
        { price: 1500, suv: false, engine: false, car: 'Toyota Corolla, LND 482 KJ' },
        { price: 2000, suv: true, engine: false, car: 'Toyota RAV4, KJA 219 BT' },
        { price: 2000, suv: false, engine: true, car: 'Honda Accord, EKY 604 GD' }
      ];
      var money = 12500;
      var turn = 0;
      var play = null;
      var rest = null;
      var left = 0;
      var own = false;
      var menu = $$('.lv-menu li', lv).map(function (li) {
        var b = document.createElement('button');
        b.type = 'button';
        b.innerHTML = li.innerHTML;
        li.textContent = '';
        li.appendChild(b);
        return li;
      });
      var off = function () { return -(car.getBoundingClientRect().right + 40 - (parseFloat(gsap.getProperty(car, 'x')) || 0)); };
      // The mud, one splash over every spot the foam will cover
      var mud = suds.map(function (s, i) {
        var m = document.createElement('i');
        m.className = 'lv-mud';
        m.style.cssText = s.style.cssText + ';--r:' + (i * 47 % 90) + 'deg';
        s.parentNode.insertBefore(m, s.parentNode.firstChild);
        return m;
      });
      gsap.set(mud, { scale: 0 });
      gsap.set($$('.lv-shine path', lv), { scale: 0, transformOrigin: '50% 50%' });
      var clean = function (i) {
        if (mud[i].done) return;
        mud[i].done = true;
        left--;
        gsap.to(mud[i], { scale: 0, duration: 0.35, ease: 'power2.in' });
        gsap.timeline().fromTo(suds[i], { scale: 0, y: 0 }, { scale: 1, duration: 0.4, ease: 'back.out(2)' }).to(suds[i], { y: 70, scale: 0, duration: 0.7, ease: 'power2.in' }, '+=0.35').set(suds[i], { y: 0 });
        if (!left) shine();
      };
      var shine = function () {
        if (play) { play.kill(); play = null; }
        gsap.to(ball, { autoAlpha: 0, scale: 0.4, duration: 0.3 });
        gsap.timeline({ delay: 0.7 })
          .fromTo(car, { scaleY: 0.96, transformOrigin: '50% 100%' }, { scaleY: 1, duration: 0.6, ease: 'elastic.out(1.2, 0.4)' })
          .fromTo('.lv-car__lamp', { scale: 1.9, transformOrigin: '50% 50%' }, { scale: 1, duration: 0.7, ease: 'back.out(2)' }, '<')
          .fromTo('.lv-shine path', { scale: 0, transformOrigin: '50% 50%' }, { scale: 1, duration: 0.4, ease: 'back.out(2)', stagger: 0.08 }, '<')
          .to('.lv-shine path', { scale: 0, duration: 0.35, stagger: 0.06 }, '+=0.7')
          .fromTo(toast, { autoAlpha: 0, y: 34, scale: 0.9 }, { autoAlpha: 1, y: 0, scale: 1, duration: 0.6, ease: 'back.out(1.8)' }, 0.3);
        rest = later(own ? 9 : 5.5, function () { wash((turn + 1) % 3, true); });
      };
      // The dot as the sponge, from splash to splash
      var scrub = function () {
        if (play) play.kill();
        var path = mud.map(function (m, i) { return i; }).filter(function (i) { return !mud[i].done; }).sort(function (a, b) { return parseFloat(mud[a].style.getPropertyValue('--x')) - parseFloat(mud[b].style.getPropertyValue('--x')); });
        play = gsap.timeline();
        play.set(ball, { autoAlpha: B.lite ? 0 : 1, scale: 1.5 });
        path.forEach(function (i, n) {
          play.to(ball, { x: function () { return at(mud[i]).x; }, y: function () { return at(mud[i]).y; }, duration: n ? 0.2 : 0.5, ease: n ? 'sine.inOut' : 'power3.inOut' }).add(function () { clean(i); });
        });
      };
      var arrive = function () {
        if (WASHES[turn].engine) gsap.to(hood, { rotation: -34, svgOrigin: '277 60', duration: 0.6, ease: 'back.out(1.8)' });
        if (left && !own) rest = later(1.5, scrub);
      };
      var wash = function (n, dot) {
        if (play) play.kill();
        if (rest) rest.stop();
        own = !dot;
        var w = WASHES[n];
        play = gsap.timeline();
        play.to(toast, { autoAlpha: 0, y: -14, duration: 0.3 }, 0).to(booked, { autoAlpha: 0, duration: 0.3 }, 0)
          .to(hood, { rotation: 0, svgOrigin: '277 60', duration: 0.3 }, 0)
          .to(wheels, { rotation: '+=720', transformOrigin: '50% 50%', duration: 0.9, ease: 'power2.in' }, 0)
          .to(car, { x: off, duration: 0.9, ease: 'power2.in' }, 0);
        if (dot) press(play, menu[n].firstChild);
        play.add(function () {
          turn = n;
          menu.forEach(function (m, i) { m.classList.toggle('is-on', i === n); });
          plate.textContent = w.car;
          car.classList.toggle('is-suv', w.suv);
          left = mud.length;
          mud.forEach(function (m) { m.done = false; });
          gsap.set(mud, { scale: 1 });
          if (money < w.price + 4000) money = 14500;
        });
        var from = { v: money };
        play.to(from, { v: function () { return money - w.price; }, duration: 0.7, ease: 'power2.out', onStart: function () { from.v = money; }, onUpdate: function () { purse.textContent = '₦' + Math.round(from.v).toLocaleString('en-NG'); }, onComplete: function () { money -= w.price; } }, '-=0.2')
          .fromTo(booked, { autoAlpha: 0, scale: 0.86 }, { autoAlpha: 1, scale: 1, duration: 0.5, ease: 'back.out(2)' }, '<')
          .to(ball, { autoAlpha: 0, duration: 0.2 }, '<')
          .fromTo(check, { scale: 0 }, { scale: 1, duration: 0.5, ease: 'back.out(3)' }, '<0.2')
          .to(wheels, { rotation: '+=900', transformOrigin: '50% 50%', duration: 1.5, ease: 'power3.out' }, '<')
          .to(car, { x: 0, duration: 1.5, ease: 'power3.out' }, '<')
          .add(arrive);
      };
      menu.forEach(function (li, i) { li.firstChild.addEventListener('click', function () { thanks(); wash(i); }); });
      // Rub the car: every splash the pointer passes comes off
      car.addEventListener('pointermove', function (e) {
        if (!left) return;
        var hit = false;
        mud.forEach(function (m, i) {
          if (m.done) return;
          var r = m.getBoundingClientRect();
          if (Math.hypot(e.clientX - r.left - r.width / 2, e.clientY - r.top - r.height / 2) < r.width * 0.95) { hit = true; clean(i); }
        });
        if (!hit || own) return;
        own = true;
        thanks();
        if (rest) rest.stop();
        if (left) rest = later(5, scrub);
        gsap.to(ball, { autoAlpha: 0, duration: 0.2 });
        if (play && !gsap.isTweening(car)) { play.kill(); play = null; }
      });
      gsap.set(car, { x: off });
      gsap.set([booked, toast], { autoAlpha: 0 });
      menu[0].classList.remove('is-on');
      gsap.delayedCall(1.1, function () { wash(0, true); });
    })();
  }

  if (!ST) return;

  /* 2. The facts: each one drops into place on its own colour */
  var facts = $('.lp-facts__row');
  if (facts) B.near(facts, function () {
    gsap.from($$('.lp-fact', facts), { yPercent: 104, duration: 1.1, ease: 'expo.out', stagger: 0.08, scrollTrigger: { trigger: facts, start: 'top 92%', once: true } });
  });

  /* 5. Capabilities: each area's name rises in on its colour, and its rows follow */
  $$('.lp-group').forEach(function (g) {
    B.near(g, function () {
      gsap.from($('.lp-group__head', g), { y: 90, rotation: 2, transformOrigin: '0% 100%', duration: 1.1, ease: 'expo.out', clearProps: 'transform', scrollTrigger: { trigger: g, start: 'top 92%', once: true } });
      gsap.from(B.split($('h3', g)), { yPercent: 110, duration: 1, ease: 'expo.out', stagger: 0.05, scrollTrigger: { trigger: g, start: 'top 80%', once: true } });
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
