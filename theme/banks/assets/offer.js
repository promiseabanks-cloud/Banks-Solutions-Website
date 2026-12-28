/* Year-end offer (/offer/): the countdown, the price tag that can be pulled, the conversations, the plan
   buttons and the form. The page reads fully without this, and picking a business works with reduced motion. */
(function () {
  'use strict';
  var form = document.querySelector('.of-form');
  var alertBox = document.querySelector('.of-alert[hidden], .of-alert');

  // Countdown: days, hours, minutes until the offer ends.
  var count = document.querySelector('.of-count');
  if (count && count.getAttribute('data-ends')) {
    var end = new Date(count.getAttribute('data-ends')).getTime();
    var tick = function () {
      var ms = end - Date.now();
      if (ms <= 0) { count.textContent = 'now ended'; return; }
      var d = Math.floor(ms / 86400000), h = Math.floor(ms % 86400000 / 3600000), m = Math.floor(ms % 3600000 / 60000);
      var say = function (n, w) { return n + ' ' + w + (n === 1 ? '' : 's'); };
      count.textContent = 'ends in ' + (d ? say(d, 'day') + ' and ' + say(h, 'hour') : say(h, 'hour') + ' and ' + say(m, 'minute'));
    };
    tick();
    setInterval(tick, 30000);
  }

  // Plan buttons choose the plan and take the visitor to the form.
  document.querySelectorAll('[data-plan]').forEach(function (a) {
    a.addEventListener('click', function () {
      if (form && form.elements.plan) { form.elements.plan.value = a.getAttribute('data-plan'); }
    });
  });

  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var motion = !!gsap && !B.reduce;
  var title = document.querySelector('.of-title');

  /* The price tag hangs from the headline's full stop. It arrives at the old price and one tug brings it down
     to the new one. After that anybody may pull: it gives a little, and goes back. */
  var tag = document.querySelector('.of-tag');
  var hero = document.querySelector('.of-hero');
  var tl = motion ? B.heroIn(title) : null;
  if (tl) tl.from('.of-when, .of-say > *', { y: 28, opacity: 0, duration: 1, stagger: 0.07 }, 0.3)
    .from('.of-card', { y: function () { return window.innerHeight; }, rotation: 3, duration: 1.3, ease: 'expo.out', clearProps: 'transform' }, 0.25);
  if (tag && title) {
    var at = { pull: 0, rot: 0 };
    var len = 0;
    var put = function () { tag.style.setProperty('--pull', at.pull.toFixed(1) + 'px'); tag.style.setProperty('--rot', at.rot.toFixed(2) + 'deg'); };
    // Measured from where things rest, not from where they are while the headline is still rising.
    var hang = function () {
      var stop = title.querySelector('.s-dot');
      var home = tag.parentNode.getBoundingClientRect();
      tag.style.transform = 'none';
      tag.style.marginLeft = tag.style.marginRight = '0';
      var w = tag.offsetWidth;
      var col = tag.getBoundingClientRect().left;
      var d = stop.getBoundingClientRect();
      var x = d.left + d.width / 2;
      var left = Math.min(Math.max(x - w / 2, col), home.right - w);
      tag.style.marginLeft = left - col + 'px';
      tag.style.setProperty('--hx', Math.min(Math.max(x - left, 30), w - 30) + 'px');
      len = tag.getBoundingClientRect().top + 24 - (d.top + d.height / 2);
      tag.style.setProperty('--len', len + 'px');
      tag.style.transform = '';
      hero.classList.add('is-hung');
    };
    var now = tag.querySelector('.of-price__n');
    var note = tag.querySelector('.of-tag__say');
    var was = +tag.getAttribute('data-from');
    var is = +tag.getAttribute('data-to');
    var show = function (v) { if (now) now.textContent = (Math.round(v / 1000) * 1000).toLocaleString('en-GB'); };
    if (!motion) hang();
    else {
      gsap.set(tag, { autoAlpha: 0 });
      if (now) { show(was); gsap.set(tag, { '--cut': 0 }); }
      var ready = (document.fonts && document.fonts.ready) || Promise.resolve();
      setTimeout(function () {
        ready.then(function () {
          hang();
          var o = { v: was || 0 };
          var t = gsap.timeline({ onComplete: idle });
          t.set(tag, { autoAlpha: 1 })
            .fromTo(at, { pull: -len * 0.8 }, { pull: 0, duration: 0.9, ease: 'back.out(1.7)', onUpdate: put }, 0)
            .fromTo(at, { rot: 13 }, { rot: 0, duration: 2.2, ease: 'elastic.out(1.1,.32)', onUpdate: put }, 0);
          if (!now) return;
          t.to(tag, { '--cut': 1, duration: 0.45, ease: 'power3.inOut' }, 0.95)
            .to(at, { pull: 42, duration: 0.7, ease: 'power2.inOut', onUpdate: put }, 1.15)
            .to(o, { v: is, duration: 0.95, ease: 'power3.inOut', onUpdate: function () { show(o.v); } }, 1.2)
            .to(at, { pull: 0, duration: 1.1, ease: 'elastic.out(1.1,.36)', onUpdate: put }, 1.95);
        });
      }, 1150);
      var swing = null;
      var idle = function () { if (!B.lite) swing = gsap.to(at, { rot: 1.8, duration: 2.6, ease: 'sine.inOut', repeat: -1, yoyo: true, onUpdate: put }); };
      if (now) {
        var line = note.textContent;
        var held = null;
        tag.addEventListener('pointerdown', function (e) {
          if (e.pointerType === 'mouse' && e.button) return;
          held = { x: e.clientX, y: e.clientY };
          if (swing) { swing.kill(); swing = null; }
          gsap.killTweensOf(at);
          show(is);
          tag.style.setProperty('--cut', 1);
          if (tag.setPointerCapture) try { tag.setPointerCapture(e.pointerId); } catch (err) {}
        });
        tag.addEventListener('pointermove', function (e) {
          if (!held) return;
          // The further it is pulled, the harder it gets.
          var far = Math.max(0, e.clientY - held.y);
          at.pull = 130 * (1 - Math.exp(-far / 150));
          at.rot = Math.max(-16, Math.min(16, -(e.clientX - held.x) / (len + 120) * 30));
          put();
          show(is - at.pull / 130 * 14000);
          if (at.pull > 40) note.textContent = 'Nice try. That is as low as it goes.';
        });
        var free = function () {
          if (!held) return;
          held = null;
          var o = { v: is - at.pull / 130 * 14000 };
          gsap.to(o, { v: is, duration: 0.35, onUpdate: function () { show(o.v); } });
          gsap.to(at, { pull: 0, rot: 0, duration: 1.5, ease: 'elastic.out(1.2,.3)', overwrite: true, onUpdate: put, onComplete: idle });
          setTimeout(function () { if (!held) note.textContent = line; }, 2600);
        };
        tag.addEventListener('pointerup', free);
        tag.addEventListener('pointercancel', free);
      }
    }
    var wide = window.innerWidth;
    window.addEventListener('resize', function () { if (window.innerWidth === wide) return; wide = window.innerWidth; hang(); });
  }

  /* Watch it answer: a picked business floods the wall, its conversation plays, and it goes into the form */
  var talk = document.querySelector('.of-talk');
  if (talk) {
    var talks = JSON.parse(talk.getAttribute('data-talks'));
    var chat = talk.querySelector('.of-chat');
    var picks = Array.prototype.slice.call(talk.querySelectorAll('.of-pick'));
    var flood = motion ? B.wall(talk, [talk.querySelector('.b-wrap')]) : function (f) { if (B.wear) B.wear([talk], f); };
    var play = null;
    var run = function () {
      if (!motion) return;
      if (play) play.kill();
      play = gsap.timeline();
      chat.querySelectorAll('.of-msg').forEach(function (m, i) {
        play.from(m, { y: 26, scale: 0.7, opacity: 0, duration: 0.55, ease: 'back.out(1.8)' }, i * 0.85 + 0.15);
      });
      play.from(chat.lastElementChild, { opacity: 0, duration: 0.5 }, '>');
    };
    // Room for the longest conversation, so the page below stays put when another one plays.
    var fill = function (t) {
      chat.querySelectorAll('.of-msg').forEach(function (m, i) { m.lastChild.textContent = t.says[i]; });
      chat.lastElementChild.textContent = t.foot;
    };
    var room = function () {
      chat.style.minHeight = '';
      var on = picks.findIndex(function (p) { return p.getAttribute('aria-pressed') === 'true'; });
      var h = talks.map(function (t) { fill(t); return chat.offsetHeight; });
      fill(talks[on]);
      chat.style.minHeight = Math.max.apply(null, h) + 'px';
    };
    talk.querySelector('.of-picks').hidden = false;
    B.near(talk, room);
    picks.forEach(function (p, i) {
      p.addEventListener('click', function () {
        if (p.getAttribute('aria-pressed') === 'true') { run(); return; }
        picks.forEach(function (q) { q.setAttribute('aria-pressed', String(q === p)); });
        if (play) play.progress(1).kill();
        fill(talks[i]);
        var r = p.getBoundingClientRect();
        flood({ name: talks[i].tone, deep: talks[i].tone === 'cobalt' }, r.left + r.width / 2, r.top + r.height / 2);
        run();
        // The pick is the answer to "What does your business do?", unless they have written their own.
        var box = form && form.elements.business;
        if (box && (!box.value || box.value === box.dataset.pick)) box.value = box.dataset.pick = talks[i].name;
      });
    });
    if (motion && ST) B.near(chat, function () { ST.create({ trigger: chat, start: 'top 76%', once: true, onEnter: run }); });
  }

  if (motion && ST) {
    B.part(title);
    document.querySelectorAll('.of-incl__list li').forEach(function (li) {
      B.near(li, function () {
        var t = gsap.timeline({ scrollTrigger: { trigger: li, start: 'top 90%', once: true } });
        t.from(li, { x: 60, opacity: 0, duration: 0.9, ease: 'expo.out' }).from(li.querySelector('.of-tick'), { scale: 0, rotation: -90, duration: 0.7, ease: 'back.out(2.6)' }, 0.15);
      });
    });
    var plans = document.querySelector('.of-plans__grid');
    if (plans) B.near(plans, function () { gsap.from(plans.children, { y: 180, rotation: function (i) { return (i - 1) * 4; }, opacity: 0, duration: 1.2, ease: 'expo.out', stagger: 0.09, scrollTrigger: { trigger: plans, start: 'top 88%', once: true } }); });
  }

  if (!form) { return; }
  if (form.elements.banks_t) { form.elements.banks_t.value = Math.floor(Date.now() / 1000); }
  var say = function (msg) {
    if (!alertBox) { return; }
    alertBox.textContent = msg;
    alertBox.hidden = false;
  };
  form.addEventListener('submit', function (e) {
    var bad = [];
    ['name', 'phone', 'email', 'business'].forEach(function (n) {
      var el = form.elements[n];
      var ok = el && el.value.trim() !== '' && (n !== 'email' || /\S+@\S+\.\S+/.test(el.value)) && (n !== 'phone' || el.value.replace(/\D/g, '').length >= 8);
      el.classList.toggle('is-bad', !ok);
      if (!ok) { bad.push(n); }
    });
    if (!form.elements.consent.checked) { bad.push('consent'); }
    if (bad.length) { e.preventDefault(); say('Please check the highlighted details.'); return; }
    if (!window.fetch || !window.FormData) { return; }
    e.preventDefault();
    var send = form.querySelector('.of-send');
    var label = send.textContent;
    send.disabled = true;
    send.textContent = 'Sending…';
    var headers = form.getAttribute('data-nonce') ? { 'X-WP-Nonce': form.getAttribute('data-nonce') } : {};
    fetch(form.getAttribute('data-rest'), { method: 'POST', body: new FormData(form), credentials: 'same-origin', headers: headers })
      .then(function (r) {
        if (r.status === 401 || r.status === 403 || r.status >= 500) { throw new Error('blocked'); }
        return r.json().then(function (d) { return { ok: r.ok, d: d }; });
      })
      .then(function (res) {
        if (res.ok) {
          var card = form.closest('.of-card');
          card.innerHTML = '<div class="of-done"><h2>Got it.</h2><p>We have emailed you a link. Click it to confirm that you are ready to start, and we will send your deposit details.</p></div>';
          return;
        }
        send.disabled = false;
        send.textContent = label;
        say(res.d.message || 'Something went wrong. Please try again.');
      })
      .catch(function () { form.submit(); });
  });
})();
