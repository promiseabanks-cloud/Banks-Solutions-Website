/* Year-end offer (/offer/): the countdown, plan buttons and the form. The page reads fully without this. */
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
      if (ms <= 0) { count.textContent = 'This offer has ended'; return; }
      var d = Math.floor(ms / 86400000), h = Math.floor(ms % 86400000 / 3600000), m = Math.floor(ms % 3600000 / 60000);
      count.textContent = 'Ends in ' + d + ' days ' + h + ' hours ' + m + ' minutes';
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

  /* Motion: the old price is struck out and the new one counts down to its place, the example
     chat plays message by message, and the ticks drop in one after another. */
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  if (gsap && !B.reduce) {
    var title = document.querySelector('.of-title');
    var tl = B.heroIn(title);
    tl.from('.of-when, .of-hero .p-lede, .of-price, .of-count, .of-slots', { y: 28, opacity: 0, duration: 1, stagger: 0.07 }, 0.3)
      .from('.of-card', { y: function () { return window.innerHeight; }, rotation: 3, duration: 1.3, ease: 'expo.out', clearProps: 'transform' }, 0.25);
    var now = document.querySelector('[data-from]');
    if (now) {
      var to = parseInt(now.textContent.replace(/\D/g, ''), 10);
      var o = { v: parseInt(now.getAttribute('data-from'), 10) };
      now.textContent = o.v.toLocaleString('en-GB');
      gsap.set('.of-price__was', { '--cut': 0 });
      tl.to('.of-price__was', { '--cut': 1, duration: 0.6, ease: 'power3.inOut' }, 1.2)
        .to(o, { v: to, duration: 1.3, ease: 'expo.inOut', onUpdate: function () { now.textContent = (Math.round(o.v / 1000) * 1000).toLocaleString('en-GB'); } }, 1.3);
    }
    var msgs = gsap.utils.toArray('.of-chat > *');
    if (msgs.length) tl.from(msgs, { y: 24, scale: 0.8, opacity: 0, transformOrigin: function (i) { return i % 2 ? '100% 100%' : '0% 100%'; }, duration: 0.55, ease: 'back.out(1.7)', stagger: 0.75 }, 1.6);
    if (ST) {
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
