/* Knowledge hub. The topic chips and search are added here and work with reduced motion too;
   without JS every article shows. Motion: the covers deal out into a fan, the glossary slides in rows. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};

  /* Filter by topic and search, together */
  var items = Array.prototype.slice.call(document.querySelectorAll('.kn-grid__item'));
  var chips = Array.prototype.slice.call(document.querySelectorAll('.kn-chip'));
  var search = document.querySelector('.kn-search input');
  var empty = document.querySelector('.kn-empty');
  var more = document.querySelector('.kn-more');
  var topic = '';
  var all = false;
  var apply = function (quiet) {
    var q = search ? search.value.trim().toLowerCase() : '';
    var shown = [];
    // With no filter the library starts at 12 guides; a topic or a search shows every match.
    var cap = all || topic || q ? Infinity : 12;
    items.forEach(function (it) {
      var ok = (!topic || it.getAttribute('data-topic') === topic) && (!q || it.getAttribute('data-text').indexOf(q) !== -1);
      if (ok && shown.length >= cap) ok = false;
      it.hidden = !ok;
      if (ok) shown.push(it);
    });
    if (empty) empty.hidden = shown.length > 0;
    if (more) more.hidden = cap === Infinity || items.length <= cap;
    if (quiet !== true && gsap && !B.reduce && shown.length) gsap.fromTo(shown.slice(0, 9), { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5, ease: 'power2.out', stagger: 0.04, overwrite: true });
    if (ST) ST.refresh();
  };
  if (items.length) {
    document.querySelectorAll('.kn-tools, .kn-chips').forEach(function (el) { el.hidden = false; });
    chips.forEach(function (c) {
      c.addEventListener('click', function () {
        topic = c.getAttribute('data-topic');
        chips.forEach(function (o) { var on = o === c; o.classList.toggle('is-on', on); o.setAttribute('aria-pressed', on ? 'true' : 'false'); });
        apply();
      });
    });
    if (more) more.querySelector('button').addEventListener('click', function () { all = true; apply(); });
    // A topic link from an article (/knowledge/?topic=slug) opens the library on that topic.
    var want = (window.location.search.match(/[?&]topic=([a-z0-9-]+)/) || [])[1];
    var pick = want && chips.filter(function (c) { return c.getAttribute('data-topic') === want; })[0];
    if (pick) {
      topic = want;
      chips.forEach(function (o) { var on = o === pick; o.classList.toggle('is-on', on); o.setAttribute('aria-pressed', on ? 'true' : 'false'); });
    }
    apply(true);
    if (search) {
      var t;
      search.addEventListener('input', function () { clearTimeout(t); t = setTimeout(apply, 120); });
    }
  }

  if (!gsap || B.reduce) return;

  /* 1. Opening: the covers arrive as one stack and deal themselves out across the screen,
     then the whole fan turns with the scroll and leans towards the pointer */
  var title = document.querySelector('.kn-title');
  var fan = document.querySelector('.kn-fan');
  var tl = B.heroIn(title);
  tl.from('.kn-hero .p-lede, .kn-count', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35);
  if (fan) {
    var cards = gsap.utils.toArray('.kn-fan__card');
    var step = parseFloat(getComputedStyle(fan).getPropertyValue('--step')) || 8.8;
    var seat = function (i, el) { return (parseFloat(el.style.getPropertyValue('--i')) || 0) * step; };
    gsap.set(cards, { rotation: seat });
    tl.from(fan, { y: function () { return window.innerHeight * 0.8; }, duration: 1.1, ease: 'expo.out' }, 0.25)
      .fromTo(cards, { rotation: function (i) { return (i % 2 ? -1 : 1) * i * 0.35; } }, { rotation: seat, duration: 1.4, ease: 'expo.inOut', stagger: 0.03 }, 0.55);
    if (!B.lite) {
      var turn = { scroll: 0, lean: 0 };
      var pivot = function () { gsap.set(fan, { rotation: turn.scroll + turn.lean, transformOrigin: '50% ' + (window.innerWidth * (window.innerWidth < 768 ? 1.72 : 1)) + 'px' }); };
      if (ST) ST.create({ trigger: '.kn-hero', start: 'top top', end: 'bottom top', scrub: true, onUpdate: function (s) { turn.scroll = -s.progress * step * 1.4; pivot(); } });
      if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        var hero = document.querySelector('.kn-hero');
        hero.addEventListener('mousemove', function (e) {
          gsap.to(turn, { lean: -(e.clientX / window.innerWidth - 0.5) * step * 0.9, duration: 1.1, ease: 'power3.out', overwrite: true, onUpdate: pivot });
        });
      }
    }
  }

  if (!ST) return;
  B.part(title);

  /* 2. The newest guide's picture opens up as it arrives and drifts inside its frame */
  var pic = document.querySelector('.kn-feature .kn-card__img');
  if (pic) B.near(pic, function () {
    gsap.from(pic, { clipPath: 'inset(50% 0% 50% 0% round 36px)', duration: 1.3, ease: 'expo.inOut', clearProps: 'clipPath', scrollTrigger: { trigger: pic, start: 'top 82%', once: true } });
    gsap.from('.kn-feature .kn-card > :not(.kn-card__img)', { y: 40, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.09, delay: 0.35, scrollTrigger: { trigger: pic, start: 'top 82%', once: true } });
    if (!B.lite) gsap.fromTo(pic.querySelector('img'), { scale: 1.16, yPercent: -5 }, { yPercent: 5, ease: 'none', scrollTrigger: { trigger: pic, start: 'top bottom', end: 'bottom top', scrub: true } });
  });

  /* 3. Library cards rise as they arrive */
  ST.batch(items, { start: 'top 94%', once: true, onEnter: function (els) { gsap.fromTo(els, { y: 90, opacity: 0 }, { y: 0, opacity: 1, duration: 1.1, ease: 'expo.out', stagger: 0.08, clearProps: 'transform' }); } });

  /* 4. Glossary: the words fill the screen in rows that slide opposite ways with the scroll */
  var gloss = document.querySelector('.kn-gloss');
  var list = gloss && gloss.querySelector('.kn-terms');
  if (list && !B.lite) {
    var terms = Array.prototype.slice.call(list.children);
    var n = window.innerWidth < 700 ? 5 : 4;
    var rows = [];
    for (var r = 0; r < n; r++) { var row = document.createElement('ul'); row.className = 'kn-row'; rows.push(row); }
    terms.forEach(function (li, i) { rows[i % n].appendChild(li); });
    rows.forEach(function (row) { var li = document.createElement('li'); li.appendChild(row); list.appendChild(li); });
    list.setAttribute('role', 'list');
    gloss.classList.add('is-rows');
    B.near(gloss, function () {
      rows.forEach(function (row, i) {
        var far = function () { return -Math.max(0, row.scrollWidth - window.innerWidth) * 0.7; };
        gsap.fromTo(row, { x: i % 2 ? far : 0 }, { x: i % 2 ? 0 : far, ease: 'none', scrollTrigger: { trigger: gloss, start: 'top bottom', end: 'bottom top', scrub: 0.6, invalidateOnRefresh: true } });
      });
    });
    // A word reached with the keyboard slides into view.
    list.addEventListener('focusin', function (e) { e.target.scrollIntoView({ block: 'nearest', inline: 'nearest' }); });
  }
})();
