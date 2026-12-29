/* Case study choreography. The HTML is complete without this file: every start state is set here,
   so the page reads in full with JavaScript off and with reduced motion on. Banks.lite (weak
   phones, data saver) keeps the entrances and drops the scrubbed and looping effects. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var saver = !!(navigator.connection && navigator.connection.saveData);

  /* Recordings in the opening frame load only when the frame is on screen, and pause off it.
     Reduced motion, weak phones, data saver and a frame too small to follow a film in keep the still. */
  var vids = Array.prototype.filter.call(document.querySelectorAll('.cx-film__vid'), function (v) { return v.clientWidth >= 130; });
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

  /* The opening: the name rises letter by letter, its full stop drops in, then the promise */
  var open = document.querySelector('.cx-open');
  if (open) {
    var intro = B.heroIn(open.querySelector('.cx-name'), 0.1, 'chars');
    intro.from(open.querySelectorAll('.p-crumbs > *'), { y: 16, opacity: 0, duration: 0.9, stagger: 0.08 }, 0.2)
      .from(open.querySelectorAll('.cx-lede, .cx-open__act > *'), { y: 28, opacity: 0, duration: 1, stagger: 0.07 }, 0.45);
    var film = open.querySelector('.cx-film');
    var rig = open.querySelector('.cs-rig');

    /* A written study: the live site in a frame that opens to the full width of the screen as you
       scroll, with the phone rising past it */
    if (film) {
      intro.from('.cx-film__frame', { yPercent: 40, duration: 1.5, ease: 'expo.out' }, 0.35)
        .from('.cx-film__phone', { y: 260, rotation: 10, duration: 1.4, ease: 'back.out(1.2)' }, 0.75);
      if (ST && !B.lite) {
        gsap.fromTo('.cx-film__frame',
          { clipPath: 'inset(0% 10% 0% 10% round 32px)' },
          { clipPath: 'inset(0% 0% 0% 0% round 0px)', ease: 'none', scrollTrigger: { trigger: film, start: 'top 85%', end: 'top 10%', scrub: 0.6 } });
        gsap.to('.cx-film__phone', { yPercent: -34, ease: 'none', scrollTrigger: { trigger: film, start: 'top 85%', end: 'bottom top', scrub: 0.6 } });
      }
    }
    /* The rest: the laptop opens up as you scroll and the phone swings in beside it */
    if (rig) {
      intro.from(rig, { y: 200, duration: 1.5, ease: 'expo.out' }, 0.35);
      if (ST) {
        var scrub = { trigger: rig, start: 'top 95%', end: 'center 60%', scrub: 0.8 };
        gsap.fromTo('.cs-rig__laptop .wk-device__body', { rotationX: 46, transformPerspective: 1800, transformOrigin: '50% 100%' }, { rotationX: 0, ease: 'none', scrollTrigger: scrub });
        gsap.fromTo('.cs-rig__phone', { xPercent: 70, rotationY: -50, transformPerspective: 1200 }, { xPercent: 0, rotationY: 0, ease: 'none', scrollTrigger: scrub });
      }
    }
    /* Leaving: the letters of the name spread apart */
    if (ST && !B.lite) {
      gsap.to('.cx-name', { letterSpacing: '.02em', ease: 'none', scrollTrigger: { trigger: open, start: 'top top', end: 'top+=700 top', scrub: 0.6 } });
    }
  }

  if (!ST) return;

  /* Before: the paragraph lights up word by word as you read it */
  var words = document.querySelector('[data-words]');
  if (words && window.SplitText) {
    var w = window.SplitText.create(words, { type: 'words', aria: 'auto' }).words;
    B.relabel(words);
    if (B.lite) {
      gsap.from(w, { opacity: 0.15, duration: 0.6, stagger: 0.02, scrollTrigger: { trigger: words, start: 'top 80%', once: true } });
    } else {
      gsap.fromTo(w, { opacity: 0.48 }, { opacity: 1, ease: 'none', stagger: 0.1, scrollTrigger: { trigger: words, start: 'top 78%', end: 'bottom 45%', scrub: 0.5 } });
    }
  }

  var once = function (trigger, start) { return { trigger: trigger, start: start || 'top 82%', once: true }; };

  /* The problem slabs: the words rise, the figure climbs behind them, and each slab sinks back a
     little as the next slides over it */
  gsap.utils.toArray('.cx-card').forEach(function (card, i, all) {
    B.near(card, function () {
      gsap.from(B.split(card.querySelector('h3')), { yPercent: 110, duration: 1.2, ease: 'expo.out', stagger: 0.06, scrollTrigger: once(card, 'top 68%') });
      gsap.from(card.querySelector('p'), { y: 40, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: once(card, 'top 48%') });
      if (B.lite) return;
      gsap.fromTo(card.querySelector('.cx-card__n'), { yPercent: 70 }, { yPercent: 0, ease: 'none', scrollTrigger: { trigger: card, start: 'top 90%', end: 'top top', scrub: true } });
      if (all[i + 1] && window.innerWidth >= 1000) gsap.fromTo(card.querySelector('.cx-card__in'), { scale: 1, opacity: 1 }, { scale: 0.93, opacity: 0.3, transformOrigin: '50% 20%', ease: 'none', immediateRender: false, scrollTrigger: { trigger: all[i + 1], start: 'top 90%', end: 'top top', scrub: true } });
    });
  });

  /* The turn: each word comes up from below the line, then the line settles */
  var turn = document.querySelector('[data-turn]');
  if (turn) {
    B.near(turn, function () { gsap.from(B.split(turn, 'words'), { yPercent: 120, rotate: 3, duration: 1.2, ease: 'expo.out', stagger: 0.06, scrollTrigger: once(turn) }); });
  }

  /* What we built: the words rise, the card swings into place and its steps start moving */
  gsap.utils.toArray('.cx-mod').forEach(function (mod, i) {
   B.near(mod, function () {
    var go = once(mod, 'top 76%');
    gsap.from(B.split(mod.querySelector('h3')), { yPercent: 110, duration: 1.1, ease: 'expo.out', stagger: 0.04, scrollTrigger: go });
    gsap.from(mod.querySelector('.cx-mod__copy > p'), { y: 30, opacity: 0, duration: 1, ease: 'expo.out', delay: 0.2, scrollTrigger: go });
    var ui = mod.querySelector('.cs-ui');
    if (ui) {
      gsap.from(ui, { x: i % 2 ? -140 : 140, rotation: i % 2 ? -9 : 9, scale: 0.86, opacity: 0, duration: 1.3, ease: 'expo.out', scrollTrigger: go });
      gsap.from(ui.querySelectorAll('p, li'), { x: 30, opacity: 0, duration: 0.8, ease: 'expo.out', stagger: 0.08, delay: 0.35, scrollTrigger: go });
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
  });

  /* The gallery pins and slides sideways with the scroll; the counter follows the scene in view */
  var gal = document.querySelector('.cs-gallery');
  if (gal && !B.lite && window.matchMedia('(min-width: 861px)').matches) {
    var rail = gal.querySelector('.cs-gallery__rail');
    var track = gal.querySelector('.cs-gallery__track');
    var shots = track.children;
    var now = gal.querySelector('[data-gallery-now]');
    var dist = function () { return Math.max(0, track.scrollWidth + 2 * track.offsetLeft - rail.clientWidth); };
    if (dist() > 0) {
      gal.classList.add('is-pinned');
      gsap.to(track, {
        x: function () { return -dist(); }, ease: 'none',
        scrollTrigger: {
          trigger: gal, start: 'top top', end: function () { return '+=' + dist(); }, pin: true, scrub: 0.6, invalidateOnRefresh: true, anticipatePin: 1,
          onUpdate: function (self) {
            if (!now) return;
            var n = Math.min(shots.length, Math.round(self.progress * (shots.length - 1)) + 1);
            now.textContent = n;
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

  /* In use: the dot hops through the day, and each part of it lights as it lands */
  var day = document.querySelector('.cx-timeline');
  if (day && !B.lite) B.near(day, function () { B.hop(day, '.cx-step', '.cx-step__t', '.cx-timeline__ball', 1000); });

  /* After: the ticks pop in one by one */
  gsap.utils.toArray('.cx-after__list li').forEach(function (li) {
    B.near(li, function () {
      gsap.timeline({ scrollTrigger: once(li, 'top 90%') })
        .from(li, { x: 80, opacity: 0, duration: 1, ease: 'expo.out' })
        .from(li.firstElementChild, { scale: 0, rotation: -120, duration: 0.7, ease: 'back.out(2.2)' }, 0.25);
    });
  });

  /* Next project: the name rises letter by letter and its laptop opens as the band arrives */
  var next = document.querySelector('.cs-next');
  if (next) {
    B.near(next, function () {
      gsap.from(B.split(next.querySelector('.cs-next__name'), 'chars'), { yPercent: 118, duration: 1.1, ease: 'expo.out', stagger: 0.025, scrollTrigger: once(next, 'top 62%') });
      gsap.from(next.querySelectorAll('.cs-next__label, .cs-next__field'), { y: 24, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: once(next, 'top 62%') });
      gsap.fromTo(next.querySelector('.wk-device__body'), { rotationX: 58, transformPerspective: 1800, transformOrigin: '50% 100%' }, { rotationX: 0, ease: 'none', scrollTrigger: { trigger: next, start: 'top 70%', end: 'top 10%', scrub: 0.5 } });
    });
  }
})();
