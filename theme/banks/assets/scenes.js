/* Scene behaviour shared by every page built on the theme: smooth questions, the cursor light on
   dark scenes, decoding section labels, card spotlights, and the questions and closing-call entrances.
   Start states are set here, so everything reads in full without JS. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* Questions: smooth open and close (without the motion libraries the native details still works) */
  document.querySelectorAll('.s-qa').forEach(function (d) {
    var s = d.querySelector('summary');
    var a = d.querySelector('.s-qa__a');
    if (!gsap || B.reduce || !s || !a) return;
    s.addEventListener('click', function (e) {
      e.preventDefault();
      if (d.open) {
        d.classList.add('is-shut');
        gsap.to(a, { height: 0, duration: 0.45, ease: 'power2.inOut', onComplete: function () { d.open = false; d.classList.remove('is-shut'); gsap.set(a, { clearProps: 'height' }); } });
      } else {
        d.open = true;
        gsap.from(a, { height: 0, duration: 0.55, ease: 'power3.out', clearProps: 'height' });
      }
    });
  });

  /* Closing call: what they type is kept for the brief at /start/, and he notices that somebody is writing.
     Until then the field shows, letter by letter, what other businesses say. */
  document.querySelectorAll('.s-ask').forEach(function (form) {
    var box = form.querySelector('.s-ask__field');
    var field = box && box.querySelector('input');
    if (!field) return;
    var cta = form.closest('.s-cta');
    var hints = field.getAttribute('data-hints').split('|');
    box.hidden = false;
    field.placeholder = hints[0];
    var heard = function () { cta.classList.toggle('is-heard', !!field.value.trim()); };
    field.addEventListener('input', heard);
    form.addEventListener('submit', function () { try { if (field.value.trim()) sessionStorage.setItem('banks-problem', field.value.trim()); } catch (err) {} });
    if (!gsap || B.reduce || !window.IntersectionObserver) return;
    var n = 0;
    var tour = null;
    var hint = function () {
      var o = { n: 0 };
      var text = hints[n++ % hints.length];
      tour = gsap.timeline({ onComplete: n < hints.length + 1 ? hint : null })
        .to(o, { n: text.length, duration: text.length * 0.045, ease: 'none', onUpdate: function () { field.placeholder = text.slice(0, Math.round(o.n)) || ' '; } })
        .to({}, { duration: 1.7 });
    };
    var halt = function () { if (tour) tour.kill(); tour = null; field.placeholder = hints[0]; };
    field.addEventListener('focus', halt);
    new IntersectionObserver(function (e) { if (e[0].isIntersecting && !tour && !field.value && document.activeElement !== field) { n = 0; hint(); } else if (!e[0].isIntersecting) halt(); }, { threshold: 0.6 }).observe(field);
  });

  /* Dress parts of a section in a colour field: { name, deep }, its f- class and whether it needs light text.
     In the page's opening, the header over it goes along. White and paper follow the theme, so they are the
     only fields that turn dark with it. */
  var THEMED = { white: 'surface', paper: 'bg' };
  B.wear = function (els, f) {
    var deep = !!f.deep || (f.name in THEMED && document.documentElement.getAttribute('data-theme') === 'dark');
    els.forEach(function (el) {
      el.className = el.className.replace(/(^|\s)f-[a-z]+(?=\s|$)/g, '').trim() + ' f-' + f.name;
      el.toggleAttribute('data-dark', deep);
    });
    if (!els[0].closest('[data-hero]') || els[0].closest('[data-part]')) return;
    document.body.classList.toggle('b-hero-dark', deep);
    document.body.classList.toggle('b-hero-bright', !deep);
  };

  if (!gsap || B.reduce) return;

  if (fine) {
    /* A button's fill opens from where the pointer came in */
    document.addEventListener('pointerover', function (e) {
      var b = e.target.closest && e.target.closest('.b-btn');
      if (!b || (e.relatedTarget && b.contains(e.relatedTarget))) return;
      var r = b.getBoundingClientRect();
      b.style.setProperty('--bx', (e.clientX - r.left) + 'px');
      b.style.setProperty('--by', (e.clientY - r.top) + 'px');
    });

    /* Spotlight that follows the cursor across a card */
    document.querySelectorAll('[data-spot]').forEach(function (card) {
      card.addEventListener('mousemove', function (e) {
        var r = card.getBoundingClientRect();
        card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        card.style.setProperty('--my', (e.clientY - r.top) + 'px');
      });
    });
  }

  /* How every page opens: the headline rises line by line, then the full stop drops in from above,
     squashes, and settles at the end of the sentence. Returns the timeline for the page to build on.
     by: 'chars' raises the headline letter by letter instead (a name on its own line). */
  B.heroIn = function (title, delay, by) {
    var tl = gsap.timeline({ delay: delay === undefined ? 0.1 : delay });
    if (!title) return tl;
    var host = title.closest('[data-hero]');
    var stop = title.querySelector('.s-dot');
    var ball = null;
    var fall = 0;
    if (stop && host && !B.lite) {
      var r = stop.getBoundingClientRect();
      var h = host.getBoundingClientRect();
      ball = document.createElement('span');
      ball.className = 's-ball';
      ball.setAttribute('aria-hidden', 'true');
      ball.style.cssText = 'left:' + (r.left - h.left) + 'px;top:' + (r.top - h.top) + 'px;width:' + r.width + 'px;height:' + r.height + 'px';
      fall = r.bottom - h.top + 20;
      host.appendChild(ball);
    }
    if (by) tl.from(B.split(title, by), { yPercent: 118, duration: 1.2, ease: 'expo.out', stagger: 0.03 }, 0);
    else tl.from(B.split(title, 'lines'), { yPercent: 112, rotate: 2, duration: 1.15, ease: 'expo.out', stagger: 0.09 }, 0);
    if (ball) {
      stop = title.querySelector('.s-dot');
      gsap.set(stop, { opacity: 0 });
      gsap.set(ball, { y: -fall, transformOrigin: '50% 100%' });
      var up = ball.offsetHeight * 2.4;
      tl.to(ball, { y: 0, duration: 0.42, ease: 'power2.in' }, 0.62)
        .to(ball, { scaleX: 1.5, scaleY: 0.6, duration: 0.07 })
        .to(ball, { scaleX: 1, scaleY: 1, y: -up, duration: 0.2, ease: 'power2.out' })
        .to(ball, { y: 0, duration: 0.18, ease: 'power2.in' })
        .to(ball, { scaleX: 1.25, scaleY: 0.8, duration: 0.05 })
        .to(ball, { scaleX: 1, scaleY: 1, duration: 0.18, ease: 'back.out(3)' })
        .add(function () { gsap.set(stop, { opacity: 1 }); ball.remove(); });
    }
    return tl;
  };

  /* Leaving a page's opening: the lines of its headline part ways */
  B.part = function (title) {
    if (!ST || !title || B.lite) return;
    title.querySelectorAll('.b-split-line').forEach(function (l, i) {
      gsap.to(l.parentNode, { x: function () { return (i % 2 ? 1 : -1) * window.innerWidth * 0.08; }, ease: 'none', scrollTrigger: { trigger: title.closest('[data-hero]'), start: 'top top', end: 'bottom top', scrub: true } });
    });
  };

  /* An opening takes another colour. It floods out from a point in the window, and the boxes standing on it change
     tone as the edge passes them. Asked again halfway through, the next colour opens on top of the one on its way. */
  B.wall = function (hero, boxes) {
    var layers = [];
    boxes.forEach(function (b) { b.classList.add('s-tone'); });
    return function (f, x, y) {
      if (B.lite) { B.wear(boxes.concat(hero), f); return; }
      var h = hero.getBoundingClientRect();
      var px = x - h.left;
      var py = y - h.top;
      var far = Math.ceil(Math.hypot(Math.max(px, h.width - px), Math.max(py, h.height - py))) + 4;
      var wall = document.createElement('i');
      wall.className = 's-wall';
      wall.setAttribute('aria-hidden', 'true');
      wall.style.background = 'var(--b-' + (THEMED[f.name] || f.name) + ')';
      hero.insertBefore(wall, layers.length ? layers[layers.length - 1].nextSibling : hero.firstChild);
      layers.push(wall);
      gsap.timeline({
        // Arrived: the section itself wears the colour, and this layer and whatever it covered can go.
        onComplete: function () {
          B.wear([hero], f);
          layers.splice(0, layers.indexOf(wall) + 1).forEach(function (l) { l.parentNode.removeChild(l); });
        }
      }).fromTo(wall, { clipPath: 'circle(0px at ' + px + 'px ' + py + 'px)' }, { clipPath: 'circle(' + far + 'px at ' + px + 'px ' + py + 'px)', duration: 0.95, ease: 'power3.inOut' }, 0)
        .add(function () { if (layers[layers.length - 1] === wall) B.wear(boxes, f); }, 0.42);
    };
  };

  /* A drawing leans a little towards the pointer */
  B.lean = function (el, k) {
    var host = el && el.closest('[data-hero]');
    if (!fine || B.lite || !host) return;
    var rx = gsap.quickTo(el, 'rotationX', { duration: 1.2, ease: 'power3.out' });
    var ry = gsap.quickTo(el, 'rotationY', { duration: 1.2, ease: 'power3.out' });
    host.addEventListener('mousemove', function (e) {
      ry((e.clientX / window.innerWidth - 0.5) * (k || 7));
      rx((e.clientY / window.innerHeight - 0.5) * -(k || 7) * 0.7);
    });
  };

  if (!ST) return;

  // Each block is prepared shortly before it is reached.
  var each = function (sel, fn) {
    document.querySelectorAll(sel).forEach(function (el, i) { B.near(el, function () { fn(el, i); }); });
  };
  var once = function (trigger, start) { return { trigger: trigger, start: start || 'top 82%', once: true }; };

  /* The dot hops from one numbered step to the next with the scroll, and each figure lights as it lands.
     In a row it lands on top of the figures; stacked in a column (below `wide` px) it drops from one to the next. */
  B.hop = function (track, stepSel, numSel, ballSel, wide) {
    var ball = track && track.querySelector(ballSel);
    var steps = track ? Array.prototype.slice.call(track.querySelectorAll(stepSel)) : [];
    if (!ball || !steps.length) return;
    var ctx = null;
    var build = function () {
      if (ctx) ctx.revert();
      ctx = gsap.context(function () {
        var row = window.innerWidth >= wide;
        var t = track.getBoundingClientRect();
        var size = ball.offsetWidth;
        var spots = steps.map(function (s) {
          var r = s.querySelector(numSel).getBoundingClientRect();
          return { x: r.left - t.left + (row ? r.height * 0.22 : r.width * 0.5) - size / 2, y: r.top - t.top - size - 2 };
        });
        var light = function (n) { steps.forEach(function (s, i) { s.classList.toggle('is-on', i <= n); }); };
        var tl = gsap.timeline({
          defaults: { ease: 'none' },
          scrollTrigger: { trigger: track, start: row ? 'top 78%' : 'top 66%', end: row ? 'bottom 72%' : 'bottom 62%', scrub: 0.35 },
          onUpdate: function () { light(Math.floor(tl.time() + 0.04) - 1); }
        });
        var lift = size * (row ? 3.4 : 1.6);
        gsap.set(ball, { x: spots[0].x, y: spots[0].y - lift * 1.4, transformOrigin: '50% 100%' });
        light(-1);
        tl.to(ball, { y: spots[0].y, duration: 0.96, ease: 'power2.in' }, 0);
        spots.forEach(function (p, i) {
          tl.to(ball, { scaleX: 1.35, scaleY: 0.7, duration: 0.07 }, i + 0.97).to(ball, { scaleX: 1, scaleY: 1, duration: 0.1 }, i + 1.04);
          var next = spots[i + 1];
          if (!next) return;
          tl.to(ball, { x: next.x, duration: 0.82 }, i + 1.14)
            .to(ball, { y: Math.min(p.y, next.y) - lift, duration: 0.34, ease: 'power2.out' }, i + 1.14)
            .to(ball, { y: next.y, duration: 0.48, ease: 'power2.in' }, i + 1.48);
        });
      });
    };
    build();
    var w = window.innerWidth;
    var wait;
    window.addEventListener('resize', function () {
      clearTimeout(wait);
      wait = setTimeout(function () { if (Math.abs(window.innerWidth - w) < 2) return; w = window.innerWidth; build(); ST.sort(); ST.refresh(); }, 200);
    });
  };

  // Shared parts, wherever a page uses them.
  each('.p-steps', function (el) { if (!B.lite) B.hop(el, '.p-step', '.p-step__num', '.p-steps__ball', 1000); });
  each('.p-say__note', function (el) { gsap.from(el, { y: 34, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: once(el, 'top 88%') }); });
  each('.p-head p', function (el) { gsap.from(el, { y: 30, opacity: 0, duration: 1, ease: 'expo.out', delay: 0.25, scrollTrigger: once(el, 'top 92%') }); });
  each('.p-cols', function (el) { gsap.from(el.children, { y: 80, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.1, scrollTrigger: once(el, 'top 86%') }); });
  each('.p-orbit', function (el) {
    var rings = el.querySelectorAll('.p-orbit__ring');
    gsap.from(rings, { scale: 0, duration: 1.5, ease: 'expo.out', stagger: 0.12, scrollTrigger: once(el, 'top 78%') });
    gsap.from(el.querySelector('.p-orbit__core'), { scale: 0, duration: 1.1, ease: 'elastic.out(1, 0.6)', delay: 0.5, scrollTrigger: once(el, 'top 78%') });
    if (!B.lite) gsap.to(rings, { rotation: function (i) { return i % 2 ? -360 : 360; }, duration: 26, ease: 'none', repeat: -1, scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', toggleActions: 'play pause resume pause' } });
  });
  each('.p-row', function (r) {
    gsap.from(r.firstElementChild.children, { y: 60, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.07, clearProps: 'transform,opacity', scrollTrigger: once(r, 'top 94%') });
    if (!fine) { if (r.style.getPropertyValue('--rf')) ST.create({ trigger: r, start: 'top 58%', end: 'bottom 58%', toggleClass: 'is-on' }); return; }
    var side = function (e) { var b = r.getBoundingClientRect(); r.style.setProperty('--from', e.clientY < b.top + b.height / 2 ? '0%' : '100%'); };
    r.addEventListener('mouseenter', side);
    r.addEventListener('mouseleave', side);
  });

  // Section labels decode from random characters into their text. Hero labels arrive with their hero.
  var glyphs = 'abcdefghijklmnopqrstuvwxyz';
  document.querySelectorAll('main .b-eyebrow').forEach(function (el) {
    if (el.closest('[data-hero]')) return;
    var text = el.textContent;
    ST.create({
      trigger: el, start: 'top 90%', once: true,
      onEnter: function () {
        var o = { p: 0 };
        gsap.to(o, {
          p: 1, duration: 0.9, ease: 'power2.out',
          onUpdate: function () {
            var n = Math.floor(o.p * text.length);
            el.textContent = text.slice(0, n) + text.slice(n).replace(/[^\s]/g, function () { return glyphs[Math.floor(Math.random() * glyphs.length)]; });
          },
          onComplete: function () { el.textContent = text; }
        });
      }
    });
  });

  // Statements light up word by word as they scroll through. Screen readers get the sentence whole;
  // the unlit words keep a 3:1 contrast, enough for text this size.
  each('[data-scrub-words]', function (p) {
    var words = [p];
    if (window.SplitText) {
      var show = document.createElement('span');
      var say = document.createElement('span');
      say.className = 'b-sr';
      say.textContent = p.textContent;
      show.setAttribute('aria-hidden', 'true');
      while (p.firstChild) show.appendChild(p.firstChild);
      p.appendChild(say);
      p.appendChild(show);
      words = window.SplitText.create(show, { type: 'words', aria: 'none' }).words;
    }
    gsap.fromTo(words, { opacity: 0.58 }, { opacity: 1, stagger: 0.1, ease: 'none', scrollTrigger: { trigger: p, start: 'top 78%', end: 'bottom 42%', scrub: true } });
  });

  // Naira figures count up to their value the first time they come into view.
  document.querySelectorAll('[data-naira]').forEach(function (el) {
    var end = parseInt(el.getAttribute('data-naira'), 10);
    var o = { v: 0 };
    gsap.to(o, {
      v: end, duration: 1.6, ease: 'power3.out', scrollTrigger: once(el, 'top 90%'),
      onUpdate: function () { el.textContent = Math.round(o.v).toLocaleString('en-NG'); },
      onComplete: function () { el.textContent = end.toLocaleString('en-NG'); }
    });
  });

  // Questions: rows slide in one by one, their icons spin into place.
  each('.s-faq__list', function (list) {
    gsap.timeline({ scrollTrigger: once(list) })
      .from(list.querySelectorAll('.s-qa'), { x: 60, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08 })
      .from(list.querySelectorAll('.s-qa__icon'), { scale: 0, rotate: -180, duration: 0.8, ease: 'back.out(1.8)', stagger: 0.08 }, 0.2);
  });

  // Reviews: each bubble pops out of its own corner, then its words and its name.
  each('.b-review', function (r) {
    var p = r.querySelector('p');
    gsap.timeline({ scrollTrigger: once(r, 'top 84%') })
      .from(r.querySelector('blockquote'), { scale: 0, duration: 0.95, ease: 'back.out(1.35)' })
      .from(p, { opacity: 0, y: 26, duration: 0.7, ease: 'expo.out' }, 0.32)
      .from(r.querySelector('figcaption').children, { opacity: 0, y: 18, duration: 0.7, ease: 'expo.out', stagger: 0.07 }, 0.45);
  });

  // Closing call: the dot grows from a point until it is the whole section. Words and button are
  // inside it, so they are only ever seen on yellow.
  each('.s-cta', function (cta) {
    var title = cta.querySelector('.s-cta__title');
    if (!B.lite) {
      var iris = { r: 3 };
      var set = function () { cta.style.clipPath = iris.r >= 150 ? 'none' : 'circle(' + iris.r + '% at 50% ' + (18 + iris.r * 0.2) + '%)'; };
      gsap.to(iris, { r: 150, ease: 'power2.in', onUpdate: set, scrollTrigger: { trigger: cta, start: 'top 92%', end: 'top 12%', scrub: true, onRefresh: set } });
    }
    if (title) gsap.from(B.split(title), { yPercent: 105, duration: 1.1, ease: 'expo.out', stagger: 0.04, scrollTrigger: once(cta, 'top 48%') });
    gsap.timeline({ scrollTrigger: once(cta, 'top 45%') })
      .from(cta.querySelectorAll('.s-cta__inner > p, .s-cta__say > p'), { y: 30, opacity: 0, duration: 0.9, ease: 'expo.out' }, 0.35)
      .from(cta.querySelectorAll('.s-ask'), { y: 60, opacity: 0, duration: 1, ease: 'expo.out', clearProps: 'transform,opacity' }, 0.2)
      .from(cta.querySelectorAll('.s-cta__inner > .b-btn'), { scale: 0.6, opacity: 0, duration: 1.1, ease: 'elastic.out(1, 0.55)', clearProps: 'opacity' }, 0.4);
    // He walks up from below, and the sticker is slapped on his back.
    var man = cta.querySelector('.s-man');
    if (!man) return;
    gsap.timeline({ scrollTrigger: once(man, 'top 88%') })
      .from(man.querySelector('picture'), { yPercent: 100, y: 120, duration: 1.3, ease: 'expo.out' }, 0.1)
      .from(man.querySelector('.s-tag'), { scale: 2.4, opacity: 0, rotation: 24, duration: 0.45, ease: 'power4.in' }, 0.85)
      .to(man, { y: 7, duration: 0.07, yoyo: true, repeat: 1 }, 1.3);
  });
})();
