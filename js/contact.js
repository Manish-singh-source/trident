/* Trident Entertainment - Contact page */
(function () {
  'use strict';
  var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function one(selector) { return document.querySelector(selector); }
  function all(selector) { return Array.prototype.slice.call(document.querySelectorAll(selector)); }

  // ---------- The sign: lit from Monday to Saturday during working hours, always in Pune time ----------
  var studio = one('.studio');
  var box = one('.sign__box');
  var status = one('.studio__status');
  var opens = Number(studio.dataset.opens), closes = Number(studio.dataset.closes);
  function hour(h) { return (h % 12 || 12) + (h < 12 ? ' AM' : ' PM'); }

  function readClock(now) {
    var pune = new Date(now + 330 * 60000); // India is 5 hours 30 minutes ahead of UTC, all year
    var day = pune.getUTCDay(), h = pune.getUTCHours(), m = pune.getUTCMinutes();
    var time = (h % 12 || 12) + ':' + (m < 10 ? '0' : '') + m + (h < 12 ? ' AM' : ' PM');
    var open = day !== 0 && h >= opens && h < closes;
    var back;
    if (day !== 0 && h < opens) back = 'today';
    else if (day === 6) back = 'on Monday';
    else back = 'tomorrow';
    return {
      open: open,
      text: 'It is ' + time + ' in Pune. ' + (open ? 'We are at the studio until ' + hour(closes) + '.' : 'We are back ' + back + ' at ' + hour(opens) + '. WhatsApp us any time.')
    };
  }
  function setSign() {
    var state = readClock(Date.now());
    studio.classList.toggle('is-open', state.open);
    studio.classList.toggle('is-closed', !state.open);
    box.textContent = state.open ? 'Open' : 'Closed';
    if (status.textContent !== state.text) status.textContent = state.text;
  }
  setSign();
  setInterval(setSign, 15000);

  // ---------- Copy buttons ----------
  var note = one('.dial__note');
  all('[data-copy]').forEach(function (button) {
    var label = button.textContent, timer;
    button.addEventListener('click', function () {
      function say(text) {
        button.textContent = text;
        note.textContent = text === 'Copied' ? 'Copied: ' + button.dataset.copy : '';
        clearTimeout(timer);
        timer = setTimeout(function () { button.textContent = label; note.textContent = ''; }, 2500);
      }
      function byHand() { // older browsers, and pages opened from a folder
        var area = document.createElement('textarea');
        area.value = button.dataset.copy;
        area.style.cssText = 'position:fixed;opacity:0';
        document.body.appendChild(area);
        area.select();
        var done = false;
        try { done = document.execCommand('copy'); } catch (error) {}
        area.remove();
        button.focus();
        say(done ? 'Copied' : 'Could not copy');
      }
      if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(button.dataset.copy).then(function () { say('Copied'); }, byHand);
      else byHand();
    });
  });

  // ---------- Map: Google loads only after the visitor asks for it ----------
  one('.visit__show').addEventListener('click', function () {
    var map = document.createElement('iframe');
    map.src = 'https://maps.google.com/maps?q=' + encodeURIComponent('Porwal Road, near Cafe Durga, Pune 411047') + '&z=16&output=embed';
    map.title = 'Map of Porwal Road, Pune';
    map.tabIndex = 0;
    one('.visit__map').appendChild(map);
    this.remove();
    map.focus({ preventScroll: true });
    if (window.ScrollTrigger) ScrollTrigger.refresh();
  });

  // ---------- Everything below is motion ----------
  if (still) return;
  var video = one('.studio__video');
  if ('IntersectionObserver' in window) new IntersectionObserver(function (entries) {
    if (!entries[0].isIntersecting) return video.pause();
    var started = video.play();
    if (started) started.catch(function () {});
  }).observe(video);
  if (!window.gsap || !window.ScrollTrigger) return;

  // The sign swings in and the light flickers on
  gsap.timeline()
    .fromTo('.sign', { rotation: 7 }, { rotation: 0, duration: 3.2, ease: 'elastic.out(1, 0.22)' }, 0.2);
  if (studio.classList.contains('is-open')) {
    [0, 500, 580, 800, 860, 1300].forEach(function (time, i) {
      setTimeout(function () { studio.classList.toggle('is-open', i % 2 === 1); if (i === 5) setSign(); }, time);
    });
  }

  // The number rolls into place like an old counter
  all('.dial__digit').forEach(function (cell, i) {
    var digit = Number(cell.dataset.digit);
    cell.innerHTML = '<span class="dial__strip">' + '01234567890123456789'.slice(0, digit + 11).replace(/\d/g, '<i>$&</i>') + '</span>';
    var strip = cell.firstChild, count = digit + 11;
    gsap.fromTo(strip, { yPercent: 0 }, {
      yPercent: -100 * (count - 1) / count, duration: 1.3 + i * 0.09, ease: 'power3.inOut',
      scrollTrigger: { trigger: '.dial__number', start: 'top 92%', once: true }
    });
  });

  // Messages pop up one by one
  gsap.from('.chat__bubbles a', {
    scale: 0.6, autoAlpha: 0, stagger: 0.16, duration: 0.55, ease: 'back.out(1.6)', clearProps: 'transform,opacity,visibility',
    scrollTrigger: { trigger: '.chat__bubbles', start: 'top 82%', once: true }
  });

  // The steps light up on the way to the studio
  ScrollTrigger.create({
    trigger: '.visit__steps', start: 'top 78%', end: 'bottom 55%', scrub: true,
    onUpdate: function (self) {
      all('.visit__steps li').forEach(function (step, i) { step.classList.toggle('is-lit', self.progress >= i * 0.3 + 0.02); });
    }
  });
})();
