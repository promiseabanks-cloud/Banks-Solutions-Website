/* Glossary. The search and the A to Z highlight are added here and work with reduced motion
   too; without JS every term shows. Motion: the band under the headline translates one term after another. */
(function () {
  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var B = window.Banks || {};

  /* Search: hide terms that don't match, and letters left empty */
  var wrap = document.querySelector('.gl-search');
  var input = wrap && wrap.querySelector('input');
  var groups = Array.prototype.slice.call(document.querySelectorAll('.gl-group'));
  var empty = document.querySelector('.gl-empty');
  var letters = Array.prototype.slice.call(document.querySelectorAll('.gl-az__list a'));
  if (input && groups.length) {
    wrap.hidden = false;
    var t;
    input.addEventListener('input', function () {
      clearTimeout(t);
      t = setTimeout(function () {
        var q = input.value.trim().toLowerCase();
        var any = false;
        groups.forEach(function (g, i) {
          var n = 0;
          g.querySelectorAll('.gl-item').forEach(function (it) { var ok = !q || it.getAttribute('data-text').indexOf(q) !== -1; it.hidden = !ok; if (ok) n++; });
          g.hidden = n === 0;
          if (letters[i]) letters[i].parentNode.style.opacity = n ? '' : '0.3';
          if (n) any = true;
        });
        if (empty) empty.hidden = any;
        if (ST) ST.refresh();
      }, 120);
    });
  }

  /* The letter being read, marked in the A to Z bar */
  if ('IntersectionObserver' in window && letters.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        var i = groups.indexOf(e.target);
        letters.forEach(function (a, k) { a.classList.toggle('is-on', k === i); });
      });
    }, { rootMargin: '-35% 0px -55% 0px' });
    groups.forEach(function (g) { io.observe(g); });
  }

  if (!gsap || B.reduce) return;

  /* 1. Opening: the headline rises, the band slides up, then it translates a new term every few
     seconds: the letters roll over, the plain meaning follows, the dot moves one place along */
  var title = document.querySelector('.gl-title');
  var card = document.querySelector('.gl-card');
  var tl = B.heroIn(title);
  tl.from('.gl-hero .p-lede, .gl-hero__row .b-btn', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35);
  if (card) tl.from(card, { yPercent: 104, duration: 1.2, ease: 'expo.out', clearProps: 'transform' }, 0.4);

  var data = card && card.querySelector('.gl-card__data');
  if (data) {
    var list = [];
    try { list = JSON.parse(data.textContent); } catch (err) {}
    var term = card.querySelector('.gl-card__term');
    var say = card.querySelector('.gl-card__say');
    var def = card.querySelector('.gl-card__def');
    var go = card.querySelector('.gl-card__go');
    var bar = card.querySelector('.gl-card__bar');
    var at = 0;
    var live = true;
    var wide = function (text) { term.style.setProperty('--n', Math.max.apply(null, text.split(' ').map(function (w) { return w.length; }))); };
    // The band keeps the height of its longest term, so the page below never moves.
    var tall = 0;
    list.forEach(function (x) { wide(x.title); term.textContent = x.title; def.textContent = x.def; tall = Math.max(tall, card.offsetHeight); });
    term.textContent = list[0].title;
    def.textContent = list[0].def;
    card.style.minHeight = tall + 'px';
    // Letters are wrapped by hand, one word at a time, so a long term still breaks between words.
    var spell = function (text) {
      term.textContent = '';
      wide(text);
      var out = [];
      var sr = document.createElement('span');
      sr.className = 'b-sr';
      sr.textContent = text;
      term.appendChild(sr);
      text.split(' ').forEach(function (w, i) {
        if (i) term.appendChild(document.createTextNode(' '));
        var word = document.createElement('span');
        word.setAttribute('aria-hidden', 'true');
        word.style.cssText = 'display:inline-block;overflow:clip;overflow-clip-margin:.04em;vertical-align:top;padding-bottom:.14em;margin-bottom:-.14em';
        w.split('').forEach(function (c) { var s = document.createElement('span'); s.style.display = 'inline-block'; s.textContent = c; word.appendChild(s); out.push(s); });
        term.appendChild(word);
      });
      return out;
    };
    var letters = spell(list[0].title);
    var next = function () {
      if (!live || document.hidden || list.length < 2) { gsap.delayedCall(2, next); return; }
      at = (at + 1) % list.length;
      gsap.timeline({ onComplete: function () { gsap.delayedCall(4, next); } })
        .to(letters, { yPercent: -115, duration: 0.45, ease: 'power3.in', stagger: 0.012 })
        .to(say, { y: -24, opacity: 0, duration: 0.35, ease: 'power2.in' }, 0)
        .to(bar, { '--p': at / (list.length - 1), duration: 0.8, ease: 'power3.inOut' }, 0.1)
        .add(function () {
          letters = spell(list[at].title);
          def.textContent = list[at].def;
          go.setAttribute('href', list[at].url);
          gsap.fromTo(letters, { yPercent: 115 }, { yPercent: 0, duration: 0.8, ease: 'expo.out', stagger: 0.016 });
          gsap.fromTo(say, { y: 40, opacity: 0 }, { y: 0, opacity: 1, duration: 0.8, ease: 'expo.out', delay: 0.18 });
        });
    };
    gsap.delayedCall(4, next);
    if (ST) ST.create({ trigger: card, start: 'top bottom', end: 'bottom top', onToggle: function (self) { live = self.isActive; } });
  }

  if (!ST) return;
  B.part(title);

  /* 2. Each letter comes up from under its line, and its terms follow */
  groups.forEach(function (g) {
    B.near(g, function () {
      gsap.from(g.querySelector('.gl-letter'), { clipPath: 'inset(0% 0% 100% 0%)', y: 110, duration: 1.1, ease: 'expo.out', clearProps: 'clipPath,transform', scrollTrigger: { trigger: g, start: 'top 84%', once: true } });
      gsap.from(Array.prototype.slice.call(g.querySelectorAll('.gl-item')).slice(0, 8), { y: 60, opacity: 0, duration: 0.9, ease: 'expo.out', stagger: 0.06, scrollTrigger: { trigger: g, start: 'top 84%', once: true } });
    });
  });
})();
