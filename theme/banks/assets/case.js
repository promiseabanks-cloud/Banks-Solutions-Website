/* Case study choreography. Every start state is set here, so the page reads in full without JS. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  if (!gsap || B.reduce) return;

  /* 1. Hero: the name rises line by line, the devices come up behind it */
  var title = document.querySelector('.cs-title');
  var tl = gsap.timeline({ delay: 0.15 });
  if (title && B.split) tl.from(B.split(title, 'lines'), { yPercent: 110, rotate: 2, duration: 1.3, ease: 'expo.out', stagger: 0.1 });
  tl.from('.cs-eyebrow, .cs-lede, .cs-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.07 }, '-=1')
    .from('.cs-rig', { y: 140, opacity: 0, duration: 1.6, ease: 'expo.out' }, 0.35);

  if (!ST) return;

  /* The laptop opens flat and the phone swings in as you scroll toward them */
  var rig = document.querySelector('.cs-rig');
  if (rig) {
    var scrub = { trigger: rig, start: 'top 95%', end: 'center 55%', scrub: 0.8 };
    gsap.fromTo('.cs-rig__laptop', { rotationX: 34, scale: 0.86 }, { rotationX: 0, scale: 1, ease: 'none', scrollTrigger: scrub });
    gsap.fromTo('.cs-rig__phone', { xPercent: 60, yPercent: 10, rotationY: -40, opacity: 0.3, transformPerspective: 1200 }, { xPercent: 0, yPercent: 0, rotationY: 0, opacity: 1, ease: 'none', transformPerspective: 1200, scrollTrigger: scrub });
    if (!B.lite) gsap.to('.cs-rig__phone .wk-device', { y: -12, duration: 3.2, ease: 'sine.inOut', yoyo: true, repeat: -1, delay: 2 });
  }

  /* 3. Next project: the name and the device rise as the band arrives */
  var next = document.querySelector('.cs-next');
  if (next) {
    gsap.from(next.querySelectorAll('.cs-next__copy > *'), { y: 40, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.08, scrollTrigger: { trigger: next, start: 'top 80%', once: true } });
    gsap.from(next.querySelector('.cs-next__rig'), { y: 90, opacity: 0, duration: 1.4, ease: 'expo.out', scrollTrigger: { trigger: next, start: 'top 80%', once: true } });
  }

  /* 4. Written study: each module's drawing settles in as it arrives */
  if (!B.lite) {
    gsap.utils.toArray('.cs-ui').forEach(function (ui) {
      gsap.from(ui, { y: 36, rotation: 2, opacity: 0, duration: 1.1, ease: 'expo.out', scrollTrigger: { trigger: ui, start: 'top 88%', once: true } });
      var rows = ui.querySelectorAll('p, li');
      gsap.from(rows, { x: -14, opacity: 0, duration: 0.7, ease: 'power3.out', stagger: 0.09, delay: 0.25, scrollTrigger: { trigger: ui, start: 'top 88%', once: true } });
    });
  }

  /* 5. The gallery pins and slides sideways with the scroll; phones drift at their own speeds */
  var gal = document.querySelector('.cs-gallery');
  if (gal && !B.lite && window.matchMedia('(min-width: 861px)').matches) {
    var rail = gal.querySelector('.cs-gallery__rail');
    var track = gal.querySelector('.cs-gallery__track');
    var dist = function () { return Math.max(0, track.scrollWidth - rail.clientWidth + 48); };
    if (dist() > 0) {
      gal.classList.add('is-pinned');
      gsap.to(track, { x: function () { return -dist(); }, ease: 'none', scrollTrigger: { trigger: gal, start: 'top top', end: function () { return '+=' + dist(); }, pin: true, scrub: 0.6, invalidateOnRefresh: true, anticipatePin: 1 } });
    }
  }
  gsap.utils.toArray('.cs-ph').forEach(function (ph) {
    gsap.from(ph, { y: 90, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: ph, start: 'top 92%', once: true } });
    if (!B.lite) gsap.to(ph, { y: -40 * parseFloat(ph.getAttribute('data-speed') || 1), ease: 'none', scrollTrigger: { trigger: ph, start: 'top bottom', end: 'bottom top', scrub: 0.8 } });
  });
})();
