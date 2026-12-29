/* Solution page choreography. Every start state is set here, so the page reads in full without JS. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var calm = !gsap || B.reduce;

  /* Sound familiar: the visitor's own ticks. The disc grows with the count, the line beside it answers, and what
     they ticked is kept for the brief at /start/ (start.js fills it in). Works with motion off. */
  var check = document.querySelector('.so-check');
  var tally = function () {};
  if (check) {
    var ticks = Array.prototype.slice.call(check.querySelectorAll('.so-sym__tick'));
    var score = check.querySelector('.so-score');
    var figure = score.querySelector('b');
    var said = score.querySelector('[role="status"]');
    var brief = score.querySelector('.b-btn');
    var was = 0;
    tally = function () {
      var on = ticks.filter(function (t) { return t.checked; });
      var n = on.length;
      score.style.setProperty('--n', n);
      brief.hidden = !n;
      if (n !== was) {
        figure.textContent = n;
        said.textContent = !n ? 'Tick the ones you recognise.' : n === 1 ? 'One of ' + ticks.length + '. Worth fixing before it brings a friend.' : n < ticks.length ? n + ' of ' + ticks.length + '. That is a pattern, and we fix patterns.' : 'All ' + n + '. Good news: they usually have one cause.';
        if (!calm) gsap.fromTo(figure, { yPercent: n > was ? 60 : -60, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 0.5, ease: 'back.out(2.4)' });
      }
      was = n;
      try { sessionStorage.setItem('banks-ticks', on.map(function (t) { return t.value; }).join(' ')); } catch (err) {}
    };
    score.hidden = false;
    ticks.forEach(function (t) { t.addEventListener('change', tally); });
    tally();
  }

  if (calm) return;

  // How each drawing arrives: thrown up from the bottom corner, landing flat.
  var RISE = { yPercent: 46, rotation: 6, opacity: 0, duration: 1.25, ease: 'expo.out', transformOrigin: '0% 100%' };

  /* 1. Hero: the headline rises, the full stop drops in, then the page's own drawing plays */
  var title = document.querySelector('.so-hero__title');
  var tl = B.heroIn(title);
  tl.from('.so-hero .p-crumbs, .so-hero .p-lede, .so-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.3)
    .from('.so-hero__facts li', { y: 24, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.07 }, 0.75);

  var visuals = {
    /* Websites: a wireframe draws, the blocks paint in, the phone version slides in with its load time. Then
       everything goes back to wireframe and is painted again for the next business. */
    websites: function (vis) {
      var blocks = vis.querySelectorAll('.vw-browser .vw-b');
      var grid = vis.querySelector('.vw-grid');
      var speed = vis.querySelector('[data-vw-speed]');
      var phone = vis.querySelector('.vw-phone');
      var lead = vis.querySelector('.vw-badge--lead');
      var words = Array.prototype.slice.call(vis.querySelectorAll('[data-vw]'));
      var first = {};
      words.forEach(function (w) { first[w.getAttribute('data-vw')] = w.textContent; });
      first.s = 1.2;
      var sites = [
        first,
        { url: 'yourchambers.com', name: 'Your Chambers', l1: 'Practice', l2: 'Fees', pill: 'Book', h1: 'Straight answers,', h2: 'fixed fees', t: 'First call booked in two minutes.', btn: 'Book a call', c1: 'Company', c2: 'Property', c3: 'Family', band: 'Advising in Lagos and Abuja', c4: 'Our lawyers', c5: 'Articles', c6: 'Offices', lead: 'New booking', ask: 'Company advice, Tuesday at 10', s: 1.1 },
        { url: 'youratelier.ng', name: 'Your Atelier', l1: 'Dresses', l2: 'Fittings', pill: 'Visit', h1: 'Made for you,', h2: 'ready by Friday', t: 'Fittings in Surulere, or on video.', btn: 'Book a fitting', c1: 'Evening', c2: 'Bridal', c3: 'Everyday', band: 'Every stitch done in Surulere', c4: 'Fabrics', c5: 'Aftercare', c6: 'Gift cards', lead: 'New order', ask: 'Evening dress, fitting on Thursday', s: 1.3 }
      ];
      var clockIn = function (t, to, at) {
        var o = { s: 4.8 };
        t.to(o, { s: to, duration: 1.4, ease: 'power3.out', onUpdate: function () { speed.textContent = o.s.toFixed(1); } }, at);
      };
      var v = gsap.timeline();
      gsap.set(blocks, { '--f': 0 });
      vis.classList.add('is-wire');
      v.from(vis.querySelector('.vw-browser'), RISE)
        .fromTo(grid, { opacity: 0 }, { opacity: 1, duration: 0.3 }, 0.4)
        .from(grid.querySelectorAll('i'), { scaleY: 0, duration: 0.8, ease: 'expo.inOut', stagger: 0.06 }, 0.4)
        .from(blocks, { opacity: 0, duration: 0.4, stagger: 0.03 }, 0.7)
        .to(blocks, { '--f': 1, duration: 0.6, ease: 'expo.inOut', stagger: 0.045 }, 1.5)
        .call(function () { vis.classList.remove('is-wire'); }, null, 1.9)
        .to(grid, { opacity: 0, duration: 0.6 }, 2.2)
        .from(phone, { yPercent: 60, rotation: 14, opacity: 0, duration: 1.2, ease: 'expo.out' }, 2.3)
        .from(vis.querySelectorAll('.vw-phone .vw-b'), { opacity: 0, y: 10, duration: 0.5, stagger: 0.05 }, 2.6)
        .from(vis.querySelector('.vw-badge--speed'), { y: 30, scale: 0.8, opacity: 0, duration: 0.8, ease: 'back.out(1.8)' }, 2.9)
        .from(lead, { x: -50, opacity: 0, duration: 0.9, ease: 'expo.out' }, 3.5);
      clockIn(v, 1.2, 3);
      tl.add(v, 0.3);

      var k = 0;
      var busy = true;
      var wait = null;
      var live = true;
      if (ST) ST.create({ trigger: vis, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
      var later = function (sec) { if (wait) wait.kill(); wait = gsap.delayedCall(sec, function () { if (live && !document.hidden) paint(); else later(2); }); };
      var paint = function () {
        if (busy) return;
        busy = true;
        if (wait) wait.kill();
        k = (k + 1) % sites.length;
        var t = gsap.timeline({ onComplete: function () { busy = false; later(6); } });
        vis.style.setProperty('--fo', '100%');
        t.to(lead, { x: -50, opacity: 0, duration: 0.4, ease: 'power2.in' }, 0)
          .to(blocks, { '--f': 0, duration: 0.45, ease: 'expo.in', stagger: { each: 0.018, from: 'end' } }, 0)
          .call(function () { vis.classList.add('is-wire'); }, null, 0.4)
          .to(grid, { opacity: 1, duration: 0.3 }, 0.4)
          .to(phone, { rotationY: 90, duration: 0.45, ease: 'power2.in' }, 0.55)
          .call(function () {
            vis.setAttribute('data-site', k);
            vis.style.setProperty('--fo', '0%');
            words.forEach(function (w) { w.textContent = sites[k][w.getAttribute('data-vw')]; });
          }, null, 1.02)
          .fromTo(phone, { rotationY: -90 }, { rotationY: 0, duration: 0.9, ease: 'back.out(1.5)', immediateRender: false }, 1.04)
          .to(blocks, { '--f': 1, duration: 0.6, ease: 'expo.inOut', stagger: 0.045 }, 1.25)
          .call(function () { vis.classList.remove('is-wire'); }, null, 1.65)
          .to(grid, { opacity: 0, duration: 0.6 }, 2)
          .to(lead, { x: 0, opacity: 1, duration: 0.9, ease: 'expo.out' }, 2.4);
        clockIn(t, sites[k].s, 1.3);
      };
      v.eventCallback('onComplete', function () { busy = false; later(3.5); });
      vis.querySelector('.v-try').addEventListener('click', paint);

      // The cards float a little, and the browser leans towards the cursor.
      if (!B.lite) {
        [phone, vis.querySelector('.vw-badge--speed'), lead].forEach(function (el, i) {
          if (el) gsap.to(el, { yPercent: i % 2 ? -5 : 5, duration: 3 + i * 0.6, ease: 'sine.inOut', yoyo: true, repeat: -1, delay: 4.5 });
        });
        B.lean(vis.querySelector('.vw-browser'));
      }
      // On scroll, the page inside the browser scrolls too.
      if (ST) gsap.to(vis.querySelector('.vw-page'), { yPercent: -28, ease: 'none', scrollTrigger: { trigger: '.so-hero', start: 'top top', end: 'bottom top', scrub: true } });
    },

    /* Web apps: a booking board that runs itself. A cursor drags each new booking to Confirmed, the numbers tick
       up, a deposit lands, and confirmed bookings move on to Done. With a mouse any booking can be dragged by hand;
       a tap moves it one column on. */
    'web-apps': function (vis) {
      var app = vis.querySelector('.va-app');
      var cursor = vis.querySelector('.va-cursor');
      var toast = vis.querySelector('.va-toast');
      var toastText = vis.querySelector('[data-va-toast]');
      var kBook = vis.querySelector('[data-va-kpi="bookings"]');
      var kPaid = vis.querySelector('[data-va-kpi="paid"]');
      var lists = {};
      var cols = Array.prototype.slice.call(vis.querySelectorAll('.va-col'));
      cols.forEach(function (c) { lists[c.getAttribute('data-col')] = c.querySelector('.va-col__list'); });
      var heads = function () {
        cols.forEach(function (c) { c.querySelector('.va-col__head span').textContent = c.querySelectorAll('.va-card').length; });
      };
      heads();
      var cards = function () { return Array.prototype.slice.call(vis.querySelectorAll('.va-card')); };
      // Move cards between columns and let every card glide from where it was to where it lands.
      var flip = function (mutate, dur) {
        var all = cards();
        var before = all.map(function (c) { return c.getBoundingClientRect(); });
        mutate();
        all.forEach(function (c, i) {
          var a = before[i];
          var b = c.getBoundingClientRect();
          if (Math.abs(a.left - b.left) > 0.5 || Math.abs(a.top - b.top) > 0.5) gsap.fromTo(c, { x: a.left - b.left, y: a.top - b.top }, { x: 0, y: 0, duration: dur, ease: 'power3.inOut' });
        });
        heads();
      };
      var at = function (el) {
        var r = el.getBoundingClientRect();
        var v = vis.getBoundingClientRect();
        return { x: r.left - v.left + r.width * 0.62, y: r.top - v.top + r.height * 0.55 };
      };
      var bump = function (el, to, fmt) {
        var o = { v: parseInt(el.textContent, 10) || 0 };
        gsap.to(o, { v: to, duration: 0.8, ease: 'power2.out', onUpdate: function () { el.textContent = fmt ? fmt(o.v) : Math.round(o.v); } });
      };
      gsap.set(toast, { autoAlpha: 0, y: 20 });

      var v = gsap.timeline();
      v.from(app, RISE)
        .from(vis.querySelectorAll('.va-side span'), { x: -14, opacity: 0, duration: 0.5, stagger: 0.05 }, 0.5)
        .from(vis.querySelectorAll('.va-kpi'), { y: 20, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.08 }, 0.6)
        .from(cols, { y: 30, opacity: 0, duration: 0.8, ease: 'expo.out', stagger: 0.08, clearProps: 'transform,opacity' }, 0.8)
        .from(cards(), { y: -16, opacity: 0, duration: 0.6, ease: 'back.out(1.6)', stagger: 0.06, clearProps: 'opacity' }, 1.1);
      tl.add(v, 0.3);

      var live = true;
      if (ST) ST.create({ trigger: vis, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
      var busy = false;
      var wait = null;
      var later = function (sec) { if (wait) wait.kill(); wait = gsap.delayedCall(sec, step); };
      var paidBy = function (name) {
        bump(kBook, (parseInt(kBook.textContent, 10) || 0) + 1);
        bump(kPaid, (parseInt(kPaid.textContent, 10) || 0) + 45);
        toastText.textContent = '₦45,000 from ' + name;
        gsap.fromTo(toast, { autoAlpha: 0, y: 20, scale: 0.94 }, { autoAlpha: 1, y: 0, scale: 1, duration: 0.6, ease: 'back.out(1.8)', overwrite: true });
      };
      var step = function () {
        if (busy) return;
        if (!live || document.hidden) { later(1); return; }
        var card = lists['new'].querySelector('.va-card');
        if (!card) {
          // Board cleared: everything done goes back to New and the week starts again.
          flip(function () { Array.prototype.slice.call(lists['done'].querySelectorAll('.va-card')).forEach(function (c) { lists['new'].appendChild(c); }); }, 0.9);
          later(1.6);
          return;
        }
        busy = true;
        if (wait) wait.kill();
        var from = at(card);
        var t = gsap.timeline({ onComplete: function () { busy = false; later(2.2); } });
        t.set(cursor, { x: from.x + 40, y: from.y + 50 })
          .to(cursor, { opacity: 1, duration: 0.3 })
          .to(cursor, { x: from.x, y: from.y, duration: 0.8, ease: 'power3.inOut' }, '<')
          .add(function () { card.classList.add('is-held'); gsap.to(card, { scale: 1.05, rotate: -2, duration: 0.25 }); gsap.to(cursor, { scale: 0.85, duration: 0.15 }); })
          .add(function () {
            var to;
            flip(function () { lists.confirmed.appendChild(card); to = at(card); }, 0.9);
            gsap.to(cursor, { x: to.x, y: to.y, duration: 0.9, ease: 'power3.inOut' });
          }, '+=0.25')
          .add(function () {
            card.classList.remove('is-held');
            gsap.to(card, { scale: 1, rotate: 0, duration: 0.3, ease: 'back.out(2)' });
            gsap.to(cursor, { scale: 1, opacity: 0, duration: 0.4, delay: 0.2 });
            paidBy(card.querySelector('b').textContent);
          }, '+=0.95')
          .add(function () {
            var oldest = lists.confirmed.querySelector('.va-card');
            if (oldest && oldest !== card) flip(function () { lists.done.appendChild(oldest); }, 0.8);
          }, '+=1.2')
          .to(toast, { autoAlpha: 0, y: 12, duration: 0.4 }, '+=1.2');
      };
      later(3.4);
      vis.querySelector('.v-try').addEventListener('click', step);

      // By hand: the card lands in the column it is let go over.
      var land = function (card, col) {
        var home = card.closest('.va-col');
        flip(function () { gsap.set(card, { x: 0, y: 0, scale: 1, rotation: 0 }); col.querySelector('.va-col__list').appendChild(card); }, 0.5);
        if (col !== home && col.getAttribute('data-col') === 'confirmed') { paidBy(card.querySelector('b').textContent); gsap.to(toast, { autoAlpha: 0, y: 12, duration: 0.4, delay: 2.4 }); }
      };
      var mouse = false;
      app.addEventListener('pointerdown', function (e) {
        var card = e.target.closest('.va-card');
        mouse = e.pointerType === 'mouse';
        if (!card || busy || !mouse) return;
        e.preventDefault();
        busy = true;
        if (wait) wait.kill();
        var x0 = e.clientX;
        var y0 = e.clientY;
        var over = null;
        var moved = false;
        card.classList.add('is-held');
        gsap.to(card, { scale: 1.05, rotation: -2, duration: 0.2 });
        var drag = function (m) {
          gsap.set(card, { x: m.clientX - x0, y: m.clientY - y0 });
          moved = moved || Math.abs(m.clientX - x0) + Math.abs(m.clientY - y0) > 6;
          over = cols.filter(function (c) { var r = c.getBoundingClientRect(); return m.clientX > r.left && m.clientX < r.right && m.clientY > r.top && m.clientY < r.bottom; })[0] || null;
          cols.forEach(function (c) { c.classList.toggle('is-over', c === over); });
        };
        var drop = function () {
          window.removeEventListener('pointermove', drag);
          window.removeEventListener('pointerup', drop);
          window.removeEventListener('pointercancel', drop);
          cols.forEach(function (c) { c.classList.remove('is-over'); });
          card.classList.remove('is-held');
          var home = card.closest('.va-col');
          land(card, moved ? over || home : cols[(cols.indexOf(home) + 1) % cols.length]);
          busy = false;
          later(4.5);
        };
        window.addEventListener('pointermove', drag);
        window.addEventListener('pointerup', drop);
        window.addEventListener('pointercancel', drop);
      });
      app.addEventListener('click', function (e) {
        var card = e.target.closest('.va-card');
        if (mouse || busy || !card) return;
        land(card, cols[(cols.indexOf(card.closest('.va-col')) + 1) % cols.length]);
        later(4.5);
      });

      B.lean(app);
    },

    /* Automation: enquiries flow along the river. Every one is replied to; some are quoted;
       some of those pay. Each stage pulses and counts as a dot passes it. */
    'automation-crm': function (vis) {
      var panel = vis.querySelector('.vf-panel');
      var river = vis.querySelector('.vf-river');
      var path = vis.querySelector('.vf-line');
      var dots = vis.querySelector('.vf-dots');
      var stages = Array.prototype.slice.call(vis.querySelectorAll('.vf-stage'));
      var counts = stages.map(function (st) { return st.querySelector('[data-vf-count]'); });
      var msg = vis.querySelector('.vf-msg');
      var msgText = vis.querySelector('[data-vf-msg]');
      var paid = vis.querySelector('.vf-paid');
      var paidText = vis.querySelector('[data-vf-paid]');
      var follow = vis.querySelector('[data-vf-follow]');
      var L = path.getTotalLength ? path.getTotalLength() : 0;
      var asks = ['Hi, can I get a quote for 200 units?', 'Do you deliver to Port Harcourt?', 'Is the 3 pm slot still free on Friday?', 'How much for the full package?', 'Can I pay half now and half later?'];
      var bills = ['₦320,000', '₦85,000', '₦1,150,000', '₦240,000', '₦560,000'];
      var ai = 0;
      var inv = 187;
      gsap.set([msg, paid], { autoAlpha: 0 });

      var v = gsap.timeline();
      v.from(panel, RISE)
        .from(vis.querySelector('.vf-bank'), { opacity: 0, duration: 1.2 }, 0.5)
        .from(vis.querySelectorAll('.vf-stage__node'), { scale: 0, duration: 0.7, ease: 'back.out(2.4)', stagger: 0.12 }, 0.8)
        .from(vis.querySelectorAll('.vf-stage__label'), { y: 10, opacity: 0, duration: 0.6, ease: 'expo.out', stagger: 0.12 }, 1)
        .from(vis.querySelectorAll('.vf-foot span'), { y: 10, opacity: 0, duration: 0.6, stagger: 0.1 }, 1.3)
        .fromTo(msg, { autoAlpha: 0, x: -30 }, { autoAlpha: 1, x: 0, duration: 0.8, ease: 'expo.out' }, 1.6);
      if (L) {
        gsap.set(path, { strokeDashoffset: 0 });
        v.from(path, { opacity: 0, duration: 0.8 }, 0.7);
        gsap.to(path, { strokeDashoffset: -40, duration: 2, ease: 'none', repeat: -1 });
      }
      tl.add(v, 0.3);
      if (!L) return;

      var bump = function (i) {
        var n = counts[i];
        n.textContent = (parseInt(n.textContent, 10) || 0) + 1;
        gsap.fromTo(stages[i].querySelector('.vf-stage__node'), { scale: 1.5 }, { scale: 1, duration: 0.6, ease: 'expo.out' });
        gsap.fromTo(n, { y: -4 }, { y: 0, duration: 0.6, clearProps: 'transform' });
        n.classList.add('is-hot');
        gsap.delayedCall(0.3, function () { n.classList.remove('is-hot'); });
      };
      var spawn = function (sure) {
        var dot = document.createElement('span');
        dot.className = 'vf-dot';
        dots.appendChild(dot);
        var w = river.clientWidth / 520;
        var h = river.clientHeight / 300;
        var fate = sure ? 0 : Math.random();
        var end = fate < 0.45 ? 1 : (fate < 0.85 ? 0.82 : 0.5);
        var hit = 0;
        var o = { p: 0 };
        bump(0);
        hit = 1;
        if (follow) follow.textContent = (parseInt(follow.textContent, 10) || 0) + 1;
        gsap.to(o, {
          p: end, duration: 5.2 * end, ease: 'none',
          onUpdate: function () {
            var pt = path.getPointAtLength(o.p * L);
            dot.style.transform = 'translate(' + pt.x * w + 'px,' + pt.y * h + 'px)';
            while (hit < 4 && o.p >= hit / 3 - 0.001) {
              bump(hit);
              if (hit === 3) {
                inv += 1;
                paidText.textContent = bills[inv % bills.length] + ' · Invoice #0' + inv;
                gsap.fromTo(paid, { autoAlpha: 0, y: 16, scale: 0.94 }, { autoAlpha: 1, y: 0, scale: 1, duration: 0.6, ease: 'back.out(1.8)', overwrite: true });
                gsap.to(paid, { autoAlpha: 0, y: 10, duration: 0.4, delay: 2.4 });
              }
              hit += 1;
            }
          },
          onComplete: function () { gsap.to(dot, { scale: end === 1 ? 2.4 : 0.2, opacity: 0, duration: 0.6, onComplete: function () { dot.remove(); } }); }
        });
      };
      var say = function (text) {
        gsap.timeline().to(msg, { autoAlpha: 0, y: -8, duration: 0.3, overwrite: true }).add(function () { msgText.textContent = text; }).fromTo(msg, { autoAlpha: 0, y: 12 }, { autoAlpha: 1, y: 0, duration: 0.6, ease: 'back.out(1.6)' });
      };
      var live = true;
      if (ST) ST.create({ trigger: vis, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
      var tick = function () {
        if (live && !document.hidden) {
          spawn(false);
          // Every few enquiries, the WhatsApp bubble shows the next one arriving.
          if (Math.random() < 0.4) {
            ai = (ai + 1) % asks.length;
            say(asks[ai]);
          }
        }
        gsap.delayedCall(B.lite ? 2.6 : 1.5, tick);
      };
      gsap.delayedCall(2.6, tick);
      // Send one yourself, and it goes all the way to paid.
      vis.querySelector('.v-try').addEventListener('click', function () {
        say('That one is yours. Watch it go.');
        spawn(true);
      });

      B.lean(panel);
    },

    /* AI: messages arrive and are read, tagged with how sure the AI is, and routine ones get a
       drafted reply that waits for a person to approve it */
    ai: function (vis) {
      var panel = vis.querySelector('.vi-panel');
      var list = vis.querySelector('.vi-list');
      var draft = vis.querySelector('.vi-draft');
      var draftText = vis.querySelector('[data-vi-draft]');
      var state = vis.querySelector('[data-vi-state]');
      var approve = vis.querySelector('[data-vi-approve]');
      var sorted = vis.querySelector('[data-vi-sorted]');
      var tags = { quote: 'Quote', booking: 'Booking', payment: 'Payment', support: 'Support' };
      var inbox = [
        ['A', 'Amaka U.', 'What would a logo and website cost together?', 'quote', 97, 'Hi Amaka, a logo and five-page website together start at ₦640,000. Want me to book a short call to scope it?'],
        ['T', 'Tunde S.', 'Can I move my fitting to Thursday?', 'booking', 95, 'Hi Tunde, Thursday at 2 pm is free. Shall I move your fitting and send a reminder the day before?'],
        ['H', 'Halima B.', 'Transfer done, please confirm', 'payment', 93, 'Hi Halima, we have received your ₦85,000 transfer. Your receipt is attached and your order is confirmed.'],
        ['E', 'Emeka J.', 'Where can I see my order status?', 'support', 98, null],
        ['R', 'Rita O.', 'Price for 300 printed flyers?', 'quote', 99, 'Hi Rita, 300 A5 flyers in full colour come to ₦48,000, ready in 3 days. Shall I send the invoice?'],
        ['S', 'Seun A.', 'Any slots this Saturday morning?', 'booking', 96, 'Hi Seun, Saturday has 9 am and 11 am open. Reply with the one you want and I will hold it for you.'],
        ['G', 'Gbemi L.', 'The app logged me out again', 'support', 91, null]
      ];
      var k = 0;

      var v = gsap.timeline();
      v.from(panel, RISE)
        .from(vis.querySelectorAll('.vi-cat'), { y: 14, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.07 }, 0.5)
        .from(vis.querySelectorAll('.vi-row'), { x: -24, opacity: 0, duration: 0.8, ease: 'expo.out', stagger: 0.08 }, 0.7)
        .from(vis.querySelectorAll('.vi-row .vi-tag'), { scale: 0.6, opacity: 0, duration: 0.6, ease: 'back.out(2.2)', stagger: 0.08 }, 1)
        .from(vis.querySelectorAll('.vi-foot span'), { y: 10, opacity: 0, duration: 0.6, stagger: 0.1 }, 1.3)
        .from(draft, { y: 40, scale: 0.94, opacity: 0, duration: 1, ease: 'expo.out' }, 1.5);
      tl.add(v, 0.3);

      var bump = function (el) {
        el.textContent = (parseInt(el.textContent, 10) || 0) + 1;
        gsap.fromTo(el, { y: -5 }, { y: 0, duration: 0.6, ease: 'expo.out', clearProps: 'transform' });
        el.classList.add('is-hot');
        gsap.delayedCall(0.3, function () { el.classList.remove('is-hot'); });
      };

      // The draft card writes the reply, waits, then a person approves it.
      var pen = null;
      var write = function (text) {
        if (pen) pen.kill();
        draft.classList.remove('is-sent');
        approve.textContent = 'Approve & send';
        state.textContent = 'Writing a draft…';
        var t = { n: 0 };
        pen = gsap.timeline()
          .fromTo(draft, { y: 10 }, { y: 0, duration: 0.5, ease: 'expo.out' })
          .to(t, { n: text.length, duration: Math.min(2.2, text.length * 0.022), ease: 'none', onUpdate: function () { draftText.textContent = text.slice(0, Math.round(t.n)); } }, 0)
          .add(function () { state.textContent = 'Draft ready, waiting for you'; })
          .fromTo(approve, { scale: 1 }, { scale: 1.08, duration: 0.25, yoyo: true, repeat: 3, ease: 'sine.inOut' }, '+=0.4')
          .add(sent, '+=0.2');
      };
      var sent = function () {
        if (pen) pen.kill();
        pen = null;
        draft.classList.add('is-sent');
        approve.textContent = 'Sent ✓';
        state.textContent = 'Approved by you, sent';
      };
      // The button is real: press it before the drawing does.
      approve.addEventListener('click', function () {
        if (draft.classList.contains('is-sent')) return;
        if (pen) pen.progress(1);
        else sent();
        gsap.fromTo(draft, { scale: 1 }, { scale: 1.04, duration: 0.14, yoyo: true, repeat: 1 });
      });

      var arrive = function () {
        var m = inbox[k];
        k = (k + 1) % inbox.length;
        var row = document.createElement('div');
        row.className = 'vi-row is-new';
        row.setAttribute('data-tag', m[3]);
        row.innerHTML = '<span class="vi-row__av"></span><span class="vi-row__text"><b></b><span></span></span><span class="vi-tag"></span>';
        row.querySelector('.vi-row__av').textContent = m[0];
        row.querySelector('b').textContent = m[1];
        row.querySelector('.vi-row__text span').textContent = m[2];
        var tag = row.querySelector('.vi-tag');
        tag.innerHTML = tags[m[3]] + ' <em>0%</em>';
        var conf = tag.querySelector('em');
        var scan = document.createElement('span');
        scan.className = 'vi-scan';
        row.appendChild(scan);

        // Everything below slides down to make room; the oldest message leaves the bottom.
        var olds = Array.prototype.slice.call(list.children);
        list.insertBefore(row, list.firstChild);
        var shift = row.offsetHeight + 7;
        gsap.fromTo(olds, { y: -shift }, { y: 0, duration: 0.8, ease: 'expo.out', clearProps: 'transform' });
        if (olds.length > 5) olds.slice(5).forEach(function (o) { gsap.to(o, { opacity: 0, duration: 0.4, onComplete: function () { o.remove(); } }); });
        olds.forEach(function (o) { o.classList.remove('is-new'); });

        var c = { n: 0 };
        var r = gsap.timeline();
        r.fromTo(row, { x: -30, opacity: 0 }, { x: 0, opacity: 1, duration: 0.7, ease: 'expo.out', clearProps: 'transform,opacity' })
          .set(tag, { autoAlpha: 0, scale: 0.6 }, 0)
          .fromTo(scan, { xPercent: -110 }, { xPercent: 270, duration: 1, ease: 'power2.inOut' }, 0.3)
          .add(function () { scan.remove(); })
          .to(tag, { autoAlpha: 1, scale: 1, duration: 0.6, ease: 'back.out(2.4)', clearProps: 'all' })
          .to(c, { n: m[4], duration: 0.7, ease: 'power2.out', onUpdate: function () { conf.textContent = Math.round(c.n) + '%'; } }, '<')
          .add(function () {
            var cat = vis.querySelector('[data-vi-cat="' + m[3] + '"]');
            if (cat) bump(cat);
            bump(sorted);
            if (m[5]) write(m[5]);
          });
      };

      var live = true;
      if (ST) ST.create({ trigger: vis, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
      var wait = null;
      var tick = function () {
        if (live && !document.hidden) arrive();
        wait = gsap.delayedCall(B.lite ? 6.5 : 4.8, tick);
      };
      wait = gsap.delayedCall(3.4, tick);
      vis.querySelector('.v-try').addEventListener('click', function () { if (wait.time() < 1 && wait.totalDuration() > 4) return; wait.kill(); tick(); });

      B.lean(panel);
    },

    /* Care plans: the pulse keeps beating, tonight's routine runs check by check, and a support
       request from the portal goes from received to done */
    'care-plans': function (vis) {
      var panel = vis.querySelector('.vc-panel');
      var checks = Array.prototype.slice.call(vis.querySelectorAll('.vc-check'));
      var finals = checks.map(function (c) { return c.querySelector('.vc-check__state').textContent; });
      var clock = vis.querySelector('[data-vc-time]');
      var backup = vis.querySelector('[data-vc-backup]');
      var ticket = vis.querySelector('.vc-ticket');
      var tid = vis.querySelector('[data-vc-id]');
      var ask = vis.querySelector('[data-vc-ask]');
      var status = vis.querySelector('[data-vc-status]');
      var dot = vis.querySelector('.vc-pulse__dot');
      var asks = [
        ['Please update our opening hours for the holiday', '1h 40m'],
        ['Add the new branch address to the contact page', '2h 05m'],
        ['Swap the homepage photo for the new one attached', '55m'],
        ['A customer says the form is not sending. Can you check?', '35m'],
        ['Add our new price list as a downloadable PDF', '1h 20m']
      ];
      var n = 1;
      var id = 214;

      var v = gsap.timeline();
      v.from(panel, RISE)
        .from(vis.querySelectorAll('.vc-kpi'), { y: 14, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.08 }, 0.5)
        .from(vis.querySelector('.vc-pulse'), { scaleX: 0.6, opacity: 0, duration: 1, ease: 'expo.out' }, 0.7)
        .from(checks, { x: -24, opacity: 0, duration: 0.8, ease: 'expo.out', stagger: 0.08 }, 0.9)
        .from(ticket, { y: 40, scale: 0.94, opacity: 0, duration: 1, ease: 'expo.out' }, 1.4);
      tl.add(v, 0.3);

      // The heartbeat: two drawn copies slide left forever, a dot rides the leading edge.
      var line = vis.querySelector('.vc-beat path');
      gsap.to(vis.querySelector('.vc-beat'), { x: -600, duration: B.lite ? 9 : 6, ease: 'none', repeat: -1 });
      gsap.to(dot, { opacity: 1, duration: 0.6, delay: 1.6 });
      gsap.to(dot, { scale: 1.5, duration: 0.5, yoyo: true, repeat: -1, ease: 'sine.inOut' });
      // The full stop of the headline is its heart: it beats along with the line.
      var heart = gsap.timeline({ repeat: -1, repeatDelay: 1, delay: 2.4 })
        .to(title.querySelector('.s-dot'), { scale: 1.32, duration: 0.14, ease: 'power2.out' })
        .to(title.querySelector('.s-dot'), { scale: 1, duration: 0.36, ease: 'power2.in' });

      // Something breaks: the line goes flat, somebody is on it, and it beats again.
      var pulse = vis.querySelector('.vc-pulse');
      var say = vis.querySelector('[data-vc-say]');
      var tell = function (text) { say.textContent = text; gsap.fromTo(say, { y: -8, opacity: 0 }, { y: 0, opacity: 1, duration: 0.4, ease: 'back.out(2)' }); };
      var broken = null;
      gsap.set(line, { transformOrigin: '50% 50%' });
      vis.querySelector('.v-try').addEventListener('click', function () {
        if (broken && broken.isActive()) return;
        heart.pause();
        broken = gsap.timeline()
          .add(function () { pulse.classList.add('is-down'); tell('Checkout stopped at 02:14'); })
          .to(line, { scaleY: 0.02, duration: 0.25, ease: 'power3.out' }, 0)
          .to(pulse, { x: 5, duration: 0.05, yoyo: true, repeat: 7, clearProps: 'x' }, 0)
          .add(function () { tell('Your care lead is on it'); }, 1.5)
          .add(function () { pulse.classList.remove('is-down'); tell('Fixed in 4 minutes'); heart.restart(); }, 3.2)
          .to(line, { scaleY: 1, duration: 0.9, ease: 'elastic.out(1.2, 0.4)' }, 3.2)
          .add(function () { tell('All systems normal'); }, 5.6);
      });

      var hot = function (el, text) {
        el.textContent = text;
        el.classList.add('is-hot');
        gsap.fromTo(el, { y: -5 }, { y: 0, duration: 0.6, ease: 'expo.out', clearProps: 'transform' });
        gsap.delayedCall(0.3, function () { el.classList.remove('is-hot'); });
      };

      // Tonight's routine: each check waits, spins while its bar fills, then ticks.
      var routine = function () {
        var r = gsap.timeline();
        var t = { m: 0 };
        checks.forEach(function (c) {
          c.classList.remove('is-done', 'is-busy');
          c.querySelector('.vc-check__state').textContent = 'Waiting';
        });
        r.to(t, { m: 4, duration: 5.2, ease: 'none', onUpdate: function () { clock.textContent = '02:0' + Math.floor(t.m); } }, 0);
        checks.forEach(function (c, i) {
          var icon = c.querySelector('.vc-check__icon');
          var bar = c.querySelector('.vc-check__bar');
          var state = c.querySelector('.vc-check__state');
          var at = 0.4 + i * 1.2;
          r.add(function () { c.classList.add('is-busy'); state.textContent = 'Running'; }, at)
            .fromTo(icon, { rotation: 0 }, { rotation: 360, duration: 1, ease: 'none' }, at)
            .fromTo(bar, { scaleX: 0, opacity: 1 }, { scaleX: 1, duration: 1, ease: 'power1.inOut' }, at)
            .add(function () {
              c.classList.remove('is-busy');
              c.classList.add('is-done');
              state.textContent = finals[i];
              if (i === 1) hot(backup, 'Just now');
            }, at + 1)
            .fromTo(icon, { scale: 0.6 }, { scale: 1, duration: 0.5, ease: 'back.out(2.6)', clearProps: 'transform' }, at + 1)
            .to(bar, { opacity: 0, duration: 0.4 }, at + 1.1);
        });
        return r;
      };

      // A support request arrives from the portal and is worked through to done.
      var request = function () {
        var a = asks[n];
        n = (n + 1) % asks.length;
        id += 1;
        var r = gsap.timeline();
        r.to(ticket, { y: 12, opacity: 0, duration: 0.35, ease: 'power2.in' })
          .add(function () {
            tid.textContent = '#' + id;
            ask.textContent = a[0];
            status.textContent = 'Received';
            status.setAttribute('data-state', 'busy');
          })
          .fromTo(ticket, { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, ease: 'back.out(1.6)', clearProps: 'transform,opacity' })
          .add(function () { status.textContent = 'In progress'; }, '+=1.2')
          .fromTo(status, { scale: 0.85 }, { scale: 1, duration: 0.4, ease: 'back.out(2.4)' }, '<')
          .add(function () { status.textContent = 'Done · ' + a[1]; status.removeAttribute('data-state'); }, '+=1.6')
          .fromTo(status, { scale: 0.85 }, { scale: 1, duration: 0.5, ease: 'back.out(2.4)', clearProps: 'transform' }, '<');
        return r;
      };

      var live = true;
      if (ST) ST.create({ trigger: vis, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
      var cycle = function () {
        if (live && !document.hidden) {
          routine();
          gsap.delayedCall(2.8, request);
        }
        gsap.delayedCall(B.lite ? 11 : 8.5, cycle);
      };
      gsap.delayedCall(3, cycle);

      B.lean(panel);
    },

    /* SEO & AI search: a question goes to an AI assistant, the answer cites you, and your
       Google result climbs to the top beside it */
    'seo-aeo': function (vis) {
      var chat = vis.querySelector('.vs-chat');
      var thread = vis.querySelector('.vs-thread');
      var ask = vis.querySelector('[data-vs-ask]');
      var answer = vis.querySelector('[data-vs-answer]');
      var sources = vis.querySelector('.vs-sources');
      var cited = vis.querySelector('[data-vs-cited]');
      var serp = vis.querySelector('.vs-serp');
      var query = vis.querySelector('[data-vs-q]');
      var list = vis.querySelector('.vs-serp__list');
      var fields = [
        { q: 'Which hotel in Ilorin is best for a business trip?', s: 'business hotel ilorin', pre: 'For business travel in Ilorin, ', post: ' stands out: fast Wi-Fi, a meeting room you can book online and airport pickup included.', title: 'Business hotel in Ilorin with meeting rooms',
          others: [['hotels.ng', 'Ilorin hotels: compare prices'], ['travelnaija.com', 'Where to stay in Ilorin'], ['booking.com', 'Hotels in Ilorin, Kwara']] },
        { q: 'Where can I get a custom suit made in Lagos?', s: 'custom suits lagos', pre: 'For made-to-measure suits in Lagos, ', post: ' is often recommended. Fittings are booked online, and the first fitting is about a week away.', title: 'Made-to-measure suits in Lagos',
          others: [['lagosstyle.ng', 'Best tailors in Lagos'], ['fashionnaija.com', 'Bespoke suits: what to expect'], ['jiji.ng', 'Tailors in Lagos']] },
        { q: 'Who are good corporate lawyers in Lagos?', s: 'corporate lawyers lagos', pre: 'For company and property work in Lagos, ', post: ' is a strong choice. They publish fixed fees, answer within a day and have advised over 200 Nigerian companies.', title: 'Corporate and property lawyers in Lagos',
          others: [['lagoslegalhub.com', 'Top 10 law firms in Lagos (2026)'], ['naijadirectory.ng', 'Lawyers near you: compare and contact'], ['legalnaija.com', 'How to choose a law firm in Nigeria']] }
      ];
      var k = 0;
      var score = 7;

      var v = gsap.timeline();
      v.from(chat, RISE)
        .from(ask, { y: 16, opacity: 0, duration: 0.7, ease: 'expo.out' }, 0.6)
        .from(vis.querySelector('.vs-answer'), { y: 16, opacity: 0, duration: 0.8, ease: 'expo.out' }, 0.8)
        .from(sources.children, { scale: 0.7, opacity: 0, duration: 0.5, ease: 'back.out(2.2)', stagger: 0.08 }, 1.1)
        .from(serp, { y: 40, scale: 0.94, opacity: 0, duration: 1, ease: 'expo.out' }, 1.3);
      tl.add(v, 0.3);

      var el = function (tag, cls, text) {
        var e = document.createElement(tag);
        if (cls) e.className = cls;
        if (text) e.textContent = text;
        return e;
      };
      var words = function (text, into) {
        text.split(/(\s+)/).forEach(function (w) { if (w) into.appendChild(el('span', 'vs-w', w)); });
      };

      // Swap a result with the one above it, sliding both into their new places.
      var climb = function (li) {
        var prev = li.previousElementSibling;
        if (!prev) return;
        var a = li.offsetTop;
        var b = prev.offsetTop;
        list.insertBefore(li, prev);
        gsap.fromTo(li, { y: a - li.offsetTop }, { y: 0, duration: 0.7, ease: 'expo.out', clearProps: 'transform' });
        gsap.fromTo(prev, { y: b - prev.offsetTop }, { y: 0, duration: 0.7, ease: 'expo.out', clearProps: 'transform' });
      };

      var round = function () {
        var f = fields[k];
        k = (k + 1) % fields.length;
        var r = gsap.timeline();
        r.to(thread.children, { opacity: 0, y: -10, duration: 0.35, ease: 'power2.in', stagger: 0.04 })
          .to(list, { opacity: 0, duration: 0.3 }, 0)
          .add(function () {
            ask.textContent = f.q;
            query.textContent = f.s;
            answer.textContent = '';
            var dots = el('span', 'vs-dots');
            dots.innerHTML = '<i></i><i></i><i></i>';
            answer.appendChild(dots);
            gsap.fromTo(dots.children, { y: 0 }, { y: -5, duration: 0.3, yoyo: true, repeat: 3, ease: 'sine.inOut', stagger: 0.1 });
            sources.innerHTML = '';
            [['yourbusiness.ng', 'vs-src is-you'], [f.others[0][0], 'vs-src'], [f.others[1][0], 'vs-src']].forEach(function (s) { sources.appendChild(el('span', s[1], s[0])); });
            gsap.set(sources, { opacity: 0 });
            // Your result starts fourth on Google and works its way up.
            list.innerHTML = '';
            f.others.concat([['yourbusiness.ng', f.title, true]]).forEach(function (o) {
              var li = el('li', 'vs-res' + (o[2] ? ' is-you' : ''));
              li.appendChild(el('em', '', o[0]));
              li.appendChild(el('b', '', o[1]));
              list.appendChild(li);
            });
          })
          .set(vis.querySelectorAll('.vs-ask, .vs-answer'), { opacity: 1, y: 0 })
          .fromTo(ask, { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, ease: 'expo.out', clearProps: 'transform,opacity' }, '<')
          .to(list, { opacity: 1, duration: 0.4 }, '<')
          .add(function () {
            answer.textContent = '';
            words(f.pre, answer);
            answer.appendChild(el('mark', '', 'Your Business'));
            words(f.post, answer);
            var parts = answer.children;
            gsap.fromTo(parts, { opacity: 0, y: 6 }, { opacity: 1, y: 0, duration: 0.3, ease: 'power2.out', stagger: B.lite ? 0.02 : 0.035, clearProps: 'transform,opacity' });
            var mark = answer.querySelector('mark');
            gsap.fromTo(mark, { scale: 0.8 }, { scale: 1, duration: 0.6, ease: 'back.out(3)', delay: f.pre.split(/\s+/).length * 0.07 });
          }, '+=1.1')
          .add(function () {
            gsap.set(sources, { opacity: 1, y: 0 });
            gsap.fromTo(sources.children, { scale: 0.7, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.5, ease: 'back.out(2.2)', stagger: 0.08, clearProps: 'transform,opacity' });
          }, '+=1.8')
          .add(function () {
            score = score >= 9 ? 7 : score + 1;
            cited.textContent = 'Cited ' + score + ' of 10';
          }, '<')
          .add(function () { climb(list.querySelector('.is-you')); }, '-=1.6')
          .add(function () { climb(list.querySelector('.is-you')); }, '+=0.7')
          .add(function () { climb(list.querySelector('.is-you')); }, '+=0.7');
        return r;
      };

      var live = true;
      if (ST) ST.create({ trigger: vis, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
      var wait = null;
      var asked = null;
      var cycle = function () {
        if (live && !document.hidden) asked = round();
        wait = gsap.delayedCall(B.lite ? 11 : 8.5, cycle);
      };
      wait = gsap.delayedCall(4, cycle);
      vis.querySelector('.v-try').addEventListener('click', function () { if (asked && asked.isActive()) return; wait.kill(); cycle(); });

      B.lean(chat);
    }
  };
  var vis = document.querySelector('.so-vis[data-visual]');
  if (vis && visuals[vis.getAttribute('data-visual')]) visuals[vis.getAttribute('data-visual')](vis);

  if (!ST) return;
  var once = function (trigger, start) { return { trigger: trigger, start: start || 'top 82%', once: true }; };
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* Leaving the opening: the lines of the headline part ways and the drawing rises over the page below */
  if (!B.lite) {
    var scrub = { trigger: '.so-hero', start: 'top top', end: 'bottom top', scrub: true };
    $$('.so-hero__title .b-split-line').forEach(function (l, i) {
      gsap.to(l.parentNode, { x: function () { return (i % 2 ? 1 : -1) * window.innerWidth * 0.07; }, ease: 'none', scrollTrigger: Object.assign({}, scrub) });
    });
    gsap.to('.so-vis', { y: -70, ease: 'none', scrollTrigger: Object.assign({}, scrub) });
  }

  /* 2. Sound familiar: the rows arrive, and the dot drops from box to box as they are read */
  B.near(check, function () {
    if (!check) return;
    $$('.so-sym', check).forEach(function (row) {
      gsap.from($('.so-sym__text', row), { x: 70, opacity: 0, duration: 1, ease: 'expo.out', clearProps: 'transform,opacity', scrollTrigger: once(row, 'top 90%') });
      gsap.from($('.so-sym__box', row), { clipPath: 'circle(0% at 50% 50%)', duration: 0.8, ease: 'expo.out', clearProps: 'clipPath', scrollTrigger: once(row, 'top 90%') });
    });
    gsap.from('.so-check__text', { y: 30, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: once('.so-check__head', 'top 70%') });
    gsap.from('.so-score__disc', { scale: 0, duration: 1.2, ease: 'elastic.out(1, 0.6)', delay: 0.2, clearProps: 'transform', scrollTrigger: once('.so-check__head', 'top 60%') });
    if (!B.lite) B.hop($('.so-check__track'), '.so-sym', '.so-sym__box', '.so-check__ball', Infinity);
  });

  /* 3. The statement: its words light up (scenes.js), then the supporting paragraphs rise */
  B.near($('.so-say'), function () {
    gsap.from('.so-say__text p', { y: 40, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.12, scrollTrigger: once('.so-say__text', 'top 88%') });
  });

  /* 4. What's included: each block steps back as the next slides over it, its rows arrive from the side */
  var groups = $$('.so-group');
  groups.forEach(function (g) {
    B.near(g, function () {
      gsap.from($$('.so-item', g), { x: 80, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.09, scrollTrigger: once(g, 'top 70%') });
      gsap.from(B.split($('.so-group__head', g)), { yPercent: 110, duration: 1.1, ease: 'expo.out', stagger: 0.05, scrollTrigger: once(g, 'top 78%') });
    });
  });
  var mm = gsap.matchMedia();
  mm.add('(min-width: 1000px) and (min-height: 640px)', function () {
    groups.forEach(function (g, i) {
      if (!groups[i + 1] || B.lite) return;
      gsap.to($('.so-group__in', g), { scale: 0.94, opacity: 0.25, transformOrigin: '50% 0%', ease: 'none', scrollTrigger: { trigger: groups[i + 1], start: 'top 92%', end: 'top 14%', scrub: true } });
    });
  });

  /* 5. How it runs: the dot drops onto the first step and hops along the figures with the scroll */
  B.near($('.so-run'), function () { B.hop($('.so-run__track'), '.so-stage', '.so-stage__num', '.so-run__ball', 1000); });
  $$('.so-stage').forEach(function (s, i) {
    B.near(s, function () {
      gsap.from($('.so-stage__text', s).children, { y: 34, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.07, delay: window.innerWidth >= 1000 ? i * 0.08 : 0, scrollTrigger: once(s, 'top 86%') });
    });
  });

  /* 6. Fit: the two halves slide in from the edges and meet, then their lists fill in */
  B.near($('.so-fit__grid'), function () {
    var side = window.innerWidth >= 900;
    gsap.from('.so-fit__col--yes', { xPercent: -100, duration: 1.2, ease: 'expo.inOut', scrollTrigger: once('.so-fit__grid', 'top 84%') });
    gsap.from('.so-fit__col--no', { xPercent: 100, duration: 1.2, ease: 'expo.inOut', scrollTrigger: once(side ? '.so-fit__grid' : '.so-fit__col--no', side ? 'top 84%' : 'top 96%') });
    $$('.so-fit__col').forEach(function (c) {
      gsap.from($$('h3, li', c), { y: 30, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.07, delay: 0.75, scrollTrigger: once(side ? '.so-fit__grid' : c, 'top 84%') });
    });
  });

  /* 7. Prices: the blocks are dealt in, swinging flat as they land */
  B.near($('.so-plans__grid'), function () {
    gsap.from('.so-plan', { y: 140, rotation: function (i) { return [-5, 3, 6][i % 3]; }, opacity: 0, duration: 1.25, ease: 'expo.out', stagger: 0.12, clearProps: 'transform', scrollTrigger: once('.so-plans__grid', 'top 88%') });
    gsap.from('.so-plans__note', { y: 20, opacity: 0, duration: 0.8, scrollTrigger: once('.so-plans__note', 'top 96%') });
  });
})();
