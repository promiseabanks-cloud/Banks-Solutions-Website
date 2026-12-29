/* Managed websites: the week that builds a site, one chosen plan shared by the whole page, and the
   booking form. Without this file the page reads in full and the form posts as it is. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var motion = gsap && !B.reduce;
  var root = document.querySelector('.mw');
  if (!root) return;
  var $ = function (s, el) { return (el || root).querySelector(s); };
  var $$ = function (s, el) { return Array.prototype.slice.call((el || root).querySelectorAll(s)); };

  var middle = function (el) { var r = el.getBoundingClientRect(); return [r.left + r.width / 2, r.top + r.height / 2]; };
  var field = function (name) { return { name: name, deep: name === 'cobalt' }; };

  /* 1. The week: five buttons, each showing the site as it stands that day, on a wall of that day's colour */
  var vis = $('.mw-vis');
  var week = $('.mw-week');
  var days = $$('.mw-day');
  var dot = $('.mw-week__dot');
  var line = $('.mw-week__say');
  var says = JSON.parse(line.getAttribute('data-say'));
  var at = 4;
  var touched = false;
  var WALLS = ['silver', 'coral', 'lilac', 'sky', 'signal'];
  var hero = $('.mw-hero');
  var flood = motion ? B.wall(hero, [hero.querySelector('.b-wrap')]) : function (f) { B.wear([hero], f); };
  var setDay = function (i, still) {
    days.forEach(function (d, n) {
      d.classList.toggle('is-on', n <= i);
      d.firstElementChild.setAttribute('aria-pressed', String(n === i));
    });
    vis.setAttribute('data-day', i + 1);
    line.textContent = says[i];
    if (motion && !still && i !== at) {
      gsap.to(week, { '--at': i, duration: 0.5, ease: 'power1.inOut' });
      // Where the dot lands, the wall takes the colour of the day.
      gsap.timeline().to(dot, { y: '-2.2em', duration: 0.24, ease: 'power2.out' }).to(dot, { y: 0, duration: 0.26, ease: 'power2.in' })
        .add(function () { var m = middle(dot); if (i === at) flood(field(WALLS[i]), m[0], m[1]); })
        .to(dot, { scaleX: 1.35, scaleY: 0.65, duration: 0.07, transformOrigin: '50% 100%' }).to(dot, { scaleX: 1, scaleY: 1, duration: 0.3, ease: 'back.out(3)' });
    } else {
      week.style.setProperty('--at', i);
      if (!still && i !== at) flood(field(WALLS[i]));
    }
    at = i;
  };
  days.forEach(function (d, i) {
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'mw-day__in';
    b.innerHTML = d.firstElementChild.innerHTML;
    d.replaceChild(b, d.firstElementChild);
    b.addEventListener('click', function () { touched = true; setDay(i); });
  });
  setDay(4, true);

  /* The visitor's own name and colour on the example: their address, their sign, their front page */
  var tryBox = $('.mw-try');
  var site = $('.mw-site');
  var mine = {};
  $$('[data-mine]', site).forEach(function (el) { mine[el.getAttribute('data-mine')] = { el: el, was: el.textContent }; });
  var put = function (words) {
    Object.keys(mine).forEach(function (k) { mine[k].el.textContent = words && words[k] !== undefined ? words[k] : mine[k].was; });
  };
  var nameIt = function (text) {
    var name = text.trim();
    var slug = name.toLowerCase().normalize('NFD').replace(/[^a-z0-9]/g, '').slice(0, 22);
    site.classList.toggle('is-mine', !!name);
    $('.mw-try__note').hidden = !name;
    mine.who.el.style.setProperty('--len', name.length || 16);
    if (name) {
      put({ url: (slug || 'yourbusiness') + '.com.ng', name: name, hi: 'Welcome to', who: name, line: 'What you do, in one clear line.', act: 'Get in touch', ask: 'Get in touch', sign: name, c1: 'Services', c2: 'Prices', c3: 'Find us' });
      mine.sign.el.style.fontSize = Math.min(34, 400 / name.length) + 'px';
    } else put();
    var org = form && form.querySelector('[autocomplete="organization"]');
    if (org && !typedName) org.value = name;
    try { sessionStorage.setItem('banks-name', name); } catch (err) {}
  };
  var typedName = false;
  tryBox.hidden = false;
  $('input', tryBox).addEventListener('input', function (e) {
    touched = true;
    if (at !== 4) setDay(4);
    nameIt(e.target.value);
  });
  $$('[data-paint]', tryBox).forEach(function (b) {
    b.addEventListener('click', function () {
      var c = b.getAttribute('data-paint');
      touched = true;
      if (at !== 4) setDay(4);
      site.style.setProperty('--mine', 'var(--b-' + c + ')');
      site.style.setProperty('--on', 'var(--b-' + (c === 'cobalt' || c === 'pine' ? 'white' : 'ink') + ')');
      $$('[data-paint]', tryBox).forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      if (motion) gsap.fromTo($('.mw-site__pic', site), { scale: 0.96 }, { scale: 1, duration: 0.6, ease: 'back.out(2.6)', clearProps: 'transform' });
    });
  });

  /* 2. One plan, chosen anywhere, shown everywhere: buttons, dates, totals, terms and the form */
  var plans = JSON.parse(root.getAttribute('data-mw'));
  var form = $('.mw-form');
  var bookIt = $('.mw-book');
  var tint = motion ? B.wall(bookIt, [$('.mw-book__grid')]) : function (f) { B.wear([bookIt], f); };
  var chosen = '';
  var setPlan = function (key, quiet) {
    var p = plans[key];
    if (!p) return;
    if (chosen && chosen !== key) {
      // The wall behind the form takes the plan's colour, from the answer that was tapped.
      var r = bookIt.getBoundingClientRect();
      var opt = $('input[name="plan"][value="' + key + '"]', bookIt);
      if (opt && r.top < window.innerHeight && r.bottom > 0) { var m = middle(opt.parentNode); tint(field(p.wall), m[0], m[1]); }
      else B.wear([bookIt], field(p.wall));
    }
    chosen = key;
    $$('[data-mw-price]').forEach(function (el) { el.textContent = p.price; });
    $$('[data-mw-six]').forEach(function (el) { el.textContent = p.six; });
    $$('[data-mw-name]').forEach(function (el) { el.textContent = p.name; });
    $$('[data-mw-days]').forEach(function (el) { el.textContent = p.days; });
    $$('[data-mw-month]').forEach(function (el) { el.textContent = p.dates.months[el.getAttribute('data-mw-month')]; });
    $$('[data-choose-quiet]').forEach(function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-choose-quiet') === key)); });
    $$('[data-terms]').forEach(function (t) { t.hidden = t.getAttribute('data-terms') !== key; });
    var radio = form && form.querySelector('input[name="plan"][value="' + key + '"]');
    if (radio) radio.checked = true;
    if (motion && !quiet) gsap.fromTo($$('.mw-rail [data-mw-price], .mw-rail [data-mw-month], [data-mw-six]'), { y: 8, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5, ease: 'expo.out', stagger: 0.02, clearProps: 'transform,opacity' });
  };
  $('.mw-switch').hidden = false;
  $$('[data-choose-quiet]').forEach(function (b) { b.addEventListener('click', function () { setPlan(b.getAttribute('data-choose-quiet')); }); });
  $$('[data-choose]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (e.metaKey || e.ctrlKey || e.shiftKey) return;
      e.preventDefault();
      setPlan(a.getAttribute('data-choose'), true);
      history.replaceState(null, '', a.href);
      if (B.scrollTo) B.scrollTo($('#book'));
      else $('#book').scrollIntoView();
      var first = form && form.querySelector('[autocomplete="organization"]');
      if (first && window.matchMedia('(hover: hover)').matches) setTimeout(function () { first.focus({ preventScroll: true }); }, motion ? 1500 : 0);
    });
  });
  if (form) {
    form.addEventListener('change', function (e) { if (e.target.name === 'plan') setPlan(e.target.value); });
    var on = form.querySelector('input[name="plan"]:checked');
    if (on) setPlan(on.value, true);
  }

  /* How many pages: the plan that fits steps forward, and the rest of the page follows it */
  var count = $('.mw-count');
  var say = $('.mw-count__say');
  var grid = $('.mw-plans__grid');
  var NUM = ['', 'One page', 'Two pages', 'Three pages', 'Four pages', 'Five pages'];
  count.hidden = false;
  $$('button', count).forEach(function (b, i, all) {
    b.addEventListener('click', function () {
      var n = i + 1;
      var fit = Object.keys(plans).filter(function (k) { return n <= 5 && plans[k].pages >= n; })[0];
      all.forEach(function (x, k) { x.classList.toggle('is-on', k < n); x.setAttribute('aria-pressed', String(x === b)); });
      grid.classList.add('is-counted');
      $$('.mw-plan', grid).forEach(function (c) { c.classList.toggle('is-fit', c.getAttribute('data-plan-card') === fit); });
      $('[data-bigger]').classList.toggle('is-on', !fit);
      say.textContent = fit ? NUM[n] + ': the ' + plans[fit].short + ' plan, ' + plans[fit].price + ' a month.' : 'More than five is a project of its own. Send a short brief below and we’ll price it.';
      if (fit) setPlan(fit, true);
      if (motion) gsap.fromTo(all.slice(0, n), { y: 0 }, { keyframes: { y: [0, -14, 0] }, duration: 0.45, ease: 'power2.out', stagger: 0.04, clearProps: 'transform' });
    });
  });

  if (form) {
    var org = form.querySelector('[autocomplete="organization"]');
    org.addEventListener('input', function () { typedName = true; });
  }
  // A name typed on another page is on the example already.
  try {
    var known = sessionStorage.getItem('banks-name');
    if (known) { $('input', tryBox).value = known; nameIt(known); }
  } catch (err) {}

  if (form) book();

  /* 3. The form: four small questions in place of one big box, answered back into it on sending */
  function book() {
    var box = $('[data-brief]', form);
    var area = $('textarea', box);
    var tpl = $('[data-brief-parts]', form);
    var alert = $('.mw-alert', form);
    var send = $('.mw-send', form);
    var rest = form.getAttribute('data-rest');
    var label = send.innerHTML;
    var parts = [];
    var old = area.value.trim();
    var read = function (name) {
      var m = old.split('\n').filter(function (l) { return l.indexOf(name + ': ') === 0; })[0];
      return m ? m.slice(name.length + 2) : '';
    };
    form.noValidate = true;
    if (form.elements.banks_t) form.elements.banks_t.value = Math.floor(Date.now() / 1000);
    // A brief that did not come from the small questions stays in the big box, as it was written.
    if (!old || old.indexOf('What we do: ') === 0) {
      box.parentNode.insertBefore(tpl.content.cloneNode(true), box);
      parts = $$('[data-part]', form);
      parts.forEach(function (p) { p.value = read(p.getAttribute('data-part')); });
      area.required = false;
      box.hidden = true;
      box.style.display = 'none';
    }
    var fill = function () {
      if (!parts.length) return;
      area.value = parts.filter(function (p) { return p.value.trim(); }).map(function (p) { return p.getAttribute('data-part') + ': ' + p.value.trim().replace(/\s*\n\s*/g, ' '); }).join('\n');
    };
    var say = function (text) {
      alert.textContent = text;
      alert.hidden = !text;
    };
    var clear = function (h) {
      h.classList.remove('is-wrong');
      var n = h.querySelector('small');
      if (n) n.remove();
      var el = h.querySelector('input, textarea');
      el.removeAttribute('aria-invalid');
    };
    var check = function () {
      var first = null;
      $$('.mw-field, .mw-check', form).forEach(function (h) {
        var el = h.querySelector('input, textarea');
        clear(h);
        var ok = el.checkValidity() && !(el.required && el.type !== 'checkbox' && !el.value.trim()) && !(el.minLength > 0 && el.value.trim() && el.value.trim().length < el.minLength);
        if (ok) return;
        h.classList.add('is-wrong');
        el.setAttribute('aria-invalid', 'true');
        if (el.type !== 'checkbox') {
          var n = document.createElement('small');
          n.textContent = !el.value.trim() ? 'Please fill this in.' : el.type === 'email' ? 'That email address doesn’t look right.' : 'A few more words, please.';
          h.appendChild(n);
        }
        first = first || el;
      });
      if (first) first.focus();
      return !first;
    };
    form.addEventListener('input', function (e) {
      var h = e.target.closest('.is-wrong');
      if (h) clear(h);
    });
    var free = function () { send.disabled = false; send.innerHTML = label; };
    window.addEventListener('pageshow', function (e) { if (e.persisted) free(); });
    var done = function (ref) {
      var d = document.createElement('div');
      d.className = 'mw-done';
      d.setAttribute('role', 'status');
      d.innerHTML = '<h3>Request received.</h3><p>Your reference is <strong></strong>, and we’ve emailed you a copy. Within two working days we’ll reply with your agreement and how to pay the first month.</p>';
      d.querySelector('strong').textContent = ref;
      form.replaceWith(d);
      if (motion) gsap.from(d.children, { y: 30, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.1 });
      if (B.scrollTo) B.scrollTo($('#book'));
      if (ST) ST.refresh();
    };
    form.addEventListener('submit', function (e) {
      say('');
      if (!check()) { e.preventDefault(); return; }
      fill();
      label = send.innerHTML;
      if (!rest || !window.fetch) {
        // On to Paystack: the button waits, so a second tap cannot start a second order.
        setTimeout(function () { send.disabled = true; send.textContent = 'Taking you to Paystack…'; }, 0);
        return;
      }
      e.preventDefault();
      send.disabled = true;
      send.textContent = 'Sending…';
      var nonce = form.getAttribute('data-nonce');
      fetch(rest, { method: 'POST', body: new FormData(form), credentials: 'same-origin', headers: nonce ? { 'X-WP-Nonce': nonce } : {} })
        .then(function (r) {
          if (r.status === 401 || r.status === 403 || r.status >= 500) throw new Error('blocked');
          return r.json().then(function (d) { return { ok: r.ok, d: d }; });
        })
        .then(function (r) {
          if (r.ok && r.d.ref) { done(r.d.ref); return; }
          free();
          say(r.d.message || 'Something went wrong. Please try again.');
        })
        .catch(function () { form.submit(); });
    });
  }

  if (!motion) return;

  /* 4. Opening: the headline rises, the site slides up empty, and the week plays through once */
  setDay(0, true);
  B.heroIn($('.mw-hero__title'))
    .from('.mw-hero .p-crumbs, .mw-hero .p-lede, .mw-hero .p-actions > *, .mw-try', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.3)
    .from('.mw-site', { yPercent: 40, rotation: 4, opacity: 0, duration: 1.25, ease: 'expo.out', transformOrigin: '0% 100%', clearProps: 'transform,opacity' }, 0.3)
    .from('.mw-week', { y: 40, opacity: 0, duration: 1, ease: 'expo.out', clearProps: 'transform,opacity' }, 0.6);
  var play = function (i) {
    if (touched) return;
    setDay(i);
    if (i < 4) gsap.delayedCall(i === 3 ? 2.6 : 1.7, play, [i + 1]);
  };
  gsap.delayedCall(2.4, play, [1]);

  if (!ST) return;
  var once = function (el, start) { return { trigger: el, start: start || 'top 80%', once: true }; };

  /* 5. Plans: five pages come out from behind one */
  $$('.mw-plan').forEach(function (card, i) {
    B.near(card, function () {
      var pages = $$('.mw-page', card);
      gsap.from(card, { y: 90, duration: 1.1, ease: 'expo.out', delay: i * 0.08, clearProps: 'transform', scrollTrigger: once(card, 'top 90%') });
      if (pages.length > 1 && !B.lite) gsap.from(pages, { x: function (n, p) { return pages[0].offsetLeft - p.offsetLeft; }, duration: 1.3, ease: 'expo.inOut', stagger: 0.04, clearProps: 'transform', scrollTrigger: once($('.mw-pages', card), 'top 78%') });
    });
  });
  B.near($('.mw-both__list'), function (l) { gsap.from(l.children, { y: 40, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.07, scrollTrigger: once(l, 'top 88%') }); });

  /* 6. Payments: the months fill in from left to right */
  B.near($('.mw-rail'), function (rail) {
    var row = window.innerWidth >= 1100;
    var blocks = $$('.mw-pay__block', rail);
    gsap.from(blocks, { clipPath: row ? 'inset(100% 0% 0% 0% round 18px)' : 'inset(0% 100% 0% 0% round 14px)', duration: 0.9, ease: 'expo.inOut', stagger: 0.09, clearProps: 'clipPath', scrollTrigger: once(rail, 'top 78%') });
  });

  /* 7. In the plan, and outside it */
  B.near($('.mw-edits__grid'), function (g) {
    gsap.from(g.children, { y: 80, duration: 1.1, ease: 'expo.out', stagger: 0.1, clearProps: 'transform', scrollTrigger: once(g, 'top 88%') });
    gsap.from(g.querySelectorAll('li'), { x: 24, opacity: 0, duration: 0.8, ease: 'expo.out', stagger: 0.05, scrollTrigger: once(g, 'top 70%') });
  });
})();
