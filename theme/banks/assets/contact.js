/* Contact choreography. Every start state is set here, so the page reads in full without JS:
   the whole conversation is in the HTML and the clock shows the time the page was made. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var motion = gsap && !B.reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* The opening is the sky over our Lagos office. A day runs from the left edge to the right: the dot is its
     sun (at night, its moon) and stands where it is now, and the wall takes the colour of the hour. The
     visitor can take the sun and move the day along; let go, and it comes back to now. */
  var hero = $('.ct-hero');
  var sun = $('.ct-sun', hero);
  var tip = $('.ct-tip', hero);
  var hand = { h: $('[data-clock="h"]', hero), m: $('[data-clock="m"]', hero) };
  var boxes = [$('.ct-sky', hero), $('.ct-top', hero), $('.ct-desk', hero)];
  // From which hour the wall has which colour, and whether it needs light words.
  var SKY = [[0, 'black', true], [5, 'lilac'], [6.5, 'sky'], [12, 'signal'], [16, 'coral'], [18.5, 'lilac'], [20, 'black', true]];
  var day = { at: 0.23 };
  var hue = 'lilac';
  var busy = false;

  var inLagos = function (d, how) { return d.toLocaleString('en-GB', Object.assign({ timeZone: 'Africa/Lagos' }, how)); };
  var clock = function () {
    var t = inLagos(new Date(), { hour: '2-digit', minute: '2-digit' }).split(':');
    return ((t[0] % 24) * 60 + Number(t[1])) / 1440;
  };
  var two = function (n) { return (n < 10 ? '0' : '') + n; };
  var flood = motion ? B.wall(hero, boxes) : function (f) {
    boxes.forEach(function (b) { b.classList.add('s-tone'); });
    B.wear(boxes.concat(hero), f);
  };

  // Everything that follows the time: the figures, the sun and, when the hour calls for another one, the wall.
  var show = function (roll) {
    var mins = Math.round(day.at * 1440) % 1440;
    [[hand.h, two(Math.floor(mins / 60))], [hand.m, two(mins % 60)]].forEach(function (x) {
      if (x[0].textContent === x[1]) return;
      x[0].textContent = x[1];
      if (roll && motion) gsap.fromTo(x[0], { yPercent: -22, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 0.7, ease: 'back.out(1.8)', clearProps: 'transform,opacity' });
    });
    [sun, tip].forEach(function (el) { el.style.setProperty('--at', day.at.toFixed(4)); });
    var f = SKY.filter(function (s) { return day.at * 24 >= s[0]; }).pop();
    if (f[1] === hue) return;
    hue = f[1];
    var r = sun.getBoundingClientRect();
    flood({ name: f[1], deep: !!f[2] }, r.left + r.width / 2, r.top + r.height / 2);
  };

  // The greeting for an hour, and how far Lagos (always one hour ahead of UTC) is from the visitor's own clock.
  var gap = Math.round((60 + new Date().getTimezoneOffset()) / 30) / 2;
  var away = gap ? ', ' + String(Math.abs(gap)).replace(/^0?\.5$/, '½').replace('.5', '½') + (Math.abs(gap) > 1 ? ' hours ' : ' hour ') + (gap > 0 ? 'ahead of you.' : 'behind you.') : '.';
  var greet = function (at) {
    var h = at * 24;
    $('[data-hello]', hero).textContent = (h < 5 || h >= 21 ? 'It’s late in Lagos' : 'Good ' + (h < 12 ? 'morning' : h < 16 ? 'afternoon' : 'evening') + ' from Lagos') + away;
  };
  // One working day from now: not a weekend, nor a public holiday that falls on the same date every year.
  var OFF = ['01/01', '01/05', '12/06', '01/10', '25/12', '26/12'];
  var reply = function () {
    var d = new Date();
    do {
      d = new Date(d.getTime() + 864e5);
    } while (/^S/.test(inLagos(d, { weekday: 'long' })) || OFF.indexOf(inLagos(d, { day: '2-digit', month: '2-digit' })) > -1);
    return inLagos(d, { weekday: 'long' });
  };

  var now = clock();
  greet(now);
  $('[data-by]', hero).textContent = 'Write now and you’ll hear from a person by ' + reply() + '.';
  if (!motion) {
    day.at = now;
    show();
  }
  setInterval(function () {
    if (busy) return;
    day.at = clock();
    show(true);
    greet(day.at);
  }, 5000);

  var wait;
  var home = function () {
    var to = clock();
    var step = function () { show(); greet(day.at); };
    if (!motion) {
      day.at = to;
      busy = false;
      step();
      return;
    }
    gsap.to(day, { at: to, duration: 0.7 + Math.abs(to - day.at) * 2.2, ease: 'power2.inOut', onUpdate: step, onComplete: function () { busy = false; } });
  };
  sun.addEventListener('pointerdown', function (e) {
    if (e.button) return;
    e.preventDefault();
    clearTimeout(wait);
    if (motion) gsap.killTweensOf(day);
    busy = true;
    sun.setPointerCapture(e.pointerId);
    hero.classList.remove('is-new');
    hero.classList.add('is-held');
    var off = e.clientX - day.at * window.innerWidth;
    var move = function (ev) {
      day.at = Math.max(0, Math.min(0.9999, (ev.clientX - off) / window.innerWidth));
      show();
      greet(day.at);
    };
    var drop = function () {
      sun.removeEventListener('pointermove', move);
      sun.removeEventListener('pointerup', drop);
      sun.removeEventListener('pointercancel', drop);
      hero.classList.remove('is-held');
      wait = setTimeout(home, 2600);
    };
    sun.addEventListener('pointermove', move);
    sun.addEventListener('pointerup', drop);
    sun.addEventListener('pointercancel', drop);
  });
  hero.classList.add('is-live');

  /* No mail app on this device? The address can be copied instead. */
  var copy = $('[data-copy]');
  if (copy && navigator.clipboard) {
    copy.parentNode.hidden = false;
    copy.addEventListener('click', function () {
      navigator.clipboard.writeText(copy.getAttribute('data-copy')).then(function () {
        copy.textContent = 'Copied';
        setTimeout(function () { copy.textContent = 'Copy the address'; }, 2200);
      });
    });
  }

  if (!motion) return;

  /* 1. Opening: the headline rises while the day runs from first light to now, the clock spinning along with it */
  var title = $('.ct-title');
  var tl = B.heroIn(title);
  tl.from('.ct-hero .p-lede, .ct-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35)
    .from('.ct-clock', { yPercent: 60, opacity: 0, duration: 1.2, ease: 'expo.out', clearProps: 'transform,opacity' }, 0.3)
    .from(sun.firstElementChild, { scale: 0, duration: 0.9, ease: 'back.out(1.6)' }, 0.2);
  busy = true;
  gsap.to(day, {
    at: now, duration: 0.6 + Math.abs(now - day.at) * 2.6, delay: 0.6, ease: 'power2.inOut',
    onUpdate: function () { show(); },
    onComplete: function () {
      busy = false;
      hero.classList.add('is-new');
      setTimeout(function () { hero.classList.remove('is-new'); }, 9000);
    }
  });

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

  /* 3. The two cities slide in from opposite sides with the scroll; a danfo pulls up in Lagos, the sun comes up over Ilorin */
  $$('.ct-city').forEach(function (c, i) {
    B.near(c, function () {
      var ride = { trigger: c, start: 'top bottom', end: 'top 30%', scrub: B.lite ? true : 0.6, invalidateOnRefresh: true };
      gsap.fromTo($('.ct-city__name', c), { x: function () { return window.innerWidth * (i ? 0.34 : -0.34); } }, { x: 0, ease: 'none', scrollTrigger: ride });
      if (i) {
        gsap.from($$('.fd-rise, .fd-drop', c), { y: 230, ease: 'power2.out', stagger: 0.1, scrollTrigger: ride });
        gsap.from($('.fd-dot', c), { y: 200, ease: 'power1.out', scrollTrigger: ride });
      } else {
        gsap.fromTo($('.fd-drive', c), { x: 760 }, { x: 0, ease: 'power2.out', scrollTrigger: ride });
      }
    });
  });
})();
