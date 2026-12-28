/* Page not found: the dot rolls down the road, misses the turn and bounces off the edge,
   over and over. The finished drawing is in the HTML. */
(function () {
  var gsap = window.gsap;
  var B = window.Banks || {};
  if (!gsap || B.reduce) return;
  B.heroIn(document.querySelector('.lo-title'))
    .from('.lo-hero .p-lede, .lo-hero .p-actions > *', { y: 28, opacity: 0, duration: 1, stagger: 0.08 }, 0.35);
  var road = document.querySelector('.lo-way');
  var dot = document.querySelector('.lo-dot');
  if (!road || !dot || B.lite) return;
  var len = road.getTotalLength();
  var x0 = +dot.getAttribute('cx');
  var y0 = +dot.getAttribute('cy');
  var o = { p: 0 };
  var put = function () { var a = road.getPointAtLength(len * o.p); gsap.set(dot, { x: a.x - x0, y: a.y - 40 - y0 }); };
  gsap.from(road, { opacity: 0, duration: 0.8 });
  put();
  gsap.timeline({ repeat: -1, repeatDelay: 1.2, delay: 0.6 })
    .set(o, { p: 0 })
    .to(o, { p: 1, duration: 2.4, ease: 'power1.in', onUpdate: put })
    .to(dot, { x: 1130 - x0, duration: 1.7, ease: 'none' })
    .to(dot, { y: 330 - y0, duration: 0.55, ease: 'power2.in' }, '<')
    .to(dot, { y: 190 - y0, duration: 0.4, ease: 'power2.out' }, '>')
    .to(dot, { y: 330 - y0, duration: 0.4, ease: 'power2.in' }, '>')
    .to(dot, { y: 270 - y0, duration: 0.3, ease: 'power2.out' }, '>')
    .to(dot, { x: 1560 - x0, y: 560, duration: 0.9, ease: 'power1.in' }, '>');
})();
