/* Trident Entertainment - About Us page */
(function () {
  'use strict';
  var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Short silent videos: each one loads and plays only while it is on screen.
  // Visitors who turned off motion see the picture instead.
  if (!still && 'IntersectionObserver' in window) {
    var watcher = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return entry.target.pause();
        var started = entry.target.play();
        if (started) started.catch(function () {}); // the picture stays if the phone blocks autoplay
      });
    }, { rootMargin: '150px 0px' });
    document.querySelectorAll('video[data-loop]').forEach(function (video) { watcher.observe(video); });
  }

  if (still || !window.gsap || !window.ScrollTrigger || !window.SplitText) return;

  // ---------- Opening: the video shows through the letters, and the trident grows until it fills the screen ----------
  // The trident that stands in for the letter I. Units are the font size: x from its centre, y from the baseline.
  function tridentShape() {
    var path = new Path2D();
    // left and right halves mirror each other: side is 1, then -1
    function x(side, value) { return side * value; }
    path.moveTo(0, -1);
    [1, -1].forEach(function (side) {
      var steps = [
        ['L', 0.085, -0.79], ['L', 0.038, -0.81],                   // spear head
        ['L', 0.038, -0.23],                                        // shaft
        ['Q', 0.15, -0.22, 0.15, -0.38],                            // inside of the fork
        ['L', 0.15, -0.67], ['L', 0.115, -0.65],
        ['Q', 0.18, -0.76, 0.215, -0.91],                           // side prong tip
        ['Q', 0.25, -0.76, 0.243, -0.6],
        ['L', 0.235, -0.36],
        ['C', 0.23, -0.17, 0.14, -0.11, 0.036, -0.11],              // outside of the fork
        ['L', 0.028, 0.09], ['L', 0.058, 0.08], ['L', 0, 0.29]      // tail
      ];
      if (side === 1) {
        steps.forEach(function (s) {
          if (s[0] === 'L') path.lineTo(x(side, s[1]), s[2]);
          else if (s[0] === 'Q') path.quadraticCurveTo(x(side, s[1]), s[2], x(side, s[3]), s[4]);
          else path.bezierCurveTo(x(side, s[1]), s[2], x(side, s[3]), s[4], x(side, s[5]), s[6]);
        });
        return;
      }
      // the left half runs backwards, from the tail up to the spear head
      for (var i = steps.length - 1; i > 0; i--) {
        var s = steps[i], to = steps[i - 1].slice(-2);
        if (s[0] === 'L') path.lineTo(x(side, to[0]), to[1]);
        else if (s[0] === 'Q') path.quadraticCurveTo(x(side, s[1]), s[2], x(side, to[0]), to[1]);
        else path.bezierCurveTo(x(side, s[3]), s[4], x(side, s[1]), s[2], x(side, to[0]), to[1]);
      }
    });
    path.closePath();
    return path;
  }

  function opening() {
    var section = document.querySelector('.opening');
    var screen = section.querySelector('.opening__screen');
    var canvas = section.querySelector('.opening__letters');
    var pen = canvas.getContext('2d');
    var start = section.querySelector('.opening__start');
    var end = section.querySelector('.opening__end');
    var progress = 0, width, height, lines, size, fork, focus, biggest;
    var trident = tridentShape();
    var space = 0.5; // room the trident takes between R and D, in font sizes

    function font(px) { pen.font = '600 ' + px + 'px Cinzel, Georgia, serif'; }

    function measure() {
      var ratio = Math.min(window.devicePixelRatio || 1, 2);
      width = screen.clientWidth;
      height = screen.clientHeight;
      canvas.width = width * ratio;
      canvas.height = height * ratio;
      pen.setTransform(ratio, 0, 0, ratio, 0, 0);
      // one row on every screen; phones get slimmer side margins so the word stays large
      font(100);
      var widest = pen.measureText('TR').width + space * 100 + pen.measureText('DENT').width;
      size = Math.min(width * (width < 700 ? 0.94 : 0.9) / widest * 100, height * 0.62);
      font(size);
      var first = pen.measureText('TR').width + space * size;
      var y = (height + size * 0.7) / 2;
      var x = (width - first - pen.measureText('DENT').width) / 2;
      lines = [{ text: 'TR', x: x, y: y }, { text: 'DENT', x: x + first, y: y }];
      fork = { x: x + first - space * size / 2, y: y };
      // the middle of the trident's shaft
      focus = { x: fork.x, y: y - size * 0.52 };
      biggest = Math.max(width, height * 0.3) / 2 / (size * 0.038) * 1.2;
    }

    function draw() {
      var zoom = Math.min(progress / 0.72, 1);
      pen.clearRect(0, 0, width, height);
      if (zoom < 1) {
        var scale = Math.pow(biggest, zoom * zoom * (3 - 2 * zoom));
        var move = Math.min(zoom * 1.6, 1);
        pen.fillStyle = '#07090c';
        pen.fillRect(0, 0, width, height);
        pen.save();
        pen.translate(focus.x + (width / 2 - focus.x) * move, focus.y + (height / 2 - focus.y) * move);
        pen.scale(scale, scale);
        pen.translate(-focus.x, -focus.y);
        font(size);
        // a thin edge keeps the letters readable over dark shots; the cut-out then removes its inner half
        pen.strokeStyle = 'rgba(190, 220, 245, ' + 0.7 * Math.max(0, 1 - zoom * 3) + ')';
        pen.lineWidth = 3 / scale;
        lines.forEach(function (line) { pen.strokeText(line.text, line.x, line.y); });
        pen.globalCompositeOperation = 'destination-out';
        lines.forEach(function (line) { pen.fillText(line.text, line.x, line.y); });
        // the trident: same edge and cut-out, drawn in font-size units
        pen.translate(fork.x, fork.y);
        pen.scale(size, size);
        pen.globalCompositeOperation = 'source-over';
        pen.lineWidth = 3 / scale / size;
        pen.stroke(trident);
        pen.globalCompositeOperation = 'destination-out';
        pen.fill(trident);
        pen.restore();
      }
      var arrive = Math.max(0, Math.min((progress - 0.66) / 0.2, 1));
      start.style.opacity = Math.max(0, 1 - progress * 8);
      end.style.opacity = arrive;
      end.style.transform = 'translateY(' + (1 - arrive) * 40 + 'px)';
      screen.style.setProperty('--shade', arrive);
    }

    section.classList.add('is-ready');
    measure();
    draw();
    ScrollTrigger.create({
      trigger: section, start: 'top top', end: 'bottom bottom', scrub: true,
      onUpdate: function (self) { progress = self.progress; draw(); },
      onRefresh: function (self) { progress = self.progress; measure(); draw(); }
    });
  }

  // ---------- The words light up one after another ----------
  function words() {
    var split = SplitText.create('.words__text', { type: 'words' });
    gsap.from(split.words, {
      opacity: 0.2, stagger: 0.1, ease: 'none',
      scrollTrigger: { trigger: '.words__text', start: 'top 80%', end: 'bottom 45%', scrub: true }
    });
  }

  // ---------- Film strip: moves sideways while the page scrolls down (wide screens) ----------
  function reel() {
    var section = document.querySelector('.reel');
    var strip = section.querySelector('.reel__strip');
    function distance() { return Math.max(0, strip.offsetWidth - document.documentElement.clientWidth); }
    function fit() { section.style.height = window.innerHeight + distance() + 'px'; }
    section.classList.add('is-ready');
    fit();
    ScrollTrigger.addEventListener('refreshInit', fit);
    gsap.to(strip, {
      x: function () { return -distance(); }, ease: 'none',
      scrollTrigger: { trigger: section, start: 'top top', end: 'bottom bottom', scrub: true, invalidateOnRefresh: true }
    });
    return function () {
      ScrollTrigger.removeEventListener('refreshInit', fit);
      section.classList.remove('is-ready');
      section.style.height = '';
    };
  }

  // ---------- Two rows of pictures move in opposite directions ----------
  function frames() {
    gsap.utils.toArray('.frames__row').forEach(function (row, i) {
      gsap.fromTo(row, { x: i ? -60 : 0 }, {
        x: function () { return (i ? 1 : -1) * window.innerWidth * 0.35; }, ease: 'none',
        scrollTrigger: { trigger: '.frames__rows', start: 'top bottom', end: 'bottom top', scrub: true, invalidateOnRefresh: true }
      });
    });
    gsap.from('.festival', { clipPath: 'inset(10% 8% 10% 8%)', ease: 'none', scrollTrigger: { trigger: '.festival', start: 'top 95%', end: 'top 20%', scrub: true } });
    // a card gets darker while the next one covers it
    gsap.utils.toArray('.craft__card').forEach(function (card, i, cards) {
      if (!cards[i + 1]) return;
      gsap.to(card, { scale: 0.95, opacity: 0.45, ease: 'none', scrollTrigger: { trigger: cards[i + 1], start: 'top 80%', end: 'top 96px', scrub: true } });
    });
  }

  document.fonts.load('600 100px Cinzel').catch(function () {}).then(function () {
    opening();
    words();
    gsap.matchMedia().add('(min-width: 1001px) and (min-height: 560px)', reel);
    gsap.matchMedia().add('(min-width: 1001px)', frames);
    ScrollTrigger.sort();
    ScrollTrigger.refresh();
  });
})();
