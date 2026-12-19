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

  /* Entrance: headline by lines, the pill pops, the photo bounces in, then the sticker and the order card.
     Everything further down pops in as it scrolls into view. */
  var settle = function (els) { gsap.set(els, { transition: 'none' }); return 'transform,opacity,transition,visibility'; };
  var onView = function (sel, vars, trigger) {
    var els = gsap.utils.toArray(sel);
    if (!els.length || !window.ScrollTrigger) return;
    vars.clearProps = settle(els);
    vars.scrollTrigger = { trigger: trigger || els[0], start: 'top 86%', once: true };
    gsap.from(els, vars);
  };
  if (motion) {
    var title = document.querySelector('.sx-title');
    var tl = gsap.timeline({ delay: 0.15 });
    if (title && B.split) tl.from(B.split(title, 'lines'), { yPercent: 110, rotate: 3, duration: 1.2, ease: 'expo.out', stagger: 0.08 });
    tl.from('.sx-pill', { scale: 0.4, rotate: -14, duration: 0.9, ease: 'back.out(2.6)' }, 0.55)
      .from('.sx-kicker, .sx-lede, .sx-hero__cta', { y: 26, opacity: 0, duration: 0.9, stagger: 0.08 }, 0.35);
    if (!B.lite) {
      tl.from('.sx-hero__sun', { scale: 0.6, opacity: 0, duration: 1, ease: 'back.out(1.6)' }, 0.1)
        .from('.sx-hero__img', { scale: 0.85, opacity: 0, duration: 1.1, ease: 'back.out(1.4)' }, 0.25)
        .from('.sx-sticker', { scale: 0, rotate: -40, duration: 0.8, ease: 'back.out(2.4)' }, 0.8)
        .from('.sx-ping', { y: 30, opacity: 0, duration: 0.8, ease: 'back.out(1.8)' }, 1)
        .from('.sx-bubble', { scale: 0, duration: 0.6, ease: 'back.out(3)', stagger: 0.1 }, 0.6)
        .from('.sx-ticker', { xPercent: -30, opacity: 0, duration: 1, ease: 'expo.out' }, 0.9);

      onView('.sx-slots__big', { scale: 0, rotate: -30, duration: 0.8, ease: 'back.out(2.4)' });
      onView('.sx-tickets li', { y: 40, scale: 0.6, rotate: function (i) { return i % 2 ? 14 : -14; }, opacity: 0, duration: 0.7, ease: 'back.out(2)', stagger: { each: 0.035, from: 'start' } }, '.sx-tickets');
      onView('.sx-show__tabs li', { x: -50, opacity: 0, duration: 0.7, ease: 'back.out(1.6)', stagger: 0.07 }, '.sx-show');
      onView('.sx-show__pane.is-on .sx-browser', { y: 90, rotate: -4, opacity: 0, duration: 1.1, ease: 'back.out(1.3)' }, '.sx-show');
      onView('.sx-show__pane.is-on .sx-show__phone', { x: 120, rotate: 24, opacity: 0, duration: 1.1, delay: 0.25, ease: 'back.out(1.5)' }, '.sx-show');
      onView('.sx-show__pane.is-on .sx-show__cap', { y: 30, scale: 0.8, opacity: 0, duration: 0.8, delay: 0.5, ease: 'back.out(2)' }, '.sx-show');
      onView('.sx-work__more', { y: 30, opacity: 0, duration: 0.8, ease: 'back.out(2)' });
      onView('.sx-pack', { y: 60, rotate: function (i) { return i % 2 ? 4 : -4; }, opacity: 0, duration: 0.9, ease: 'back.out(1.6)', stagger: 0.08 }, '.sx-packs');
      onView('.sx-chip', { scale: 0.5, opacity: 0, duration: 0.5, ease: 'back.out(2.2)', stagger: 0.025 }, '.sx-chips');
      onView('.sx-total', { x: 60, rotate: 3, opacity: 0, duration: 1, ease: 'back.out(1.4)' });
      onView('.sx-claim', { y: 60, opacity: 0, duration: 0.9, ease: 'back.out(1.4)' });
      onView('.sx-gift', { y: 90, rotate: function (i) { return [-8, 6, -5, 7, -6, 5][i % 6]; }, opacity: 0, duration: 0.9, ease: 'back.out(1.6)', stagger: 0.08 }, '.sx-gifts');
      onView('.sx-made__list > *', { y: 50, opacity: 0, duration: 0.8, ease: 'back.out(1.6)', stagger: 0.08 }, '.sx-made__list');
      onView('.sx-review', { y: -70, rotate: function (i) { return i % 2 ? 10 : -10; }, opacity: 0, duration: 0.9, ease: 'back.out(1.8)', stagger: 0.12 }, '.sx-reviews__grid');
      onView('.sx-terms__card', { scale: 0.9, rotate: -2, opacity: 0, duration: 0.9, ease: 'back.out(1.6)' });
      onView('.sx-cta .b-btn', { scale: 0.5, opacity: 0, duration: 0.8, ease: 'back.out(2.6)' });
    }
  }

  /* Our work: tap a client to swap the browser and phone; plays through on its own until someone taps */
  var show = document.querySelector('[data-show]');
  if (show) {
    var tabs = show.querySelectorAll('[data-show-tab]');
    var panes = show.querySelectorAll('[data-show-pane]');
    var cur = 0, auto = !!motion && !B.lite, bar = null;
    var go = function (n, user) {
      if (n === cur) return;
      var from = panes[cur], to = panes[n];
      tabs[cur].classList.remove('is-on');
      tabs[n].classList.add('is-on');
      tabs[n].setAttribute('aria-pressed', 'true');
      tabs[cur].setAttribute('aria-pressed', 'false');
      cur = n;
      if (motion) {
        gsap.to(from, { opacity: 0, duration: 0.3, onComplete: function () { from.classList.remove('is-on'); gsap.set(from, { clearProps: 'opacity' }); } });
        to.classList.add('is-on');
        gsap.fromTo(to.querySelector('.sx-browser'), { y: 40, rotate: -2, opacity: 0 }, { y: 0, rotate: 0, opacity: 1, duration: 0.8, ease: 'back.out(1.4)', clearProps: 'transform,opacity' });
        gsap.fromTo(to.querySelector('.sx-show__phone'), { x: 70, rotate: 20, opacity: 0 }, { x: 0, rotate: 0, opacity: 1, duration: 0.9, delay: 0.12, ease: 'back.out(1.6)', clearProps: 'transform,opacity' });
        gsap.fromTo(to.querySelector('.sx-show__cap'), { y: 20, scale: 0.85, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.6, delay: 0.25, ease: 'back.out(2)', clearProps: 'transform,opacity' });
      } else {
        from.classList.remove('is-on');
        to.classList.add('is-on');
      }
      if (user) auto = false;
      run();
    };
    var watch = null;
    var run = function () {
      if (bar) bar.kill();
      bar = null;
      if (motion) gsap.set(show.querySelectorAll('.sx-show__bar'), { scaleX: 0 });
      if (!auto) return;
      bar = gsap.fromTo(tabs[cur].querySelector('.sx-show__bar'), { scaleX: 0 }, { scaleX: 1, duration: 6, ease: 'none', paused: true, onComplete: function () { go((cur + 1) % tabs.length); } });
      if (watch && watch.isActive) bar.play();
    };
    tabs.forEach(function (t, i) {
      t.setAttribute('aria-pressed', i === 0 ? 'true' : 'false');
      t.addEventListener('click', function () { go(i, true); });
    });
    if (auto && window.ScrollTrigger) {
      watch = ScrollTrigger.create({ trigger: show, start: 'top 80%', end: 'bottom 20%', onToggle: function (st) { if (bar) { if (st.isActive) bar.play(); else bar.pause(); } } });
      run();
    } else auto = false;
  }

  if (!S) return;

  /* Live slot counter: the page may be cached, so ask the site for the real number */
  var slotsBox = document.querySelector('[data-slots]');
  var nextNo = function () { return ''; };
  var claimHead = document.querySelector('[data-claim-title]');
  var claimLabel = function () { var n = nextNo(); if (claimHead && n) claimHead.textContent = 'Claim ticket ' + n; };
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
      var no = d.querySelector('.sx-ticket__no').textContent;
      if (st) st.textContent = i < taken ? 'Taken' : (i === taken ? 'Next' : 'Open');
      d.classList.toggle('is-next', i === taken);
      if (i < taken) { d.setAttribute('aria-disabled', 'true'); d.setAttribute('tabindex', '-1'); d.setAttribute('aria-label', 'Ticket ' + no + ', taken'); }
      else { d.removeAttribute('aria-disabled'); d.removeAttribute('tabindex'); d.setAttribute('aria-label', 'Ticket ' + no + ', open. Claim it'); }
      if (fresh && !was && i < taken) {
        d.classList.add('is-new');
        setTimeout(function () { d.classList.remove('is-new'); }, 600);
      }
    });
  };
  nextNo = function () { var n = slotsBox && slotsBox.querySelector('.sx-ticket.is-next .sx-ticket__no'); return n ? n.textContent : ''; };
  if (slotsBox) {
    slotsBox.addEventListener('click', function (e) {
      var t = e.target.closest('.sx-ticket');
      if (!t) return;
      e.preventDefault();
      if (t.classList.contains('is-taken')) return;
      var next = slotsBox.querySelector('.sx-ticket.is-next') || t;
      next.classList.remove('is-picked');
      void next.offsetWidth;
      next.classList.add('is-picked');
      setTimeout(function () { next.classList.remove('is-picked'); }, 800);
      claimLabel();
      var target = document.getElementById('build');
      if (!target) return;
      var y = target.getBoundingClientRect().top + window.scrollY - 90;
      setTimeout(function () {
        if (B.lenis) B.lenis.scrollTo(y, { duration: 1.1 }); else window.scrollTo({ top: y, behavior: motion ? 'smooth' : 'auto' });
        var first = (document.querySelector('[data-gate]:not(.is-done) input[name="name"]')) || document.querySelector('input[name="package"]:checked') || document.querySelector('input[name="package"]');
        if (first) setTimeout(function () { first.focus({ preventScroll: true }); }, motion ? 900 : 0);
      }, motion ? 350 : 0);
    });
  }
  if (window.fetch && slotsBox) {
    fetch(S.rest, { headers: hdrs(), cache: 'no-store', credentials: 'same-origin' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) { if (d && typeof d.left === 'number') { paint(d.left); claimLabel(); } })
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

  /* Step 1: save name, email and phone straight away, then open the rest of the form */
  var gate = form.querySelector('[data-gate]');
  var after = form.querySelectorAll('[data-after-gate]');
  var gateBtn = form.querySelector('[data-gate-next]');
  var gateErr = form.querySelector('[data-gate-error]');
  var gateHi = form.querySelector('[data-gate-hi]');
  var gated = !!(gate && gateBtn && window.fetch && window.FormData && S.lead);
  var openRest = function (d, scroll) {
    form.elements.lead.value = d.ref;
    form.elements.lk.value = d.k;
    ['name', 'email', 'phone'].forEach(function (k) { if (d[k]) form.elements[k].value = d[k]; });
    gate.classList.add('is-done');
    gateHi.textContent = 'Hi ' + String(d.name || '').split(' ')[0] + ', your details are saved. Now choose what you need.';
    gateBtn.parentNode.hidden = true;
    after.forEach(function (el) { el.hidden = false; });
    if (scroll) {
      var tgt = form.querySelector('.sx-calc');
      var y = tgt.getBoundingClientRect().top + window.scrollY - 100;
      if (B.lenis) B.lenis.scrollTo(y, { duration: 0.9 }); else window.scrollTo({ top: y, behavior: motion ? 'smooth' : 'auto' });
      if (motion) gsap.from(tgt, { y: 40, opacity: 0, duration: 0.8, ease: 'expo.out' });
    }
  };
  if (gated) {
    gateBtn.hidden = false;
    after.forEach(function (el) { el.hidden = true; });
    gateBtn.addEventListener('click', function () {
      gateErr.hidden = true;
      gate.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
      var fd = new FormData();
      ['name', 'email', 'phone', 'banks_hp'].forEach(function (k) { fd.append(k, form.elements[k].value); });
      var label = gateBtn.textContent;
      gateBtn.disabled = true;
      gateBtn.textContent = 'Saving…';
      fetch(S.lead, { method: 'POST', body: fd, headers: hdrs(), credentials: 'same-origin' })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (res) {
          gateBtn.disabled = false;
          gateBtn.textContent = label;
          if (!res.ok) {
            gateErr.textContent = res.d.message || 'Something went wrong. Please try again.';
            gateErr.hidden = false;
            (res.d.fields || []).forEach(function (f) { var el = gate.querySelector('[data-field="' + f + '"]'); if (el) el.classList.add('is-invalid'); });
            var first = gate.querySelector('.is-invalid input');
            if (first) first.focus();
            return;
          }
          openRest(res.d, true);
        })
        .catch(function () {
          gateBtn.disabled = false;
          gateBtn.textContent = label;
          gateErr.textContent = 'We could not reach the site. Check your connection and try again.';
          gateErr.hidden = false;
        });
    });
    /* Coming back from a reminder email: the details are already saved */
    var qs = new URLSearchParams(window.location.search);
    if (qs.get('lead') && qs.get('lk')) {
      fetch(S.lead + '?lead=' + encodeURIComponent(qs.get('lead')) + '&lk=' + encodeURIComponent(qs.get('lk')), { headers: hdrs(), cache: 'no-store', credentials: 'same-origin' })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (d) { if (d && d.ref) openRest(d, false); })
        .catch(function () {});
    }
  }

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
        claimLabel();
        done.querySelector('[data-done-title]').textContent = d.kind === 'slot' ? 'Ticket ' + d.slot + ' is yours, ' + d.name.split(' ')[0] + '!' : 'You’re on the waiting list.';
        done.querySelector('[data-done-text]').textContent = 'Your reference is ' + d.ref + '. We’ve emailed you a copy' + (d.kind === 'slot' ? ', with your payment link. Pay the ' + naira(S.deposit) + ' deposit to lock your slot in, and your client portal opens as soon as it is confirmed. We will also reply within 24 hours with your confirmed price.' : '. Someone from Banks Solutions will reply within 24 hours. If a slot opens up, you’re next.');
        var payWrap = done.querySelector('[data-done-pay-wrap]');
        var payLink = done.querySelector('[data-done-pay]');
        if (payWrap && payLink && d.pay) { payLink.href = d.pay; payWrap.hidden = false; }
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
