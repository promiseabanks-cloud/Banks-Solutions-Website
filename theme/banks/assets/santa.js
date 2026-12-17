/* Christmas offer (/santa/): the running price, the live slot counter and the claim form.
   Without this file every card shows its own prices and the form posts normally. */
(function () {
  var gsap = window.gsap;
  var B = window.Banks || {};
  var S = window.BanksSanta;
  var motion = gsap && !B.reduce;
  var hdrs = function () { var h = { Accept: 'application/json' }; if (S && S.nonce) h['X-WP-Nonce'] = S.nonce; return h; };
  var naira = function (n) { return '₦' + Math.round(n).toLocaleString('en-NG'); };
  var range = function (lo, hi) { return lo === hi ? naira(lo) : naira(lo) + ' – ' + naira(hi); };
  document.documentElement.classList.add('sx-js');

  /* Entrance: headline by lines, the photo bounces in, then the price sticker and the order pop */
  if (motion) {
    var title = document.querySelector('.sx-title');
    var tl = gsap.timeline({ delay: 0.15 });
    if (title && B.split) tl.from(B.split(title, 'lines'), { yPercent: 110, duration: 1.2, ease: 'expo.out', stagger: 0.08 });
    tl.from('.sx-eyebrow, .sx-lede, .sx-hero__cta', { y: 26, opacity: 0, duration: 0.9, stagger: 0.08 }, '-=0.9');
    if (!B.lite) {
      tl.from('.sx-hero__sun', { scale: 0.6, opacity: 0, duration: 1, ease: 'back.out(1.6)' }, 0.1)
        .from('.sx-hero__img', { scale: 0.85, opacity: 0, duration: 1.1, ease: 'back.out(1.4)' }, 0.25)
        .from('.sx-sticker', { scale: 0, rotate: -40, duration: 0.8, ease: 'back.out(2.4)' }, 0.8)
        .from('.sx-ping', { y: 30, opacity: 0, duration: 0.8, ease: 'back.out(1.8)' }, 1)
        .from('.sx-bubble', { scale: 0, duration: 0.6, ease: 'back.out(3)', stagger: 0.1 }, 0.6);
      if (window.ScrollTrigger) gsap.from('.sx-card', { y: 120, opacity: 0, duration: 1, ease: 'back.out(1.3)', stagger: 0.08, clearProps: 'transform,opacity', scrollTrigger: { trigger: '.sx-deck', start: 'top 85%', once: true } });
      if (window.ScrollTrigger) gsap.from('.sx-ticket', { y: 24, opacity: 0, duration: 0.6, ease: 'expo.out', stagger: 0.03, clearProps: 'transform,opacity', scrollTrigger: { trigger: '.sx-tickets', start: 'top 85%', once: true } });
    }
  }

  if (!S) return;

  /* Live slot counter: the page may be cached, so ask the site for the real number */
  var slotsBox = document.querySelector('[data-slots]');
  var paint = function (left, fresh) {
    if (!slotsBox) return;
    var n = slotsBox.querySelector('[data-slots-left]');
    if (n) n.textContent = left;
    var dots = slotsBox.querySelectorAll('.sx-ticket');
    var taken = S.slots - left;
    dots.forEach(function (d, i) {
      var was = d.classList.contains('is-taken');
      d.classList.toggle('is-taken', i < taken);
      var st = d.querySelector('.sx-ticket__state');
      if (st) st.textContent = i < taken ? 'Taken' : 'Open';
      if (fresh && !was && i < taken) {
        d.classList.add('is-new');
        setTimeout(function () { d.classList.remove('is-new'); }, 600);
      }
    });
  };
  if (window.fetch && slotsBox) {
    fetch(S.rest, { headers: hdrs(), cache: 'no-store', credentials: 'same-origin' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) { if (d && typeof d.left === 'number') paint(d.left); })
      .catch(function () {});
  }

  var form = document.querySelector('[data-santa]');
  if (!form) return;
  form.elements.banks_t.value = Math.floor(Date.now() / 1000);
  var keep = (100 - S.discount) / 100;
  var total = form.querySelector('[data-total]');
  var was = total.querySelector('[data-was]');
  var now = total.querySelector('[data-now]');
  var save = total.querySelector('[data-save]');
  var custom = total.querySelector('[data-custom]');
  var optTag = form.querySelector('[data-problem-opt]');
  var shown = { lo: 0, hi: 0 };
  total.classList.add('is-live');

  var tween = function (lo, hi) {
    var o = { lo: shown.lo, hi: shown.hi };
    shown = { lo: lo, hi: hi };
    if (!motion) { now.textContent = range(lo, hi); return; }
    gsap.to(o, { lo: lo, hi: hi, duration: 0.6, ease: 'power3.out', onUpdate: function () { now.textContent = range(Math.round(o.lo / 1000) * 1000, Math.round(o.hi / 1000) * 1000); }, onComplete: function () { now.textContent = range(lo, hi); } });
  };

  var update = function () {
    var pkg = (form.querySelector('input[name="package"]:checked') || {}).value;
    var picked = Array.prototype.map.call(form.querySelectorAll('input[name="addons[]"]:checked'), function (i) { return i.value; });
    var base = pkg && S.packages[pkg] ? S.packages[pkg].price : 0;
    var lo = base, hi = base;
    picked.forEach(function (k) { var a = S.addons[k]; if (a) { lo += a[1]; hi += a[2]; } });
    var other = picked.indexOf('other') > -1 || (pkg === 'app' && !picked.length);
    if (optTag) optTag.textContent = other ? 'please tell us' : 'optional';
    custom.hidden = !other;
    if (!lo) {
      was.parentNode.hidden = true;
      save.hidden = true;
      now.textContent = 'Pick what it should do';
      shown = { lo: 0, hi: 0 };
      return;
    }
    was.parentNode.hidden = false;
    was.textContent = range(lo, hi);
    tween(lo * keep, hi * keep);
    var sLo = lo - lo * keep, sHi = hi - hi * keep;
    save.hidden = false;
    save.textContent = 'You save ' + range(sLo, sHi);
  };
  form.addEventListener('change', update);
  update();

  /* Send: claim the slot without leaving the page */
  var err = form.querySelector('[data-error]');
  var btn = form.querySelector('button[type="submit"]');
  var done = document.querySelector('[data-done]');
  var showErr = function (msg, fields) {
    err.textContent = msg;
    err.hidden = false;
    (fields || []).forEach(function (f) {
      var el = form.querySelector('[data-field="' + f + '"]');
      if (el) el.classList.add('is-invalid');
    });
    var first = form.querySelector('.is-invalid input, .is-invalid textarea');
    if (first) first.focus();
  };
  form.addEventListener('input', function (e) {
    var f = e.target.closest('.is-invalid');
    if (f) f.classList.remove('is-invalid');
  });

  form.addEventListener('submit', function (e) {
    if (!window.fetch || !window.FormData) return;
    e.preventDefault();
    err.hidden = true;
    form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
    var label = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Stamping your ticket…';
    fetch(S.rest, { method: 'POST', body: new FormData(form), headers: hdrs(), credentials: 'same-origin' })
      .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
      .then(function (res) {
        if (!res.ok) {
          btn.disabled = false;
          btn.textContent = label;
          showErr(res.d.message || 'Something went wrong. Please try again.', res.d.fields);
          return;
        }
        var d = res.d;
        paint(d.left, true);
        done.querySelector('[data-done-title]').textContent = d.kind === 'slot' ? 'Ticket ' + d.slot + ' is yours, ' + d.name.split(' ')[0] + '!' : 'You’re on the waiting list.';
        done.querySelector('[data-done-text]').textContent = 'Your reference is ' + d.ref + '. We’ve emailed you a copy. Someone from Banks Solutions will reply within 24 hours with your confirmed price' + (d.kind === 'slot' ? ', and then you pay the ' + naira(S.deposit) + ' deposit to start.' : '. If a slot opens up, you’re next.');
        form.hidden = true;
        done.hidden = false;
        done.focus({ preventScroll: true });
        var y = done.getBoundingClientRect().top + window.scrollY - 120;
        if (B.lenis) B.lenis.scrollTo(y, { duration: 0.9 }); else window.scrollTo({ top: y, behavior: motion ? 'smooth' : 'auto' });
        if (motion) {
          gsap.from(done, { scale: 0.92, opacity: 0, duration: 0.9, ease: 'expo.out' });
        }
      })
      .catch(function () {
        btn.disabled = false;
        btn.textContent = label;
        showErr('We could not reach the site. Check your connection and try again.');
      });
  });

})();
