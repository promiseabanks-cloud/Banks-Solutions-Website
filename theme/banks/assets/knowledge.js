/* Knowledge hub. The shelf, the topic chips and the search work with reduced motion too; without JS every
   book is a link and every article shows. Motion: the books come up onto the shelf, the dot hops from one to
   the next and takes it out, the covers of the most read fan out like cards, the glossary slides in stripes. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var motion = !!gsap && !B.reduce;
  // A wall that takes a colour: from a point when there is motion, at once when there is not
  var wallOf = function (section) {
    var box = $('.b-wrap', section);
    return motion ? B.wall(section, [box]) : function (f) { if (B.wear) B.wear([section], f); };
  };

  /* 1. The shelf. A tap takes a book out and turns its cover to you; a second one opens the guide. */
  var hero = $('.kn-hero');
  var shelf = $('.kn-shelf');
  var books = $$('.kn-book');
  var rail = $('.kn-shelf__rail');
  var ball = $('.kn-ball');
  var at = books.indexOf($('.kn-book.is-open'));
  var hand = false;
  var top;
  if (books.length) {
    var wall = wallOf(hero);
    var photo = function (b) { var i = b && $('img[data-src]', b); if (i) { i.src = i.getAttribute('data-src'); i.removeAttribute('data-src'); } };
    // Where a book will stand once it is out, read before anything moves
    var spot = function (i) {
      shelf.classList.add('is-still');
      books.forEach(function (b, k) { b.classList.toggle('is-open', k === i); });
      var b = books[i];
      var out = { x: b.offsetLeft, w: b.offsetWidth, y: b.offsetTop };
      books.forEach(function (o, k) { o.classList.toggle('is-open', k === at); });
      void shelf.offsetWidth;
      shelf.classList.remove('is-still');
      return out;
    };
    top = function (p) { return { x: p.x + p.w / 2 - ball.offsetWidth / 2, y: p.y - ball.offsetHeight }; };
    var take = function (i) {
      if (i === at) return;
      var p = spot(i);
      var b = books[i];
      var from = b.getBoundingClientRect();
      photo(b);
      photo(books[(i + 4) % books.length]);
      at = i;
      books.forEach(function (o, k) { o.classList.toggle('is-open', k === i); });
      wall({ name: b.getAttribute('data-field'), deep: b.hasAttribute('data-dark') }, from.left + from.width / 2, from.top);
      // Bring it into view when it stands too close to an edge, or past it.
      var room = rail.clientWidth;
      var edge = Math.min(60, room * 0.06);
      var x = rail.scrollLeft;
      if (p.x < x + edge) x = p.x - edge * 2;
      else if (p.x + p.w > x + room - edge) x = p.x + p.w - room + edge * 2;
      if (!motion) { rail.scrollLeft = x; return; }
      if (x !== rail.scrollLeft) gsap.to(rail, { scrollLeft: x, duration: 0.9, ease: 'power3.inOut', overwrite: true });
      var to = top(p);
      gsap.killTweensOf(ball);
      gsap.timeline()
        .to(ball, { x: to.x, duration: 0.7, ease: 'none' }, 0)
        .to(ball, { y: function () { return Math.min(gsap.getProperty(ball, 'y'), to.y) - 46; }, duration: 0.3, ease: 'power2.out' }, 0)
        .to(ball, { y: to.y, duration: 0.4, ease: 'power2.in' }, 0.3)
        .to(ball, { scaleX: 1.35, scaleY: 0.65, duration: 0.06 })
        .to(ball, { scaleX: 1, scaleY: 1, duration: 0.14 });
    };
    // On a phone the book that is out may stand past the edge.
    var open = books[at];
    if (open) rail.scrollLeft = open.offsetLeft + open.offsetWidth - rail.clientWidth + Math.min(40, rail.clientWidth * 0.06);
    // Mouse: the shelf can be pulled along. Touch scrolls it as it is.
    var grab = null;
    rail.addEventListener('pointerdown', function (e) { if (e.pointerType === 'mouse' && e.button === 0) grab = { x: e.clientX, at: rail.scrollLeft, far: 0 }; });
    window.addEventListener('pointermove', function (e) {
      if (!grab) return;
      grab.far = Math.max(grab.far, Math.abs(e.clientX - grab.x));
      if (grab.far < 6) return;
      hand = true;
      rail.classList.add('is-drag');
      if (gsap) gsap.killTweensOf(rail);
      rail.scrollLeft = grab.at - (e.clientX - grab.x);
    });
    var pulled = 0;
    window.addEventListener('pointerup', function () { if (grab) pulled = grab.far; grab = null; rail.classList.remove('is-drag'); });
    rail.addEventListener('dragstart', function (e) { e.preventDefault(); });
    rail.addEventListener('touchstart', function () { hand = true; }, { passive: true });
    books.forEach(function (b, i) {
      $('a', b).addEventListener('click', function (e) {
        if (pulled > 6) { e.preventDefault(); pulled = 0; return; }
        // The keyboard goes straight to the guide.
        if (i === at || !e.detail || e.metaKey || e.ctrlKey || e.shiftKey) return;
        e.preventDefault();
        hand = true;
        take(i);
      });
    });
  }

  /* 2. The library: topic and search, together. The room takes the colour of the topic. */
  var items = $$('.kn-grid__item');
  var chips = $$('.kn-chip');
  var search = $('.kn-search input');
  var empty = $('.kn-empty');
  var more = $('.kn-more');
  var lib = $('.kn-lib');
  var topic = '';
  var all = false;
  var DEEP = ['graphite', 'cobalt', 'pine'];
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
    if (quiet !== true && motion && shown.length) gsap.fromTo(shown.slice(0, 9), { y: 60, opacity: 0 }, { y: 0, opacity: 1, duration: 0.8, ease: 'expo.out', stagger: 0.05, delay: 0.1, overwrite: true });
    if (ST && quiet !== true) ST.refresh();
  };
  if (items.length) {
    $$('.kn-tools, .kn-chips').forEach(function (el) { el.hidden = false; });
    var room = wallOf(lib);
    var press = function (c) {
      topic = c.getAttribute('data-topic');
      chips.forEach(function (o) { var on = o === c; o.classList.toggle('is-on', on); o.setAttribute('aria-pressed', on ? 'true' : 'false'); });
    };
    var tone = function (c) { var f = c.getAttribute('data-field'); return { name: f, deep: DEEP.indexOf(f) > -1 }; };
    chips.forEach(function (c) {
      c.addEventListener('click', function () {
        if (c.classList.contains('is-on')) return;
        press(c);
        var r = c.getBoundingClientRect();
        apply();
        room(tone(c), r.left + r.width / 2, r.top + r.height / 2);
      });
    });
    if (more) $('button', more).addEventListener('click', function () { all = true; apply(); });
    // A topic link from an article (/knowledge/?topic=slug) opens the library on that topic.
    var want = (window.location.search.match(/[?&]topic=([a-z0-9-]+)/) || [])[1];
    var pick = want && chips.filter(function (c) { return c.getAttribute('data-topic') === want; })[0];
    if (pick) { press(pick); if (B.wear) B.wear([lib], tone(pick)); }
    apply(true);
    if (search) {
      var t;
      search.addEventListener('input', function () { clearTimeout(t); t = setTimeout(apply, 120); });
    }
  }

  if (!motion) return;

  /* Opening: the headline rises, the books come up onto the shelf one after another, and the dot drops onto
     the one that is out. Until somebody touches the shelf, it takes another one out every few seconds. */
  var title = $('.kn-title');
  var tl = B.heroIn(title);
  tl.from('.kn-hero .p-lede, .kn-hero .p-actions > *, .kn-shelf__say', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35);
  if (books.length) {
    var near = books.filter(function (b) { var r = b.getBoundingClientRect(); return r.right > 0 && r.left < window.innerWidth; });
    tl.from(near.map(function (b) { return $('a', b); }), { yPercent: 112, duration: 0.9, ease: 'back.out(1.15)', stagger: 0.03, clearProps: 'transform' }, 0.45);
    var first = books[at];
    var live = true;
    tl.add(function () {
      var to = top({ x: first.offsetLeft, w: first.offsetWidth, y: first.offsetTop });
      gsap.set(ball, { x: to.x, y: to.y - 260, autoAlpha: 1, transformOrigin: '50% 100%' });
      gsap.to(ball, { y: to.y, duration: 0.75, ease: 'bounce.out' });
    }, 1.15);
    if (ST) ST.create({ trigger: shelf, start: 'top bottom', end: 'bottom top', onToggle: function (s) { live = s.isActive; } });
    var JUMP = [4, 3, 5, 2];
    var turn = 0;
    var auto = function () {
      if (hand) return;
      if (live && !document.hidden) {
        var next = at + JUMP[turn++ % JUMP.length];
        // Stay with the books that can be seen, then start again from the first. On a phone, walk along the shelf.
        if (rail.clientWidth < 700) next = (at + 1 + turn % 2) % Math.min(14, books.length);
        else if (next >= books.length || books[next].offsetLeft > rail.scrollLeft + rail.clientWidth - 60) next = turn % 3;
        take(next);
      }
      gsap.delayedCall(4.6, auto);
    };
    gsap.delayedCall(4.4, auto);
    window.addEventListener('resize', function () { var b = books[at]; var to = top({ x: b.offsetLeft, w: b.offsetWidth, y: b.offsetTop }); gsap.set(ball, { x: to.x, y: to.y }); });
  }

  if (!ST) return;
  B.part(title);

  /* 3. The newest guide's picture opens up as it arrives and drifts inside its frame */
  var pic = $('.kn-new__pic');
  if (pic) B.near(pic, function () {
    var see = { trigger: '.kn-new', start: 'top 72%', once: true };
    gsap.from(pic, { clipPath: 'inset(0% 100% 0% 0%)', duration: 1.3, ease: 'expo.inOut', clearProps: 'clipPath', scrollTrigger: see });
    gsap.from('.kn-new__say > *', { y: 50, opacity: 0, duration: 1, ease: 'expo.out', stagger: 0.08, delay: 0.3, scrollTrigger: see });
    var img = $('img', pic);
    if (img && !B.lite) gsap.fromTo(img, { yPercent: -5 }, { yPercent: 5, ease: 'none', scrollTrigger: { trigger: pic, start: 'top bottom', end: 'bottom top', scrub: true } });
  });

  /* Most read: the covers are dealt out as a hand, and the row you point at brings its card to the front */
  var cards = $$('.kn-hand__card');
  if (cards.length) B.near(cards[0], function () {
    var rows = $$('.kn-most .p-row');
    var front = Math.min(1, cards.length - 1);
    var lay = function (time) {
      cards.forEach(function (c, i) {
        var seat = (i - front + cards.length + 1) % cards.length - 1;
        gsap.to(c, { opacity: 1, rotation: seat * 13, y: seat ? 0 : -26, scale: seat ? 0.94 : 1, zIndex: seat ? 1 : 3, duration: time, ease: 'expo.out', overwrite: true });
      });
    };
    var spin = null;
    var step = function () { front = (front + 1) % cards.length; lay(1); spin = gsap.delayedCall(3.4, step); };
    gsap.set(cards, { rotation: 0, y: 140, opacity: 0 });
    ST.create({ trigger: '.kn-hand', start: 'top 78%', once: true, onEnter: function () { lay(1.3); spin = gsap.delayedCall(3.4, step); } });
    rows.forEach(function (r, i) {
      ['pointerenter', 'focusin'].forEach(function (n) { r.addEventListener(n, function () { if (spin) spin.kill(); if (front === i) return; front = i; lay(0.9); }); });
    });
  });

  /* 4. Library cards rise as they arrive */
  if (lib) B.near(lib, function () {
    ST.batch(items, { start: 'top 94%', once: true, onEnter: function (els) { gsap.fromTo(els, { y: 90, opacity: 0 }, { y: 0, opacity: 1, duration: 1.1, ease: 'expo.out', stagger: 0.08, clearProps: 'transform' }); } });
  });

  /* 5. Glossary: the words fill the screen in coloured stripes that slide opposite ways with the scroll */
  var gloss = $('.kn-gloss');
  var list = gloss && $('.kn-terms', gloss);
  if (list && !B.lite) {
    var words = Array.prototype.slice.call(list.children);
    var TONES = ['sky', 'lilac', 'cloud', 'signal'];
    var stripes = TONES.map(function () { var ul = document.createElement('ul'); ul.className = 'kn-row'; return ul; });
    words.forEach(function (li, i) { stripes[i % stripes.length].appendChild(li); });
    stripes.forEach(function (ul, i) { var li = document.createElement('li'); li.className = 'f-' + TONES[i]; li.appendChild(ul); list.appendChild(li); });
    list.setAttribute('role', 'list');
    gloss.classList.add('is-rows');
    B.near(gloss, function () {
      stripes.forEach(function (row, i) {
        var far = function () { return -Math.max(0, row.scrollWidth - window.innerWidth) * 0.7; };
        gsap.fromTo(row, { x: i % 2 ? far : 0 }, { x: i % 2 ? 0 : far, ease: 'none', scrollTrigger: { trigger: gloss, start: 'top bottom', end: 'bottom top', scrub: 0.6, invalidateOnRefresh: true } });
      });
    });
    // A word reached with the keyboard slides into view.
    list.addEventListener('focusin', function (e) { e.target.scrollIntoView({ block: 'nearest', inline: 'nearest' }); });
  }
})();
