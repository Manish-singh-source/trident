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

  // ---------- Opening: the video shows through the letters, and the I grows until it fills the screen ----------
  function opening() {
    var section = document.querySelector('.opening');
    var screen = section.querySelector('.opening__screen');
    var canvas = section.querySelector('.opening__letters');
    var pen = canvas.getContext('2d');
    var start = section.querySelector('.opening__start');
    var end = section.querySelector('.opening__end');
    var progress = 0, width, height, lines, size, focus, biggest;

    function font(px) { pen.font = '600 ' + px + 'px Cinzel, Georgia, serif'; }

    function measure() {
      var ratio = Math.min(window.devicePixelRatio || 1, 2);
      width = screen.clientWidth;
      height = screen.clientHeight;
      canvas.width = width * ratio;
      canvas.height = height * ratio;
      pen.setTransform(ratio, 0, 0, ratio, 0, 0);
      var words = width < 700 ? ['TRI', 'DENT'] : ['TRIDENT'];
      font(100);
      var widest = Math.max.apply(null, words.map(function (word) { return pen.measureText(word).width; }));
      size = Math.min(width * 0.9 / widest * 100, height * 0.62);
      font(size);
      var cap = size * 0.7, gap = size * 0.92;
      var top = (height - cap - gap * (words.length - 1)) / 2;
      lines = words.map(function (word, i) {
        return { text: word, x: (width - pen.measureText(word).width) / 2, y: top + cap + gap * i };
      });
      // the middle of the letter I
      focus = {
        x: lines[0].x + pen.measureText('TRI').width - pen.measureText('I').width / 2,
        y: lines[0].y - cap / 2
      };
      biggest = Math.max(width, height * 0.3) / 2 / (size * 0.04) * 1.2;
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
