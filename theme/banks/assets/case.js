/* Case study choreography. The HTML is complete without this file: every start state is set here,
   so the page reads in full with JavaScript off and with reduced motion on. Banks.lite (weak
   phones, data saver) keeps the entrances and drops the scrubbed and looping effects. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var saver = !!(navigator.connection && navigator.connection.saveData);

  /* Recordings in the opening frame load only when the frame is on screen, and pause off it.
     Reduced motion, weak phones and data saver keep the still frame. */
  var vids = document.querySelectorAll('.cx-film__vid');
  if (vids.length && !B.reduce && !B.lite && !saver && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        var v = e.target;
        if (e.isIntersecting && !document.hidden) {
          if (!v.src) {
            v.src = v.getAttribute('data-src');
            v.addEventListener('playing', function () { v.classList.add('is-playing'); });
          }
          var p = v.play();
          if (p && p.catch) p.catch(function () {});
        } else {
          v.pause();
        }
      });
    }, { rootMargin: '80px 0px', threshold: 0.2 });
    vids.forEach(function (v) { io.observe(v); });
  }

  if (!gsap || B.reduce) return;

  /* ---------- Short version (projects without a written study) ---------- */
  var title = document.querySelector('.cs-title');
  if (title) {
    var tl = gsap.timeline({ delay: 0.15 });
    if (B.split) tl.from(B.split(title, 'lines'), { yPercent: 110, rotate: 2, duration: 1.3, ease: 'expo.out', stagger: 0.1 });
    tl.from('.cs-eyebrow, .cs-lede, .cs-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.07 }, '-=1')
      .from('.cs-rig', { y: 140, opacity: 0, duration: 1.6, ease: 'expo.out' }, 0.35);
    var rig = document.querySelector('.cs-rig');
    if (rig && ST) {
      var scrub = { trigger: rig, start: 'top 95%', end: 'center 55%', scrub: 0.8 };
      gsap.fromTo('.cs-rig__laptop', { rotationX: 34, scale: 0.86 }, { rotationX: 0, scale: 1, ease: 'none', scrollTrigger: scrub });
      gsap.fromTo('.cs-rig__phone', { xPercent: 60, yPercent: 10, rotationY: -40, opacity: 0.3, transformPerspective: 1200 }, { xPercent: 0, yPercent: 0, rotationY: 0, opacity: 1, ease: 'none', transformPerspective: 1200, scrollTrigger: scrub });
    }
  }

  /* ---------- The written study ---------- */
  var open = document.querySelector('.cx-open');
  if (open) {
    /* The opening: the name rises letter by letter out of a mask, then the promise, then the frame */
    var name = open.querySelector('.cx-name');
    var intro = gsap.timeline({ delay: 0.1, defaults: { ease: 'expo.out' } });
    if (name && window.SplitText) {
      var chars = window.SplitText.create(name, { type: 'chars', mask: 'chars', charsClass: 'b-split-char', aria: 'auto' }).chars;
      intro.from(chars, { yPercent: 115, duration: 1.4, stagger: 0.035 });
    }
    intro.from(open.querySelectorAll('.cx-kicker'), { y: 16, opacity: 0, duration: 0.9, stagger: 0.08 }, 0.2)
      .from(open.querySelectorAll('.cx-lede, .cx-open__act > *, .cx-role li'), { y: 26, opacity: 0, duration: 1, stagger: 0.05 }, 0.55)
      .from('.cx-film__frame', { y: 120, opacity: 0, duration: 1.6 }, 0.45)
      .from('.cx-film__phone', { y: 160, opacity: 0, rotation: 6, duration: 1.6 }, 0.8);

    if (ST && !B.lite) {
      /* The frame opens from a framed picture to the full width of the screen as you scroll */
      gsap.fromTo('.cx-film__frame',
        { clipPath: 'inset(0% 12% 0% 12% round 22px)' },
        { clipPath: 'inset(0% 0% 0% 0% round 0px)', ease: 'none', scrollTrigger: { trigger: '.cx-film', start: 'top 85%', end: 'top 10%', scrub: 0.6 } });
      gsap.to('.cx-film__phone', { yPercent: -34, ease: 'none', scrollTrigger: { trigger: '.cx-film', start: 'top 85%', end: 'bottom top', scrub: 0.6 } });
      gsap.to('.cx-name', { yPercent: -18, opacity: 0.25, ease: 'none', scrollTrigger: { trigger: open, start: 'top top', end: 'center top', scrub: 0.6 } });
    }
  }

  if (!ST) return;

  /* Before: the paragraph lights up word by word as you read it */
  var words = document.querySelector('[data-words]');
  if (words && window.SplitText) {
    var w = window.SplitText.create(words, { type: 'words', aria: 'auto' }).words;
    if (B.lite) {
      gsap.from(w, { opacity: 0.15, duration: 0.6, stagger: 0.02, scrollTrigger: { trigger: words, start: 'top 80%', once: true } });
    } else {
      gsap.fromTo(w, { opacity: 0.14 }, { opacity: 1, ease: 'none', stagger: 0.1, scrollTrigger: { trigger: words, start: 'top 78%', end: 'bottom 45%', scrub: 0.5 } });
    }
  }

  /* The problem cards rise in; once stacked, each one shrinks back a little under the next */
  gsap.utils.toArray('.cx-card').forEach(function (card, i, all) {
    gsap.from(card, { y: 80, opacity: 0, duration: 1.1, ease: 'expo.out', scrollTrigger: { trigger: card, start: 'top 92%', once: true } });
    if (!B.lite && all[i + 1]) {
      gsap.to(card, { scale: 0.92, ease: 'none', scrollTrigger: { trigger: all[i + 1], start: 'top 90%', end: 'top 25%', scrub: 0.5 } });
    }
  });

  /* The turn: each word comes up from below the line, then the line settles */
  var turn = document.querySelector('[data-turn]');
  if (turn && B.split) {
    gsap.from(B.split(turn, 'words'), { yPercent: 120, rotate: 3, duration: 1.2, ease: 'expo.out', stagger: 0.06, scrollTrigger: { trigger: turn, start: 'top 80%', once: true } });
  }

  /* What we built: the number draws in, the card drops into place and its steps start moving */
  gsap.utils.toArray('.cx-mod').forEach(function (mod) {
    var go = { trigger: mod, start: 'top 80%', once: true };
    gsap.from(mod.querySelector('.cx-mod__n'), { yPercent: 60, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: go });
    gsap.from(mod.querySelectorAll('.cx-mod__copy > *'), { y: 30, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, scrollTrigger: go });
    var ui = mod.querySelector('.cs-ui');
    if (ui) {
      gsap.from(ui, { y: 70, rotation: 0, opacity: 0, duration: 1.3, ease: 'expo.out', scrollTrigger: go });
      gsap.from(ui.querySelectorAll('p, li'), { x: -14, opacity: 0, duration: 0.7, ease: 'power3.out', stagger: 0.08, delay: 0.3, scrollTrigger: go });
    }
    var steps = mod.querySelectorAll('[data-steps] li');
    if (steps.length > 1 && !B.lite) {
      var at = 1;
      var paint = function () {
        steps.forEach(function (li, k) {
          li.classList.toggle('is-done', k < at);
          li.classList.toggle('is-now', k === at);
        });
      };
      var timer = null;
      ST.create({
        trigger: mod, start: 'top 75%', end: 'bottom 25%',
        onToggle: function (self) {
          clearInterval(timer);
          if (self.isActive) timer = setInterval(function () { at = (at + 1) % (steps.length + 1); paint(); }, 1300);
        }
      });
    }
  });

  /* The gallery pins and slides sideways with the scroll; the counter follows the scene in view */
  var gal = document.querySelector('.cs-gallery');
  if (gal && !B.lite && window.matchMedia('(min-width: 861px)').matches) {
    var rail = gal.querySelector('.cs-gallery__rail');
    var track = gal.querySelector('.cs-gallery__track');
    var shots = track.children;
    var now = gal.querySelector('[data-gallery-now]');
    var dist = function () { return Math.max(0, track.scrollWidth - rail.clientWidth + 48); };
    if (dist() > 0) {
      gal.classList.add('is-pinned');
      gsap.to(track, {
        x: function () { return -dist(); }, ease: 'none',
        scrollTrigger: {
          trigger: gal, start: 'top top', end: function () { return '+=' + dist(); }, pin: true, scrub: 0.6, invalidateOnRefresh: true, anticipatePin: 1,
          onUpdate: function (self) {
            if (!now) return;
            var n = Math.min(shots.length, Math.round(self.progress * (shots.length - 1)) + 1);
            now.textContent = (n < 10 ? '0' : '') + n;
          }
        }
      });
    }
  }

  /* Phones drift at their own speeds */
  gsap.utils.toArray('.cs-ph').forEach(function (ph) {
    gsap.from(ph, { y: 90, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: ph, start: 'top 92%', once: true } });
    if (!B.lite) gsap.to(ph, { y: -40 * parseFloat(ph.getAttribute('data-speed') || 1), ease: 'none', scrollTrigger: { trigger: ph, start: 'top bottom', end: 'bottom top', scrub: 0.8 } });
  });

  /* A day in use: the line fills as the day goes by */
  var line = document.querySelector('.cx-timeline__line i');
  if (line) {
    gsap.fromTo(line, { scaleY: 0 }, { scaleY: 1, ease: 'none', scrollTrigger: { trigger: '.cx-timeline', start: 'top 70%', end: 'bottom 60%', scrub: B.lite ? true : 0.5 } });
  }

  /* After: the ticks pop in one by one */
  gsap.from('.cx-after__list i', { scale: 0, duration: 0.6, ease: 'back.out(2.4)', stagger: 0.12, scrollTrigger: { trigger: '.cx-after__list', start: 'top 80%', once: true } });

  /* Next project: the name and the device rise as the band arrives */
  var next = document.querySelector('.cs-next');
  if (next) {
    // The copy moves as one block: the name has its own CSS hover slide, which a GSAP transform on it would fight.
    gsap.from(next.querySelector('.cs-next__copy'), { y: 40, opacity: 0, duration: 1.1, ease: 'expo.out', scrollTrigger: { trigger: next, start: 'top 80%', once: true } });
    gsap.from(next.querySelector('.cs-next__rig'), { y: 90, opacity: 0, duration: 1.4, ease: 'expo.out', scrollTrigger: { trigger: next, start: 'top 80%', once: true } });
  }
})();
