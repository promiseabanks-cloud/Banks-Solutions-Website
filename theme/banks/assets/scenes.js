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
        gsap.to(a, { height: 0, duration: 0.45, ease: 'power2.inOut', onComplete: function () { d.open = false; gsap.set(a, { clearProps: 'height' }); } });
      } else {
        d.open = true;
        gsap.from(a, { height: 0, duration: 0.55, ease: 'power3.out', clearProps: 'height' });
      }
    });
  });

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

  if (!ST) return;

  // Each block is prepared shortly before it is reached.
  var each = function (sel, fn) {
    document.querySelectorAll(sel).forEach(function (el, i) { B.near(el, function () { fn(el, i); }); });
  };
  var once = function (trigger, start) { return { trigger: trigger, start: start || 'top 82%', once: true }; };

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
    gsap.fromTo(words, { opacity: 0.5 }, { opacity: 1, stagger: 0.1, ease: 'none', scrollTrigger: { trigger: p, start: 'top 78%', end: 'bottom 42%', scrub: true } });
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

  // Reviews: each block opens like a shutter, alternating sides, and its words follow.
  each('.b-review', function (r, i) {
    gsap.timeline({ scrollTrigger: once(r, 'top 86%') })
      .from(r, { clipPath: i % 2 ? 'inset(0% 0% 0% 100% round 36px)' : 'inset(0% 100% 0% 0% round 36px)', duration: 1.1, ease: 'expo.inOut', clearProps: 'clipPath' })
      .from(r.children, { y: 34, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.08 }, 0.6);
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
      .from(cta.querySelectorAll('.s-cta__inner > p'), { y: 30, opacity: 0, duration: 0.9, ease: 'expo.out' }, 0.25)
      .from(cta.querySelectorAll('.s-cta__inner > .b-btn'), { scale: 0.6, opacity: 0, duration: 1.1, ease: 'elastic.out(1, 0.55)', clearProps: 'opacity' }, 0.4);
  });
})();
