/* Free guide (/free-guide/). Eight dots roll into the pipe and one drops out at every hole. Tap a hole and it is
   plugged: one more customer reaches the end. The form opens the guide on this page. Plugging, the form and
   the ticks work with reduced motion too; without this script the guide is simply open. */
(function () {
  'use strict';
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var motion = !!gsap && !B.reduce;
  var hero = document.querySelector('.fg-hero');
  var guide = document.querySelector('.fg-guide');
  if (!hero || !guide) return;

  /* 1. The guide stays shut until the form is sent; this browser remembers that it was */
  var shut = hero.querySelector('.fg-form');
  var card = hero.querySelector('.fg-in');
  var inside = document.querySelector('.fg-inside');
  var gate = shut && !shut.hidden;
  var KEY = 'banks-guide';
  var been = false;
  try { been = localStorage.getItem(KEY) === '1'; } catch (err) {}
  var open = function (first, line) {
    shut.hidden = true;
    card.hidden = false;
    inside.hidden = true;
    guide.classList.remove('is-shut');
    if (first) card.querySelector('.fg-card__title').textContent = 'You’re in, ' + first + '.';
    if (line) card.querySelector('.fg-in__say').textContent = line;
    if (ST) ST.refresh();
  };
  if (gate) {
    if (been) open();
    else guide.classList.add('is-shut');
  }
  var print = hero.querySelector('.fg-print');
  print.hidden = false;
  print.addEventListener('click', function () { window.print(); });

  var form = hero.querySelector('form');
  var alertBox = hero.querySelector('.fg-alert');
  if (form) form.addEventListener('submit', function (e) {
    e.preventDefault();
    var f = form.elements;
    var name = f.name.value.trim();
    var phone = f.phone.value.trim();
    var email = f.email.value.trim();
    var bad = [];
    if (name.length < 2) bad.push([f.name, 'Please enter your name.']);
    if (phone.replace(/\D+/g, '').length < 8) bad.push([f.phone, 'Please enter a valid WhatsApp number.']);
    if (email && !/\S+@\S+\.\S+/.test(email)) bad.push([f.email, 'Please check your email address.']);
    [f.name, f.phone, f.email].forEach(function (el) { el.classList.toggle('is-bad', bad.some(function (b) { return b[0] === el; })); });
    var fail = function (msg) { alertBox.textContent = msg; alertBox.hidden = false; };
    if (bad.length) { fail(bad[0][1]); bad[0][0].focus(); return; }
    alertBox.hidden = true;
    var send = form.querySelector('.fg-send');
    var label = send.textContent;
    send.disabled = true;
    send.textContent = 'Opening…';
    fetch(form.getAttribute('data-rest'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'start', name: name, phone: phone, email: email, hp: f.hp.value, page: 'free-guide', ref: document.referrer || '' })
    }).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
      .then(function (res) {
        send.disabled = false;
        send.textContent = label;
        if (!res.ok) { fail((res.d && res.d.message) || 'Something went wrong. Please try again.'); return; }
        try { localStorage.setItem(KEY, '1'); sessionStorage.setItem('banks-name', ''); } catch (err) {}
        var wa = res.d && res.d.whatsapp && res.d.whatsapp.ok;
        open(name.split(' ')[0], (wa ? 'We have also sent a copy to your WhatsApp. ' : email ? 'We have emailed you a copy too. ' : '') + 'Read it with your own website open in another tab, and tick the leaks you recognise.');
        if (window.gtag) { try { window.gtag('event', 'generate_lead', { source: 'free_guide' }); } catch (err) {} }
        setTimeout(function () { B.scrollTo(guide); }, motion ? 900 : 0);
      })
      .catch(function () { send.disabled = false; send.textContent = label; fail('Network error. Please try again.'); });
  });

  /* 2. The ticks: counted at the end, and carried into the brief */
  var ticks = Array.prototype.slice.call(guide.querySelectorAll('.fg-tick input'));
  var count = guide.querySelector('.fg-count');
  ticks.forEach(function (t) {
    t.addEventListener('change', function () {
      var on = ticks.filter(function (x) { return x.checked; });
      count.hidden = !on.length;
      count.textContent = 'You ticked ' + on.length + ' of 7.';
      try { sessionStorage.setItem('banks-ticks', on.map(function (x) { return x.value; }).join(' ')); } catch (err) {}
      if (motion && t.checked) gsap.fromTo(t.parentNode, { scale: 0.96 }, { scale: 1, duration: 0.6, ease: 'back.out(2.6)' });
    });
  });

  /* 3. The pipe */
  var title = hero.querySelector('.fg-title');
  var run = hero.querySelector('.fg-run');
  var tube = hero.querySelector('.fg-tube');
  var holes = Array.prototype.slice.call(hero.querySelectorAll('.fg-hole'));
  var till = hero.querySelector('.fg-till');
  var total = till.querySelector('b');
  var says = hero.querySelector('.fg-say__t');
  var shutN = 0;
  var tell = function (t) {
    says.textContent = t;
    if (motion) gsap.fromTo(says, { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5, ease: 'expo.out' });
  };
  var boxes = [hero.querySelector('.b-wrap'), says];
  var wall = motion ? B.wall(hero, boxes) : function (f) { if (B.wear) B.wear([hero], f); };
  var tones = ['lilac', 'lilac', 'sky', 'sky', 'coral', 'coral', 'sky', 'signal'];
  var tone = 'lilac';
  var plug = function (h) {
    if (h.classList.contains('is-shut')) return;
    h.classList.add('is-shut');
    h.setAttribute('aria-pressed', 'true');
    shutN++;
    total.textContent = 1 + shutN;
    tell(shutN === 7 ? 'All seven plugged. The guide shows you how.' : h.getAttribute('data-plug') + '.');
    if (motion) {
      gsap.fromTo(h.querySelector('i'), { scale: 0, y: -26 }, { scale: 1, y: 0, duration: 0.55, ease: 'back.out(2.4)' });
      gsap.fromTo(till, { scale: 1.14, transformOrigin: '100% 50%' }, { scale: 1, duration: 0.6, ease: 'back.out(2)' });
    }
    // The wall warms up as more customers get through.
    if (tones[shutN] !== tone) {
      tone = tones[shutN];
      var r = h.getBoundingClientRect();
      wall({ name: tone, deep: false }, r.left + r.width / 2, r.top + r.height * 0.7);
    }
  };
  holes.forEach(function (h) {
    h.disabled = false;
    h.addEventListener('click', function () { auto = false; plug(h); });
    h.addEventListener('mouseenter', function () { if (!h.classList.contains('is-shut')) tell(h.getAttribute('data-hole') + '. Tap to plug it.'); });
    h.addEventListener('focus', function () { if (!h.classList.contains('is-shut') && h.matches(':focus-visible')) tell(h.getAttribute('data-hole') + '.'); });
  });
  var auto = true;
  if (!motion) return;

  var tl = B.heroIn(title);
  tl.from('.fg-copy .p-lede, .fg-say', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from('.fg-card', { y: function () { return window.innerHeight; }, rotation: 3, duration: 1.3, ease: 'expo.out', clearProps: 'transform' }, 0.25)
    .from(tube, { scaleX: 0, transformOrigin: '0 50%', duration: 1.3, ease: 'expo.inOut' }, 0.35)
    .from(holes, { opacity: 0, duration: 0.4, stagger: 0.05 }, 1.25)
    .from(till, { xPercent: 110, duration: 0.9, ease: 'expo.out' }, 1.2);

  /* Eight dots, round and round. Each has a hole that is its own; when that is plugged it reaches the end. */
  var live = true;
  var dots = [];
  var n = B.lite ? 4 : 8;
  for (var i = 0; i < n; i++) {
    var d = document.createElement('i');
    d.className = 'fg-dot';
    d.setAttribute('aria-hidden', 'true');
    run.insertBefore(d, till);
    gsap.set(d, { autoAlpha: 0 });
    dots.push(d);
  }
  var size = { w: 0, h: 0, x: [] };
  var measure = function () {
    size.w = run.offsetWidth;
    size.h = tube.offsetHeight;
    size.end = till.offsetLeft + till.offsetWidth * 0.4;
    size.x = holes.map(function (h) { return h.offsetLeft; });
  };
  measure();
  window.addEventListener('resize', measure);
  var SPAN = 5.2;
  var send = function (d, k) {
    if (!live) { gsap.delayedCall(0.8, send, [d, k]); return; }
    var own = B.lite ? k * 2 : k;
    var hole = holes[own];
    var open_ = hole && !hole.classList.contains('is-shut');
    var to = open_ ? size.x[own] : size.end;
    var time = SPAN * (to + 40) / size.w;
    var y = size.h * 0.5;
    var t = gsap.timeline({ onComplete: function () { gsap.delayedCall(Math.max(0.2, SPAN + 1.2 - t.duration()), send, [d, k]); } });
    t.set(d, { x: -40, y: y, scale: 1, autoAlpha: 1 })
      .to(d, { x: to, duration: time, ease: 'none' });
    if (open_) {
      t.add(function () {
        // Plugged while this one was on its way: it rolls on.
        if (!hole.classList.contains('is-shut')) return;
        t.kill();
        gsap.to(d, { x: size.end, duration: SPAN * (size.end - to) / size.w, ease: 'none', onComplete: function () { gsap.set(d, { autoAlpha: 0 }); gsap.delayedCall(1, send, [d, k]); } });
      })
        .to(d, { x: '+=' + size.h * 0.16, duration: 0.6, ease: 'none' })
        .to(d, { y: size.h * 3.4, duration: 0.6, ease: 'power2.in' }, '<')
        .set(d, { autoAlpha: 0 });
    } else t.to(d, { scale: 0.4, autoAlpha: 0, duration: 0.18 });
  };
  dots.forEach(function (d, k) { gsap.delayedCall(1.7 + k * (SPAN + 1.2) / n, send, [d, k]); });

  /* Until somebody plugs a hole, the caption walks along them */
  var w = 0;
  var walk = function () {
    if (!auto || shutN) return;
    if (live) { tell(w % 8 === 7 ? 'Eight customers come in. Seven leak out.' : holes[w % 8].getAttribute('data-hole') + '. Tap ' + (w % 8 + 1) + ' to plug it.'); w++; }
    gsap.delayedCall(2.6, walk);
  };
  gsap.delayedCall(4.2, walk);
  if ('IntersectionObserver' in window) new IntersectionObserver(function (es) { live = es[0].isIntersecting && !document.hidden; }).observe(run);

  if (!ST) return;
  B.part(title);

  /* 4. The guide: the figure rises behind its words, the cost and the fix come in from their own sides */
  guide.querySelectorAll('.fg-leak').forEach(function (s) {
    B.near(s, function () {
      gsap.from(s.querySelector('.fg-leak__n'), { yPercent: 60, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: s, start: 'top 72%', once: true } });
      gsap.from(B.split(s.querySelector('h2')), { yPercent: 110, duration: 1.1, ease: 'expo.out', stagger: 0.03, scrollTrigger: { trigger: s.querySelector('h2'), start: 'top 88%', once: true } });
      var two = s.querySelector('.fg-two');
      gsap.from(two.children, { x: function (i) { return i ? 90 : -90; }, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.1, scrollTrigger: { trigger: two, start: 'top 88%', once: true } });
    });
  });
  document.querySelectorAll('.fg-sells__list li, .fg-list li').forEach(function (li) {
    B.near(li, function () {
      gsap.timeline({ scrollTrigger: { trigger: li, start: 'top 90%', once: true } })
        .from(li, { x: 60, opacity: 0, duration: 0.9, ease: 'expo.out' })
        .from(li.firstElementChild, { scale: 0, rotation: -60, duration: 0.7, ease: 'back.out(2.4)' }, 0.12);
    });
  });
})();
