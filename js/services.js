/* Trident Entertainment - Services page */
(function () {
  'use strict';
  var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function one(selector) { return document.querySelector(selector); }
  function all(selector) { return Array.prototype.slice.call(document.querySelectorAll(selector)); }

  // Short silent videos: each one loads and plays only while it is on screen.
  if (!still && 'IntersectionObserver' in window) {
    var watcher = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return entry.target.pause();
        var started = entry.target.play();
        if (started) started.catch(function () {}); // the picture stays if the phone blocks autoplay
      });
    }, { rootMargin: '150px 0px' });
    all('video[data-loop]').forEach(function (video) { watcher.observe(video); });
  }

  // ---------- Photography: the shutter closes, the picture changes, the focus box moves ----------
  var view = one('.finder__view');
  var focusBox = one('.finder__focus');
  var shutter;
  all('.finder__buttons button').forEach(function (button) {
    button.addEventListener('click', function () {
      if (button.getAttribute('aria-pressed') === 'true') return;
      all('.finder__buttons button').forEach(function (other) { other.setAttribute('aria-pressed', String(other === button)); });
      clearTimeout(shutter);
      if (!still) view.classList.add('is-closing');
      shutter = setTimeout(function () {
        all('.finder__view img').forEach(function (picture) {
          var active = picture.dataset.shot === button.dataset.shot;
          picture.classList.toggle('is-active', active);
          picture.setAttribute('aria-hidden', String(!active));
          if (active) {
            var at = picture.dataset.focus.split(' ');
            focusBox.style.left = at[0];
            focusBox.style.top = at[1];
          }
        });
        view.classList.remove('is-closing');
      }, still ? 0 : 150);
    });
  });
  all('.finder__view img:not(.is-active)').forEach(function (picture) { picture.setAttribute('aria-hidden', 'true'); });

  // ---------- Build your shoot: the WhatsApp message follows the picks ----------
  var send = one('.build__send');
  var note = one('.build__note');
  var hello = note.textContent;
  function write() {
    var picks = all('.build__chips input:checked').map(function (box) { return box.value; });
    var message = 'Hello Trident, I would like to book:' + (picks.length ? '\n- ' + picks.join('\n- ') : ' a shoot');
    send.href = 'https://wa.me/918087881263?text=' + encodeURIComponent(message);
    note.textContent = picks.length ? picks.length + ' picked. Your message is ready in WhatsApp.' : hello;
  }
  one('.build__form').addEventListener('change', write);
  one('.build__form').addEventListener('submit', function (event) { event.preventDefault(); });
  write(); // the browser may bring back old picks

  // ---------- Everything below needs GSAP and is skipped when motion is turned off ----------
  if (still || !window.gsap || !window.ScrollTrigger) return;

  // The slate claps shut
  gsap.timeline({ delay: 0.5 })
    .set('.slate__stick', { rotation: -24 })
    .to('.slate__stick', { rotation: -28, duration: 0.35, ease: 'power1.out' })
    .to('.slate__stick', { rotation: 0, duration: 0.16, ease: 'power4.in' })
    .fromTo('.slate__board', { y: 0 }, { y: 7, duration: 0.05, yoyo: true, repeat: 3 })
    .fromTo('.slate__video', { filter: 'brightness(2.4)' }, { filter: 'brightness(1)', duration: 0.9, ease: 'power2.out', clearProps: 'filter' }, '<');
  gsap.set('.slate__stick', { rotation: -24 });

  // Commercial ads: the clock runs from 60 to 0
  (function () {
    var section = one('.ads');
    var clock = one('.ads__clock');
    var steps = all('.ads__steps li');
    section.classList.add('is-ready');
    function show(progress) {
      var left = Math.round(60 * (1 - Math.min(progress / 0.92, 1)));
      clock.textContent = '0:' + (left < 10 ? '0' : '') + left;
      steps.forEach(function (step, i) { step.classList.toggle('is-on', progress >= i * 0.32); });
    }
    show(0);
    ScrollTrigger.create({
      trigger: section, start: 'top top', end: 'bottom bottom', scrub: true,
      onUpdate: function (self) { show(self.progress); },
      onRefresh: function (self) { show(self.progress); }
    });
  })();

  // Films: the slices slide into one picture, then the video starts to show
  (function () {
    var frame = one('.cut__strips');
    var shifts = [-26, 18, -12, 30, -20, 14, -30];
    frame.classList.add('is-apart');
    gsap.fromTo('.cut__strips i', { yPercent: function (i) { return shifts[i]; } }, {
      yPercent: 0, ease: 'none',
      scrollTrigger: {
        trigger: frame, start: 'top 90%', end: 'center 52%', scrub: true,
        onUpdate: function (self) { frame.classList.toggle('is-apart', self.progress < 0.995); }
      }
    });
  })();

  // Corporate: the screen tilts up
  gsap.fromTo('.stage__screen', { rotationX: 42, scale: 0.82 }, {
    rotationX: 0, scale: 1, ease: 'none',
    scrollTrigger: { trigger: '.stage__view', start: 'top 95%', end: 'center 55%', scrub: true }
  });

  // Weddings: pictures move at different speeds
  gsap.matchMedia().add('(min-width: 701px)', function () {
    [['.vows__cliff', 30], ['.vows__dog', -70], ['.vows__dance', 50], ['.vows__haldi', -90]].forEach(function (item) {
      gsap.fromTo(item[0], { y: -item[1] }, { y: item[1], ease: 'none', scrollTrigger: { trigger: item[0], start: 'top bottom', end: 'bottom top', scrub: true } });
    });
  });

  // Events: walk through the arches. The stage shows inside the smallest arch, which grows with the tunnel.
  (function () {
    var section = one('.walk');
    var screen = one('.walk__screen');
    var tunnel = one('.walk__tunnel');
    var stage = one('.walk__stage');
    section.classList.add('is-ready');
    function show(progress) {
      var wide = Math.max(screen.clientWidth, screen.clientHeight * 1400 / 932); // drawn width of the photo
      var x = screen.clientWidth / 2 + wide * 0.011;
      var y = screen.clientHeight * 0.5;
      var walk = Math.min(progress / 0.8, 1);
      var far = Math.hypot(screen.clientWidth, screen.clientHeight) / 2 * 1.08;
      var zoom = Math.pow(far / (wide * 0.068), walk);
      tunnel.style.transformOrigin = x + 'px ' + y + 'px';
      tunnel.style.transform = 'scale(' + zoom + ')';
      stage.style.clipPath = 'circle(' + wide * 0.068 * zoom + 'px at ' + x + 'px ' + y + 'px)';
      stage.style.transformOrigin = x + 'px ' + y + 'px';
      stage.style.opacity = Math.min(walk * 5, 1);
    }
    show(0);
    ScrollTrigger.create({
      trigger: section, start: 'top top', end: 'bottom bottom', scrub: true,
      onUpdate: function (self) { show(self.progress); },
      onRefresh: function (self) { show(self.progress); }
    });
  })();

  // Plain parts rise into place
  var parts = '.cut__text > div, .stage__head p, .stage__uses > div, .vows__text p, .vows__text li, .crewlist li, .crewlist__photos img, .finder__view, .finder__buttons button, .build__chips label';
  gsap.set(parts, { y: 34, autoAlpha: 0 });
  ScrollTrigger.batch(parts, {
    start: 'top 92%', once: true,
    onEnter: function (batch) { gsap.to(batch, { y: 0, autoAlpha: 1, stagger: 0.06, duration: 0.8, clearProps: 'transform,opacity,visibility' }); }
  });
  document.addEventListener('focusin', function (event) {
    var part = event.target.closest(parts);
    if (part) gsap.set(part, { clearProps: 'transform,opacity,visibility' });
  });
  ScrollTrigger.sort();
  ScrollTrigger.refresh();
})();
