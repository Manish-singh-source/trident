/* Trident Entertainment - Smooth scroll and animations (GSAP + Lenis)
   The page works without this file. Nothing here runs for visitors who turned off motion. */
(function () {
  'use strict';
  var root = document.documentElement;
  var canAnimate = gsapReady() && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function gsapReady() { return window.gsap && window.ScrollTrigger && window.SplitText; }
  if (!canAnimate) { root.classList.remove('js'); return; }

  gsap.registerPlugin(ScrollTrigger, SplitText);
  gsap.config({ nullTargetWarn: false }); // not every page has every section
  gsap.defaults({ ease: 'power3.out', duration: 1 });

  // ---------- Smooth scroll ----------
  if (window.Lenis) {
    var lenis = new Lenis({ lerp: 0.1, anchors: false });
    root.style.scrollBehavior = 'auto';
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);

    document.addEventListener('click', function (event) {
      var link = event.target.closest('a[href^="#"]');
      if (!link || link.classList.contains('skip') || event.ctrlKey || event.metaKey) return;
      var target = document.querySelector(link.hash);
      if (!target) return;
      event.preventDefault();
      history.pushState(null, '', link.hash);
      lenis.scrollTo(link.hash === '#top' ? 0 : target, { duration: 1.4, force: true });
    });
    document.addEventListener('popup:open', function () { lenis.stop(); });
    document.addEventListener('popup:close', function () { lenis.start(); });
  }

  // ---------- Start after the fonts load, so that headings split at the right place ----------
  var started = false;
  function start() {
    if (started) return;
    started = true;
    opening();
    headings();
    reveals();
    numbers();
    gsap.matchMedia().add('(min-width: 701px)', depth);
    ScrollTrigger.refresh();
  }
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(start);
  setTimeout(start, 1500);
  window.addEventListener('load', function () { ScrollTrigger.refresh(); });

  // ---------- Banner opening ----------
  function opening() {
    gsap.set('.hero__content > *', { visibility: 'visible', animation: 'none' });
    var timeline = gsap.timeline();
    timeline.from('.site-header .logo, .menu > *, .menu-button', { autoAlpha: 0, stagger: 0.05, duration: 0.8, clearProps: 'all' }, 0.3);
    if (!document.querySelector('.hero')) return;
    timeline.from('.hero__bg', { scale: 1.12, duration: 2.2 }, 0);
    SplitText.create('.hero h1', {
      type: 'lines', mask: 'lines', autoSplit: true,
      onSplit: function (split) {
        return gsap.from(split.lines, { yPercent: 105, duration: 1.2, stagger: 0.12, delay: 0.15 });
      }
    });
    timeline.from('.hero__text p, .hero__text .button, .trailer', { y: 28, autoAlpha: 0, stagger: 0.12, clearProps: 'transform' }, 0.6);
  }

  // ---------- Headings rise line by line ----------
  function headings() {
    gsap.utils.toArray('main h2, .feature h3').forEach(function (heading) {
      SplitText.create(heading, {
        type: 'lines', mask: 'lines', autoSplit: true,
        onSplit: function (split) {
          return gsap.from(split.lines, {
            yPercent: 105, stagger: 0.1,
            scrollTrigger: { trigger: heading, start: 'top 88%', once: true }
          });
        }
      });
    });
  }

  // ---------- Cards and text appear on scroll ----------
  function reveals() {
    // Cards open from the bottom
    ['.project', '.film', '.program'].forEach(function (cards) {
      if (!document.querySelector(cards)) return;
      gsap.set(cards, { clipPath: 'inset(100% 0% 0% 0%)' });
      ScrollTrigger.batch(cards, {
        start: 'top 92%', once: true,
        onEnter: function (batch) {
          gsap.to(batch, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.1, ease: 'power3.inOut', stagger: 0.12, clearProps: 'clipPath' });
        }
      });
    });
    // Text and small parts rise
    var parts = '.heading-row .text-link, .feature__text p, .feature__text img, .services__intro p, .services__media, .services__list a, .about__photo, .about__text p, .about__more, .clients img, .reviews figure, .contact__details p, .contact__details .button, .form';
    gsap.set(parts, { y: 36, autoAlpha: 0 });
    ScrollTrigger.batch(parts, {
      start: 'top 92%', once: true,
      onEnter: function (batch) {
        gsap.to(batch, { y: 0, autoAlpha: 1, stagger: 0.07, duration: 0.9, clearProps: 'transform,opacity,visibility' });
      }
    });
    // A keyboard user can reach a part before it has appeared
    document.addEventListener('focusin', function (event) {
      var part = event.target.closest(parts + ', .project, .film, .program');
      if (part) gsap.set(part, { clearProps: 'transform,opacity,visibility,clipPath' });
    });
  }

  // ---------- Numbers count up ----------
  function numbers() {
    gsap.utils.toArray('.numbers strong').forEach(function (item) {
      var match = item.textContent.match(/^(\d+)\+$/);
      if (!match) return;
      var count = { value: 0 };
      item.style.minWidth = item.offsetWidth + 'px';
      gsap.to(count, {
        value: Number(match[1]), duration: 1.6, ease: 'power2.out',
        onUpdate: function () { item.textContent = Math.round(count.value) + '+'; },
        scrollTrigger: { trigger: item, start: 'top 90%', once: true }
      });
    });
  }

  // ---------- Depth while scrolling (tablet and desktop) ----------
  function depth() {
    if (!document.querySelector('.hero')) return; // only the home page has these parts
    gsap.to('.hero__bg', { yPercent: 14, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
    gsap.to('.hero__content', { y: -70, opacity: 0, ease: 'none', scrollTrigger: { trigger: '.hero', start: '35% top', end: 'bottom 15%', scrub: true } });
    gsap.utils.toArray('.media').forEach(function (picture) {
      gsap.fromTo(picture, { yPercent: -5 }, { yPercent: 5, ease: 'none', scrollTrigger: { trigger: picture.parentNode, start: 'top bottom', end: 'bottom top', scrub: true } });
    });
    gsap.from('.bts', { clipPath: 'inset(8% 10% 8% 10%)', ease: 'none', scrollTrigger: { trigger: '.bts', start: 'top 95%', end: 'top 30%', scrub: true } });
    gsap.from('.food__photos', { xPercent: 0, scale: 1.08, ease: 'none', scrollTrigger: { trigger: '.food', start: 'top bottom', end: 'bottom 60%', scrub: true } });
  }
})();
