/* Homepage choreography. Start states are set here (or under .js-motion), so the page reads in full
   without JS. The through-line is one yellow dot: it lands as the headline's full stop, carries an
   enquiry through the four stops, runs down the process rail and opens the closing call. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  if (!gsap || B.reduce) return;

  var $ = function (s, el) { return (el || document).querySelector(s); };
  var $$ = function (s, el) { return Array.prototype.slice.call((el || document).querySelectorAll(s)); };
  var once = function (trigger, start) { return { trigger: trigger, start: start || 'top 82%', once: true }; };
  var film = !document.documentElement.classList.contains('js-lite');

  /* ---------- 1. Hero ---------- */
  var hero = $('.h-hero');
  var stage = $('.h-stage');
  var stop = $('.h-stop');
  var dot = $('.h-dot');
  var web = $('.h-web');
  var typed = $$('[data-type]', web);

  /* The headline is there from the first paint and never hides. The dot drops onto its last word and
     the letters it hits jump. */
  var chars = window.SplitText ? window.SplitText.create('.h-title', { type: 'words,chars', aria: 'auto' }).chars.filter(function (c) { return !c.closest('.h-stop'); }) : [];
  stop = $('.h-stop');
  var tail = chars.slice(-12).reverse();
  var drop = gsap.timeline({ delay: 0.15 })
    .fromTo(stop, { y: function () { return -stop.getBoundingClientRect().bottom - 40; } }, { y: 0, duration: 0.75, ease: 'power2.in' })
    .to(stop, { scaleX: 1.5, scaleY: 0.6, yPercent: 20, duration: 0.09 })
    .to(tail, { y: function (i) { return -(30 - i * 2.4) * (stop.offsetWidth / 26); }, duration: 0.2, ease: 'power2.out', stagger: 0.022 }, '<')
    .to(stop, { scaleX: 1, scaleY: 1, yPercent: 0, duration: 0.7, ease: 'elastic.out(1.2, 0.4)' })
    .to(tail, { y: 0, duration: 0.7, ease: 'bounce.out', stagger: 0.022 }, '-=0.62');

  /* The form fills itself in once, so the first screen is already doing something */
  var fill = function () {
    var tl = gsap.timeline({ delay: 0.5 });
    typed.forEach(function (el) {
      var text = el.textContent;
      var o = { n: 0 };
      el.style.minHeight = el.offsetHeight + 'px';
      el.textContent = '';
      tl.to(o, { n: text.length, duration: text.length * 0.032, ease: 'none', onUpdate: function () { el.textContent = text.slice(0, Math.round(o.n)); }, onComplete: function () { el.textContent = text; } });
    });
    return tl;
  };

  var press = function (tl, el, at) {
    tl.to(el, { '--p': 1, duration: 0.22, ease: 'power2.out' }, at)
      .to($('.h-press__a', el), { opacity: 0, duration: 0.08 }, at + 0.04)
      .to($('.h-press__b', el), { opacity: 1, duration: 0.08 }, at + 0.08)
      .to(el, { scale: 0.94, duration: 0.06 }, at).to(el, { scale: 1, duration: 0.14 }, at + 0.06);
  };
  var stages = $$('.h-crm__stages li');
  var stageAt = function (n) { stages.forEach(function (s, i) { s.classList.toggle('is-on', i === n); }); };
  var msgs = $$('.h-msg');
  var presses = $$('.h-press');
  var hold = function () {
    gsap.set(presses, { '--p': 0 });
    gsap.set('.h-press__a', { opacity: 1 });
    gsap.set('.h-press__b', { opacity: 0 });
    gsap.set(msgs, { '--on': 0 });
    stageAt(0);
  };
  var settle = function () {
    gsap.set(presses.concat($$('.h-press__a, .h-press__b'), msgs), { clearProps: 'all' });
    stageAt(1);
  };

  var mm = gsap.matchMedia();
  if (ST && film) {
    mm.add('(min-width: 1081px)', function () {
      var typing = fill();
      var scenes = { crm: $('.h-scene--crm'), auto: $('.h-scene--auto'), ai: $('.h-scene--ai') };
      var intro = $('.h-intro');
      var says = $$('.h-say');
      var words = $$('.h-word');
      var ctx = null;

      // Centre of an element inside the stage, with every running transform included.
      var at = function (el, fx, fy) {
        var s = stage.getBoundingClientRect();
        var r = el.getBoundingClientRect();
        return { x: r.left - s.left + r.width * (fx === undefined ? 0.5 : fx), y: r.top - s.top + r.height * (fy === undefined ? 0.5 : fy) };
      };

      var build = function () {
        if (ctx) ctx.revert();
        ctx = gsap.context(function () {
          hold();
          drop.progress(1);
          var W = stage.clientWidth;
          var H = stage.clientHeight;
          var home = at(stop);
          var size = stop.offsetWidth;
          var small = Math.max(18, size * 0.72);

          /* Where the dot has to be. Read with every scene at rest, before anything is moved. */
          var send = at($('.h-web__send'));
          var s0 = at(stages[0], 0.5, 0);
          var s1 = at(stages[1], 0.5, 0);
          var marks = msgs.map(function (m) { var c = getComputedStyle(m, '::before'); var p = at(m, 0, 0); return { x: p.x + parseFloat(c.left) + parseFloat(c.width) / 2, y: p.y + parseFloat(c.top) + parseFloat(c.height) / 2 }; });
          var yes = at(presses[1]);
          var wr = web.getBoundingClientRect();
          var sr = stage.getBoundingClientRect();
          var introBottom = $('.h-intro__side').getBoundingClientRect().bottom - sr.top;
          var titleSide = at(stop, 1, 1);

          /* At rest the form waits under the headline, or beside its last word when there is room */
          var title = stop.closest('.h-title').getBoundingClientRect();
          // The chat button lives in the bottom right corner, so the form rests to the left of it.
          var startX = Math.min(W * 0.02, W - 148 - (wr.right - sr.left));
          var clear = titleSide.x + W * 0.03 < wr.left - sr.left + startX;
          var startY = title.bottom - sr.top + (clear ? -title.height * 0.3 : H * 0.03) - (wr.top - sr.top);
          var from = { y: startY, x: startX };

          gsap.set(web, { x: from.x, y: from.y });
          gsap.set(words[0], { yPercent: 110 });
          gsap.set(says[0], { y: H * 0.9 });
          gsap.set(dot, { width: size, height: size, xPercent: -50, yPercent: -50, x: home.x, y: home.y, autoAlpha: 0 });

          var tl = gsap.timeline({
            defaults: { ease: 'none' },
            scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom bottom', scrub: 0.7 }
          });
          var move = function (p, t, d, lift) {
            // x runs evenly, y arcs: the dot is thrown, not dragged.
            tl.to(dot, { x: p.x, duration: d, ease: 'sine.inOut' }, t);
            if (lift) {
              tl.to(dot, { y: '-=' + lift, duration: d * 0.42, ease: 'sine.out' }, t).to(dot, { y: p.y, duration: d * 0.58, ease: 'sine.in' }, t + d * 0.42);
            } else tl.to(dot, { y: p.y, duration: d, ease: 'power1.inOut' }, t);
          };
          var squash = function (t) {
            tl.to(dot, { scaleX: 1.45, scaleY: 0.65, duration: 0.06 }, t).to(dot, { scaleX: 1, scaleY: 1, duration: 0.14 }, t + 0.06);
          };
          // The next stop opens as a circle from wherever the dot is.
          var iris = function (scene, p, t) {
            var far = Math.hypot(Math.max(p.x, W - p.x), Math.max(p.y, H - p.y)) + 10;
            tl.set(scene, { visibility: 'visible' }, t);
            tl.fromTo(scene, { clipPath: 'circle(0px at ' + p.x + 'px ' + p.y + 'px)' }, { clipPath: 'circle(' + far + 'px at ' + p.x + 'px ' + p.y + 'px)', duration: 0.95, ease: 'power2.in', immediateRender: false }, t);
          };
          var arrive = function (n, t, from) {
            tl.from(says[n], { x: from, duration: 0.6, ease: 'power2.out' }, t)
              .from(words[n], { xPercent: n % 2 ? 12 : -12, duration: 1.1, ease: 'power2.out' }, t);
          };

          /* Website: the headline leaves, the form takes the stage, the dot presses Send */
          tl.set(stop, { opacity: 0 }, 0.001).set(dot, { autoAlpha: 1 }, 0.001);
          tl.to(intro, { y: -(introBottom + 40), duration: 1, ease: 'power1.inOut' }, 0);
          tl.to(web, { x: 0, y: 0, duration: 1, ease: 'power1.inOut' }, 0);
          tl.to(words[0], { yPercent: 0, duration: 0.8, ease: 'power2.out' }, 0.35);
          tl.to(says[0], { y: 0, duration: 0.75, ease: 'power2.out' }, 0.4);
          tl.to(dot, { width: small, height: small, duration: 0.8 }, 0.1);
          move(send, 0.05, 1.05, H * 0.06);
          tl.set(dot, { autoAlpha: 0 }, 1.12);
          press(tl, presses[0], 1.1);

          /* CRM: opens from Send, the record slides in, the dot moves the lead along */
          tl.set(dot, { x: send.x, y: send.y, autoAlpha: 1 }, 1.62);
          iris(scenes.crm, send, 1.62);
          arrive(1, 1.85, W * 0.3);
          tl.from('.h-crm', { x: -W * 0.35, rotation: -5, duration: 0.8, ease: 'power2.out' }, 1.75);
          move(s0, 1.7, 0.85, H * 0.12);
          squash(2.55);
          move(s1, 2.75, 0.4, H * 0.1);
          tl.add(function () { stageAt(tl.time() >= 3.14 ? 1 : 0); }, 3.15);
          squash(3.15);

          /* Automation: three messages leave one after another, the dot marks each as it goes */
          iris(scenes.auto, s1, 3.6);
          arrive(2, 3.85, -W * 0.3);
          tl.from(msgs, { x: W * 0.6, duration: 0.7, ease: 'power2.out', stagger: 0.3 }, 3.85);
          move(marks[0], 3.7, 0.95, H * 0.1);
          tl.set(msgs[0], { '--on': 1 }, 4.65);
          squash(4.65);
          move(marks[1], 4.75, 0.35, H * 0.05);
          tl.set(msgs[1], { '--on': 1 }, 5.1);
          squash(5.1);
          move(marks[2], 5.2, 0.35, H * 0.05);
          tl.set(msgs[2], { '--on': 1 }, 5.55);
          squash(5.55);

          /* AI: the draft is waiting. The dot is the person's approval. */
          iris(scenes.ai, marks[2], 5.95);
          arrive(3, 6.2, -W * 0.3);
          tl.from('.h-ai', { y: H * 0.7, rotation: 4, duration: 0.85, ease: 'power2.out' }, 6.1);
          tl.from('.h-ai__text', { opacity: 0, y: 20, duration: 0.3 }, 6.75);
          tl.to(dot, { y: H * 0.12, x: W * 0.52, duration: 0.7, ease: 'sine.inOut' }, 6.05);
          move(yes, 7, 0.4);
          tl.set(dot, { autoAlpha: 0 }, 7.41);
          press(tl, presses[1], 7.4);
          tl.to({}, { duration: 0.45 }, 7.75);
        });
      };

      build();
      // The path is measured, so it is measured again when the window or the fonts change.
      var w = window.innerWidth;
      var h = window.innerHeight;
      var wait;
      var again = function () { clearTimeout(wait); wait = setTimeout(function () { if (Math.abs(window.innerWidth - w) < 2 && Math.abs(window.innerHeight - h) < 2) return; w = window.innerWidth; h = window.innerHeight; build(); ST.sort(); ST.refresh(); }, 180); };
      window.addEventListener('resize', again);
      return function () { window.removeEventListener('resize', again); typing.progress(1); if (ctx) ctx.revert(); settle(); gsap.set(stop, { clearProps: 'opacity' }); };
    });
  }

  /* Phones, tablets and weak machines: each slab plays its own beat as it comes up */
  if (ST) {
    var beat = function (scene, i) {
      var ui = $('.h-ui', scene);
      var tl = gsap.timeline({ scrollTrigger: { trigger: scene, start: 'top 55%', once: true } });
      tl.from($('.h-say', scene), { y: 40, opacity: 0, duration: 0.7, ease: 'expo.out' }, 0)
        .from($('.h-word', scene), { yPercent: 60, duration: 1, ease: 'expo.out' }, 0);
      if (i !== 2) tl.from(ui, { y: 70, rotation: i % 2 ? -4 : 4, opacity: 0, duration: 0.9, ease: 'expo.out' }, 0.1);
      if (i === 0) tl.add(fill(), 0.2), press(tl, presses[0], '>');
      if (i === 1) tl.add(function () { stageAt(1); }, 1.1);
      if (i === 2) tl.from(msgs, { x: 80, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.22 }, 0.1).to(msgs, { '--on': 1, duration: 0.4, ease: 'back.out(3)', stagger: 0.22 }, 0.45);
      if (i === 3) press(tl, presses[1], 1.3);
    };
    mm.add(film ? '(max-width: 1080px)' : '(min-width: 1px)', function (self) {
      hold();
      var off = $$('.h-scene').map(function (scene, i) { return B.near(scene, function () { self.add(function () { beat(scene, i); }); }); });
      return function () { off.forEach(function (f) { f(); }); settle(); };
    });
  }

  if (!ST) return;

  /* ---------- 2. Marquee: drifts on its own, runs faster (and backwards) with the scroll ---------- */
  var mq = $('.h-marquee');
  if (mq) {
    // One line instead of a wrapped list: done at once, because it changes the height of the page.
    $$('.h-marquee__dupe', mq).forEach(function (li) { li.hidden = false; });
    mq.classList.add('is-running');
  }
  B.near(mq, function () {
    var loop = gsap.to($('.h-marquee__track', mq), { xPercent: -50, duration: B.lite ? 60 : 44, ease: 'none', repeat: -1 });
    var lean = !B.lite && gsap.quickTo($('.h-marquee__track', mq), 'skewX', { duration: 0.5 });
    ST.create({
      trigger: mq, start: 'top bottom', end: 'bottom top',
      onToggle: function (self) { loop.paused(!self.isActive); },
      onUpdate: B.lite ? null : function (self) {
        var dir = self.direction < 0 ? -1 : 1;
        var v = self.getVelocity();
        lean(gsap.utils.clamp(-10, 10, v / -260));
        gsap.to(loop, { timeScale: dir * Math.min(6, Math.max(1, Math.abs(v) / 300)), duration: 0.3, overwrite: true, onComplete: function () { lean(0); gsap.to(loop, { timeScale: dir, duration: 1.2 }); } });
      }
    });
    mq.addEventListener('mouseenter', function () { gsap.to(loop, { timeScale: 0.2, duration: 0.6 }); });
    mq.addEventListener('mouseleave', function () { gsap.to(loop, { timeScale: 1, duration: 0.6 }); });
  });

  /* ---------- 3. Work: recordings play only while their project is on screen ---------- */
  var jobs = $$('.h-job');
  if (jobs.length && 'IntersectionObserver' in window && !B.lite) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        var box = e.target;
        var v = $('video', box);
        if (e.isIntersecting) {
          if (!box.offsetWidth) return;
          if (!v) {
            v = document.createElement('video');
            v.muted = true; v.loop = true; v.playsInline = true; v.setAttribute('aria-hidden', 'true'); v.tabIndex = -1;
            v.src = box.getAttribute('data-film');
            v.style.opacity = 0;
            v.addEventListener('playing', function () { v.style.opacity = 1; }, { once: true });
            box.appendChild(v);
          }
          var p = v.play();
          if (p) p.catch(function () {});
        } else if (v) v.pause();
      });
    }, { threshold: 0.35 });
    $$('.h-job [data-film]').forEach(function (el) { if (el.getAttribute('data-film')) io.observe(el); });
  }
  jobs.forEach(function (job, i) { B.near(job, function () {
    var name = $('.h-job__name', job);
    gsap.timeline({ scrollTrigger: once(job, 'top 58%') })
      .from(B.split(name), { yPercent: 105, duration: 1.1, ease: 'expo.out', stagger: 0.07 }, 0)
      .from($$('.h-job__field, .h-job__lede, .h-job__go', job), { y: 30, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.07 }, 0.15);
    if (B.lite) return;
    // The screens slide in with the scroll, computer first, phone from below.
    gsap.fromTo($('.h-job__desk', job), { xPercent: 26, rotation: 3 }, { xPercent: 0, rotation: 0, ease: 'none', scrollTrigger: { trigger: job, start: 'top bottom', end: 'top 8%', scrub: true } });
    gsap.fromTo($('.h-job__phone', job), { yPercent: 70, rotation: -10 }, { yPercent: 0, rotation: 0, ease: 'none', scrollTrigger: { trigger: job, start: 'top 80%', end: 'top 4%', scrub: true } });
    // As the next project covers it, this one sinks back.
    if (jobs[i + 1]) gsap.fromTo($('.h-job__in', job), { scale: 1, opacity: 1 }, { scale: 0.92, opacity: 0.35, ease: 'none', immediateRender: false, scrollTrigger: { trigger: jobs[i + 1], start: 'top bottom', end: 'top top', scrub: true } });
  }); });

  /* ---------- 4. The problem: loose scraps come in off their angles and stack into one list ---------- */
  var scraps = $$('.h-scrap');
  var box = $('.h-scraps');
  B.near(box, function () {
    var loose = [[-0.2, -0.3, -11], [0.3, -0.55, 13], [-0.34, 0.7, 9], [0.34, 0.25, -15], [-0.1, 1.15, 12]];
    var k = window.innerWidth < 1000 ? 0.3 : 1;
    gsap.fromTo(box, { backgroundColor: 'rgba(11,59,64,0)' }, { backgroundColor: 'rgba(11,59,64,1)', ease: 'power2.in', scrollTrigger: { trigger: box, start: 'top 55%', end: 'top 22%', scrub: true } });
    scraps.forEach(function (s, i) {
      gsap.from(s, {
        x: function () { return loose[i][0] * box.offsetWidth * k; },
        y: function () { return loose[i][1] * box.offsetHeight * 0.42 * (k === 1 ? 1 : 0.5); },
        rotation: loose[i][2] * 1.6, scale: 1.12, ease: 'power2.inOut',
        scrollTrigger: { trigger: box, start: k === 1 ? 'top 108%' : 'top 96%', end: 'top 26%', scrub: 0.5, invalidateOnRefresh: true }
      });
    });
  });

  /* ---------- 5. Six banks: pinned, scrolls sideways on large screens ---------- */
  var section = $('.h-build');
  // What each drawing does as its panel arrives.
  var play = function (bank) {
    var art = $('.a', bank);
    var tl = gsap.timeline({ paused: true });
    if (!art) return tl;
    var pops = $$('.a-pop', art);
    if (pops.length) tl.from(pops, { scale: 0, transformOrigin: '50% 50%', duration: 0.7, ease: 'back.out(1.7)', stagger: 0.07 }, 0);
    var drops = $$('.a-drop', art);
    if (drops.length) tl.from(drops, { y: -320, opacity: 0, duration: 0.7, ease: 'bounce.out', stagger: 0.09 }, 0.35);
    var line = $('.a-draw', art);
    if (line) { var len = line.getTotalLength(); tl.fromTo(line, { strokeDasharray: len, strokeDashoffset: len }, { strokeDashoffset: 0, duration: 1.7, ease: 'power2.inOut' }, 0.1); }
    var bars = $$('.a-grow', art);
    if (bars.length) tl.from(bars, { scaleY: 0, transformOrigin: '50% 100%', duration: 0.9, ease: 'elastic.out(1, 0.6)', stagger: 0.05 }, 0);
    var you = $('.a-you', art);
    if (you) tl.fromTo(you, { y: 176 }, { y: 0, duration: 1.1, ease: 'expo.inOut' }, 0.5).from($$('.a-res', art), { y: -88, duration: 0.8, ease: 'expo.inOut', stagger: 0.1 }, 0.62);
    return tl;
  };
  if (section) {
    var track = $('.h-build__track', section);
    var bar = $('.h-build__bar span', section);
    var banks = $$('.h-bank', section);
    mm.add('(min-width: 981px)', function () {
      if (B.lite) return;
      section.classList.add('is-horizontal');
      var dist = function () { return Math.max(0, track.scrollWidth - window.innerWidth); };
      var span = { trigger: section, start: 'top top', end: function () { return '+=' + dist(); }, invalidateOnRefresh: true };
      var run = gsap.to(track, { x: function () { return -dist(); }, ease: 'none', scrollTrigger: Object.assign({ pin: true, scrub: 0.8, anticipatePin: 1 }, span) });
      gsap.fromTo(bar, { scaleX: 0 }, { scaleX: 1, ease: 'none', scrollTrigger: Object.assign({ scrub: true }, span) });
      banks.forEach(function (bank, i) {
        var tl = play(bank);
        if (i < 2) ST.create({ trigger: section, start: 'top 55%', once: true, onEnter: function () { gsap.delayedCall(i * 0.25, function () { tl.play(); }); } });
        else ST.create({ trigger: bank, containerAnimation: run, start: 'left 82%', once: true, onEnter: function () { tl.play(); } });
        // The drawing drifts against the run for depth.
        gsap.fromTo($('.h-bank__art', bank), { xPercent: 9 }, { xPercent: -5, ease: 'none', scrollTrigger: { trigger: bank, containerAnimation: run, start: 'left right', end: 'right left', scrub: true } });
      });
      gsap.from(track, { xPercent: 14, duration: 1.5, ease: 'expo.out', scrollTrigger: once(section, 'top 60%') });
      return function () { section.classList.remove('is-horizontal'); gsap.set(track, { clearProps: 'transform' }); };
    });
    mm.add(B.lite ? '(min-width: 1px)' : '(max-width: 980px)', function (self) {
      var off = banks.map(function (bank) {
        return B.near(bank, function () {
          self.add(function () {
            var tl = play(bank);
            gsap.from($('.h-bank__in', bank), { y: 60, duration: 0.9, ease: 'expo.out', scrollTrigger: Object.assign(once(bank, 'top 88%'), { onEnter: function () { tl.play(); } }) });
          });
        });
      });
      return function () { off.forEach(function (f) { f(); }); };
    });
  }

  /* ---------- 6. Numbers roll like a counter ---------- */
  $$('[data-roll]').forEach(function (el, n) { B.near(el, function () {
    var text = el.textContent.trim();
    el.setAttribute('aria-label', text);
    el.setAttribute('role', 'text');
    el.textContent = '';
    var strips = [];
    text.split('').forEach(function (ch) {
      if (!/\d/.test(ch)) { var s = document.createElement('span'); s.textContent = ch; s.setAttribute('aria-hidden', 'true'); el.appendChild(s); return; }
      var win = document.createElement('span');
      win.className = 'h-roll';
      win.setAttribute('aria-hidden', 'true');
      var strip = document.createElement('span');
      var steps = 10 + Number(ch);
      for (var i = 0; i <= steps; i++) { var d = document.createElement('i'); d.textContent = i % 10; strip.appendChild(d); }
      win.appendChild(strip);
      el.appendChild(win);
      strips.push([strip, steps]);
    });
    strips.forEach(function (s, i) {
      gsap.fromTo(s[0], { y: 0 }, { y: function () { return -s[1] * s[0].firstChild.offsetHeight; }, duration: 1.9 + i * 0.35, ease: 'expo.inOut', delay: (n % 4) * 0.1, scrollTrigger: once(el, 'top 88%') });
    });
  }); });
  // Type is set in viewport units, so a resize after the roll would leave the strip between digits.
  window.addEventListener('resize', function () {
    $$('.h-roll > span').forEach(function (s) { if (parseFloat(gsap.getProperty(s, 'y')) < -4) gsap.set(s, { y: -(s.children.length - 1) * s.firstChild.offsetHeight }); });
  });

  /* ---------- 7. Process: the dot runs down the rail, each number lights as it passes ---------- */
  var rail = $('.h-steps__rail');
  if (rail) B.near($('.h-process'), function () {
    var way = { trigger: '.h-steps', start: 'top 58%', end: 'bottom 62%', scrub: 0.4, invalidateOnRefresh: true };
    gsap.fromTo('.h-steps__fill', { scaleY: 0 }, { scaleY: 1, ease: 'none', scrollTrigger: way });
    gsap.fromTo('.h-steps__dot', { y: function () { return -rail.offsetHeight; } }, { y: 0, ease: 'none', scrollTrigger: Object.assign({}, way) });
    $$('.h-step').forEach(function (step) {
      ST.create({ trigger: step, start: 'top 58%', end: 'max', onToggle: function (self) { step.classList.toggle('is-on', self.isActive || self.progress > 0); } });
      gsap.from(step.children[1].children, { x: 60, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: once(step, 'top 80%') });
      gsap.from($('.h-step__num', step), { yPercent: 50, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: once(step, 'top 82%') });
    });
    gsap.from('.h-process__head > :not(h2)', { y: 30, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: once('.h-process', 'top 70%') });
  });

  /* ---------- 8. Products: the blocks swing up, then the assistant has its conversation ---------- */
  B.near($('.h-products'), function () {
    gsap.from('.h-product', { y: 120, rotation: function (i) { return [-3, 4, -4][i]; }, duration: 1.3, ease: 'expo.out', stagger: 0.12, clearProps: 'transform', scrollTrigger: once('.h-products__grid', 'top 88%') });
    gsap.from('.h-talk p', { y: 24, scale: 0.8, opacity: 0, transformOrigin: function (i) { return i ? '0% 100%' : '100% 100%'; }, duration: 0.6, ease: 'back.out(1.6)', stagger: 0.75, delay: 0.5, scrollTrigger: once('.h-talk', 'top 82%') });
  });
})();
