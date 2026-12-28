/* Contact choreography. Every start state is set here, so the page reads in full without JS:
   the whole conversation is in the HTML and the clock shows the time the page was made. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var motion = gsap && !B.reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* The Lagos clock keeps time, motion or not. With motion, a figure rolls over when it changes. */
  var hand = { h: $('[data-clock="h"]'), m: $('[data-clock="m"]') };
  if (hand.h && window.Intl && Intl.DateTimeFormat) {
    var fmt = new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', timeZone: 'Africa/Lagos' });
    var tick = function () {
      var now = fmt.format(new Date()).split(':');
      [[hand.h, now[0]], [hand.m, now[1]]].forEach(function (x) {
        if (x[0].textContent === x[1]) return;
        x[0].textContent = x[1];
        if (motion) gsap.fromTo(x[0], { yPercent: -22, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 0.7, ease: 'back.out(1.8)', clearProps: 'transform,opacity' });
      });
    };
    tick();
    setInterval(tick, 5000);
  }

  if (!motion) return;

  /* 1. Opening: the headline rises, the desk slides up, the clock comes with it */
  var title = $('.ct-title');
  var tl = B.heroIn(title);
  tl.from('.ct-hero .p-lede, .ct-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from('.ct-desk', { yPercent: 104, duration: 1.2, ease: 'expo.out', clearProps: 'transform' }, 0.4)
    .from('.ct-clock', { y: 160, duration: 1.3, ease: 'expo.out' }, 0.6);

  // The conversation plays out: a typing indicator, then each message, then it starts over.
  var log = $('.ct-chat__log');
  var msgs = $$('.ct-msg', log);
  if (msgs.length) {
    var dots = document.createElement('li');
    dots.className = 'ct-msg ct-typing';
    dots.setAttribute('aria-hidden', 'true');
    dots.innerHTML = '<i></i><i></i><i></i>';
    var bob = gsap.to(dots.children, { y: -5, duration: 0.32, ease: 'sine.inOut', stagger: 0.12, yoyo: true, repeat: -1, paused: true });
    var live = true;
    // Hold the log at its full height so the page doesn't move as messages arrive.
    log.style.minHeight = log.offsetHeight + 'px';
    gsap.set(msgs, { display: 'none' });
    var play = function () {
      var t = gsap.timeline({ onComplete: function () { gsap.delayedCall(5, again); } });
      msgs.forEach(function (m) {
        var out = m.classList.contains('ct-msg--out');
        t.add(function () {
          dots.className = 'ct-msg ct-typing ' + (out ? 'ct-msg--out' : 'ct-msg--in');
          log.insertBefore(dots, m);
          bob.play();
        })
          .fromTo(dots, { scale: 0.6, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.3, ease: 'back.out(2)', transformOrigin: out ? '100% 100%' : '0% 100%' })
          .to({}, { duration: B.lite ? 0.6 : Math.min(1.6, 0.5 + m.textContent.length / 80) })
          .add(function () { bob.pause(); if (dots.parentNode) dots.parentNode.removeChild(dots); gsap.set(m, { display: 'block' }); })
          .fromTo(m, { y: 18, scale: 0.8, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.5, ease: 'back.out(1.7)', transformOrigin: out ? '100% 100%' : '0% 100%' })
          .to({}, { duration: 0.6 });
      });
    };
    var again = function () {
      if (!live || document.hidden) { gsap.delayedCall(2, again); return; }
      gsap.to(msgs, { opacity: 0, y: -10, duration: 0.5, stagger: 0.05, onComplete: function () { gsap.set(msgs, { display: 'none', clearProps: 'transform' }); play(); } });
    };
    gsap.delayedCall(1.4, play);
    if (ST) ST.create({ trigger: log, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
  }

  if (!ST) return;
  B.part(title);

  /* 3. The two cities slide in from opposite sides with the scroll */
  $$('.ct-city__name').forEach(function (n, i) {
    gsap.fromTo(n, { x: function () { return window.innerWidth * (i ? 0.34 : -0.34); } }, { x: 0, ease: 'none', scrollTrigger: { trigger: n.parentNode, start: 'top bottom', end: 'top 45%', scrub: B.lite ? true : 0.5, invalidateOnRefresh: true } });
  });
})();
