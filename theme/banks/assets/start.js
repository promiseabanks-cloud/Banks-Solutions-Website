/* Start a project: the brief runs one step at a time and sends without leaving the page. Every question
   floods the wall with a colour of its own, and the answers write themselves on a sheet beside it.
   Without this file every step shows at once and the form posts normally, so it all still works. */
(function () {
  var gsap = window.gsap;
  var B = window.Banks || {};
  var motion = gsap && !B.reduce;

  /* Entrance: the headline rises line by line, the answers drop into place one by one, what happens next follows */
  if (motion) {
    B.heroIn(document.querySelector('.st-title'))
      .from('.st-hero .p-lede', { y: 28, opacity: 0, duration: 1 }, 0.35)
      .from('.st-bar, [data-step="1"] .st-step__head, .st-nav', { y: 40, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, clearProps: 'transform,opacity' }, 0.3)
      .from('[data-step="1"] .st-tile', { y: 90, opacity: 0, rotation: function (i) { return i % 2 ? 4 : -4; }, duration: 0.9, ease: 'back.out(1.3)', stagger: 0.05, clearProps: 'transform,opacity' }, 0.45)
      .from('.st-next__item, .st-direct', { y: 44, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.1, clearProps: 'transform,opacity' }, 0.6);
  }

  var form = document.querySelector('.st-form');
  if (!form) return;
  // The business name typed in the homepage's opening comes along, and so does what they wrote in a closing call
  // and what they ticked on a solution page.
  try {
    var named = sessionStorage.getItem('banks-name');
    var slow = [sessionStorage.getItem('banks-problem'), sessionStorage.getItem('banks-ticks')].filter(Boolean).join('\n');
    if (named && !form.elements.business.value) form.elements.business.value = named;
    if (slow && !form.elements.problem.value) form.elements.problem.value = slow;
  } catch (err) {}
  var card = form.closest('.st-card');
  var wrap = form.querySelector('.st-steps');
  var steps = Array.prototype.slice.call(form.querySelectorAll('.st-step'));
  var nav = form.querySelector('.st-nav');
  var back = form.querySelector('.st-back');
  var go = form.querySelector('.st-go');
  var send = form.querySelector('.st-send');
  var bar = form.querySelector('.st-bar');
  var dot = form.querySelector('.st-bar i');
  var alert = form.querySelector('.st-alert');
  var cur = 0;
  var hero = form.closest('.st-hero');
  var inner = hero.querySelector('.st-inner');
  var WALLS = ['sky', 'lilac', 'coral', 'signal', 'cobalt', 'black'];
  var field = function (name) { return { name: name, deep: name === 'cobalt' || name === 'black' }; };
  var flood = motion ? B.wall(hero, [inner]) : function (f) { B.wear([hero], f); };
  var middle = function (el) { var r = el.getBoundingClientRect(); return [r.left + r.width / 2, r.top + r.height / 2]; };

  form.noValidate = true;
  form.elements.banks_t.value = Math.floor(Date.now() / 1000);
  card.classList.add('js-brief');
  nav.hidden = false;
  nav.parentNode.insertBefore(alert, nav); // a warning belongs next to the button that gave it

  var setBar = function (i, animate) {
    var p = (i + 1) / steps.length;
    var land = function () { var at = middle(dot); flood(field(WALLS[i]), at[0], at[1]); };
    if (!motion || !animate || B.lite) {
      bar.style.setProperty('--p', p);
      if (animate) land();
      return;
    }
    // The dot hops along to the next question, and where it lands the wall takes that question's colour.
    gsap.timeline()
      .to(bar, { '--p': p, duration: 0.42, ease: 'power1.inOut' }, 0)
      .to(dot, { y: -38, duration: 0.2, ease: 'power2.out' }, 0)
      .to(dot, { y: 0, duration: 0.22, ease: 'power2.in' }, 0.2)
      .add(land, 0.42)
      .to(dot, { scaleX: 1.35, scaleY: 0.65, duration: 0.07, transformOrigin: '50% 100%' }, 0.42)
      .to(dot, { scaleX: 1, scaleY: 1, duration: 0.35, ease: 'back.out(3)' });
  };
  var setNav = function () {
    back.disabled = cur === 0;
    go.hidden = cur === steps.length - 1;
  };
  steps[0].classList.add('is-on');
  setBar(0);
  setNav();

  /* One step out, the next one in; the card eases to the new height */
  var show = function (i) {
    if (i === cur || i < 0 || i >= steps.length) return;
    var from = steps[cur];
    var to = steps[i];
    var dir = i > cur ? 1 : -1;
    var h0 = wrap.offsetHeight;
    from.classList.remove('is-on');
    to.classList.add('is-on');
    cur = i;
    setNav();
    setBar(i, true);
    hideAlert();
    if (motion) {
      var h1 = wrap.offsetHeight;
      gsap.fromTo(wrap, { height: h0 }, { height: h1, duration: 0.6, ease: 'expo.out', clearProps: 'height' });
      gsap.fromTo(to.querySelectorAll('.st-step__head, .st-tile, .st-field, .st-check, .st-send'), { x: 46 * dir, opacity: 0 }, { x: 0, opacity: 1, duration: 0.7, ease: 'expo.out', stagger: 0.035, clearProps: 'transform,opacity' });
    }
    // On a phone the top of the card may be off screen; bring the new question into view.
    var top = card.getBoundingClientRect().top;
    if (top < 0 || top > window.innerHeight * 0.6) {
      var y = window.scrollY + top - 90;
      if (B.lenis) B.lenis.scrollTo(y, { duration: 0.8 });
      else window.scrollTo({ top: y, behavior: motion ? 'smooth' : 'auto' });
    }
    var first = to.querySelector('input:not([type="hidden"]), select, textarea');
    if (first && window.matchMedia('(hover: hover)').matches) first.focus({ preventScroll: true });
  };

  /* The sheet: it slides over the list of what happens next with the first answer, and every other answer
     (or what the visitor already wrote on another page) lands on a line of its own. */
  var sheet = hero.querySelector('.st-sheet');
  var next = hero.querySelector('.st-next');
  var words = function (name) { return form.elements[name].value.trim().replace(/\s+/g, ' '); };
  var picked = function (name) {
    return Array.prototype.map.call(form.querySelectorAll('[name="' + name + '"]:checked'), function (el) { return el.parentNode.querySelector('b').textContent; }).join(', ');
  };
  var write = function (typed) {
    var trade = form.elements.industry;
    var said = {
      needs: picked('needs[]'),
      business: [words('business'), trade.value && trade.options[trade.selectedIndex].text].filter(Boolean).join(', '),
      problem: words('problem').replace(/^(.{110}\S*)\s.*$/, '$1…'),
      budget: picked('budget'),
      timeline: picked('timeline'),
      name: [words('name'), words('email')].filter(Boolean).join(', ')
    };
    var any = false;
    Object.keys(said).forEach(function (k) {
      var line = sheet.querySelector('[data-line="' + k + '"] dd');
      any = any || !!said[k];
      if (line.textContent === said[k]) return;
      line.textContent = said[k];
      if (motion && typed !== true && said[k]) gsap.fromTo(line, { clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0 0% 0 0)', duration: 0.6, ease: 'power2.inOut', clearProps: 'clipPath' });
    });
    if (!any || !sheet.hidden) return;
    sheet.hidden = false;
    if (!motion) { next.style.visibility = 'hidden'; return; }
    gsap.to(next.children, { y: -36, autoAlpha: 0, duration: 0.4, ease: 'power2.in', stagger: 0.05, overwrite: true });
    gsap.fromTo(sheet, { y: window.innerHeight * 0.7, rotation: 9 }, { y: 0, rotation: -1.6, duration: 1, ease: 'expo.out', delay: 0.15 });
  };
  form.addEventListener('input', function (e) { if (/^(text|email|textarea)$/.test(e.target.type)) write(true); });
  form.addEventListener('change', write);
  setTimeout(write, motion ? 1700 : 0);

  var hideAlert = function () { alert.hidden = true; };
  var say = function (text) {
    alert.textContent = text;
    alert.hidden = false;
    if (motion) gsap.fromTo(alert, { y: -8, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5, ease: 'expo.out', clearProps: 'transform,opacity' });
  };

  /* A step is complete when every required answer in it is valid; groups need one choice */
  var MISSING = [
    'Pick at least one. “Not sure yet” is fine too.',
    'We need the name of the business and the field it’s in.',
    'A sentence or two about what’s not working is enough.',
    'Pick a range. “Not sure yet” is fine too.',
    'Pick when you’d like to start.',
    'We need your name, an email address we can reply to, and your yes to us using them.'
  ];
  var check = function (step) {
    var bad = [];
    var groups = {};
    step.querySelectorAll('input, select, textarea').forEach(function (el) {
      if (el.type === 'checkbox' && el.name === 'needs[]') { groups.needs = groups.needs || el.closest('.st-tiles'); return; }
      if (el.type === 'radio') { groups[el.name] = groups[el.name] || el.closest('.st-tiles'); return; }
      var holder = el.closest('.st-field, .st-check');
      if (holder) holder.classList.remove('is-wrong');
      if (!el.checkValidity()) bad.push(holder || el);
    });
    Object.keys(groups).forEach(function (name) {
      var g = groups[name];
      var picked = g.querySelector('input:checked');
      g.classList.toggle('is-wrong', !picked);
      if (!picked) bad.push(g);
    });
    bad.forEach(function (b) { b.classList.add('is-wrong'); });
    if (bad.length && motion) gsap.fromTo(step, { x: 0 }, { keyframes: { x: [-10, 9, -6, 4, 0] }, duration: 0.45, ease: 'none', clearProps: 'transform' });
    if (bad.length) {
      say(MISSING[steps.indexOf(step)]);
      var f = bad[0].querySelector ? bad[0].querySelector('input, select, textarea') : bad[0];
      if (f) f.focus({ preventScroll: true });
    }
    return !bad.length;
  };

  go.addEventListener('click', function () { if (check(steps[cur])) show(cur + 1); });
  back.addEventListener('click', function () { show(cur - 1); });

  // Clear a warning as soon as it is answered; a single-choice answer moves straight on.
  form.addEventListener('change', function (e) {
    var t = e.target;
    var holder = t.closest('.is-wrong');
    if (holder) { holder.classList.remove('is-wrong'); hideAlert(); }
    var tile = t.closest('.st-tile');
    if (tile && t.checked && motion) {
      gsap.fromTo(tile.querySelector('span'), { scale: 0.94 }, { scale: 1, duration: 0.5, ease: 'back.out(3)', clearProps: 'transform' });
      gsap.fromTo(tile.querySelectorAll('svg'), { rotation: -24, scale: 0.6 }, { rotation: 0, scale: 1, duration: 0.8, ease: 'elastic.out(1.1, 0.4)', clearProps: 'transform' });
    }
    if (t.type === 'radio') setTimeout(function () { if (steps[cur].contains(t)) show(cur + 1); }, 380);
  });
  form.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'checkbox' && cur < steps.length - 1) {
      e.preventDefault();
      go.click();
    }
  });

  /* The thank-you panel, built the same way the page draws it after a plain post */
  var done = function (ref) {
    var box = document.createElement('div');
    box.className = 'st-done';
    box.setAttribute('role', 'status');
    box.innerHTML = '<span class="st-done__tick" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7"/></svg></span>' +
      '<h2 class="st-done__title">Brief received.</h2><p>Your reference is <strong class="st-done__ref"></strong>. We have emailed you a copy.</p>' +
      '<p>Within two working days we’ll reply with what we’d build, how long it takes and what it costs.</p>';
    box.querySelector('.st-done__ref').textContent = ref;
    var h0 = card.offsetHeight;
    var from = middle(send);
    form.replaceWith(box);
    hero.classList.add('is-sent');
    flood(field('signal'), from[0], from[1]);
    if (!motion) return;
    // The sheet folds itself into a dart and is off.
    if (!sheet.hidden && sheet.offsetWidth) {
      var w = sheet.offsetWidth;
      var h = sheet.offsetHeight;
      var fold = function (pts) { return 'polygon(' + pts.map(function (p) { return Math.round(p[0]) + 'px ' + Math.round(p[1]) + 'px'; }).join(',') + ')'; };
      gsap.timeline()
        .to(sheet.children, { opacity: 0, duration: 0.25 }, 0)
        .fromTo(sheet, { clipPath: fold([[0, 0], [w - 36, 0], [w, 36], [w, h], [0, h]]) }, { clipPath: fold([[0, h * 0.5], [w * 0.5, h * 0.25], [w, 0], [w * 0.56, h], [w * 0.42, h * 0.62]]), duration: 0.7, ease: 'power3.inOut' }, 0.1)
        .to(sheet, { scale: 0.5, rotation: -8, duration: 0.7, ease: 'power2.inOut' }, 0.25)
        .to(sheet, { x: -40, y: 30, duration: 0.35, ease: 'power2.out' }, 0.8)
        .to(sheet, { x: window.innerWidth * 1.1, y: -window.innerHeight, duration: 1, ease: 'power2.in' }, 1.15)
        .add(function () { sheet.hidden = true; gsap.to(next.children, { y: 0, autoAlpha: 1, duration: 0.8, ease: 'expo.out', stagger: 0.08 }); });
    }
    var h1 = card.offsetHeight;
    var path = box.querySelector('path');
    var len = path.getTotalLength ? path.getTotalLength() : 0;
    gsap.timeline()
      .fromTo(card, { height: h0 }, { height: h1, duration: 0.8, ease: 'expo.out', clearProps: 'height' })
      .fromTo(box.querySelector('.st-done__tick'), { scale: 0.13, y: -260 }, { scale: 1, y: 0, duration: 0.9, ease: 'bounce.out', clearProps: 'transform' }, 0)
      .fromTo(path, { strokeDasharray: len, strokeDashoffset: len }, { strokeDashoffset: 0, duration: 0.6, ease: 'power2.out' }, 0.75)
      .fromTo(box.querySelectorAll('h2, p, .b-btn'), { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 0.9, ease: 'expo.out', stagger: 0.08, clearProps: 'transform,opacity' }, 0.3);
  };

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!check(steps[cur])) return;
    if (!window.fetch || !window.FormData) { form.submit(); return; }
    send.disabled = true;
    var label = send.textContent;
    send.textContent = 'Sending…';
    // Signed-in visitors (staging, editors) send the REST nonce so WordPress knows who they are.
    var headers = form.getAttribute('data-nonce') ? { 'X-WP-Nonce': form.getAttribute('data-nonce') } : {};
    fetch(form.getAttribute('data-rest'), { method: 'POST', body: new FormData(form), credentials: 'same-origin', headers: headers })
      .then(function (r) {
        // Anything but an answer about the brief itself: post the ordinary way instead.
        if (r.status === 401 || r.status === 403 || r.status >= 500) throw new Error('blocked');
        return r.json().then(function (d) { return { ok: r.ok, d: d }; });
      })
      .then(function (res) {
        if (res.ok && res.d.ref) { done(res.d.ref); return; }
        send.disabled = false;
        send.textContent = label;
        // Send the visitor back to the first step with a missing answer.
        var fields = res.d.fields || [];
        var at = steps.findIndex(function (s) {
          return fields.some(function (f) { return s.querySelector('[name="' + (f === 'needs' ? 'needs[]' : f) + '"]'); });
        });
        if (at > -1 && at !== cur) show(at);
        if (at > -1) check(steps[at]);
        say(res.d.message || 'Something went wrong. Please try again.');
      })
      .catch(function () {
        // If the quick route fails, post the ordinary way; the page comes back with the result.
        form.submit();
      });
  });
})();
