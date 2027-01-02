/* Trident Entertainment - Book Now page: four questions, a call sheet, then WhatsApp or email */
(function () {
  'use strict';
  var form = document.getElementById('call-sheet');
  var fields = form.elements;
  var steps = Array.prototype.slice.call(form.querySelectorAll('.ask__step'));
  var sheet = document.querySelector('.sheet');
  var error = form.querySelector('.ask__error');
  var go = {};
  form.querySelectorAll('[data-go]').forEach(function (button) { go[button.dataset.go] = button; });
  var now = 0;

  // ---------- Answers ----------
  function picked(name) {
    var input = form.querySelector('input[name="' + name + '"]:checked');
    return input ? input.value : '';
  }
  function longDate(value) {
    var p = value.split('-').map(Number);
    return new Date(p[0], p[1] - 1, p[2]).toLocaleDateString('en-IN', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
  }
  function answers() {
    return {
      shoot: picked('shoot'),
      date: fields.flexible.checked ? 'Not fixed yet' : (fields.date.value ? longDate(fields.date.value) : ''),
      place: [picked('place'), fields.area.value.trim()].filter(Boolean).join(', '),
      person: [fields.name.value.trim(), fields.mobile.value.trim()].filter(Boolean).join('\n'),
      notes: fields.notes.value.trim()
    };
  }

  // What is still missing in a step: the field to point at and a message
  function missing(step) {
    var digits = fields.mobile.value.replace(/\D/g, '');
    if (step === 'shoot' && !picked('shoot')) return [null, 'Please pick what we are filming.'];
    if (step === 'date' && !fields.flexible.checked) {
      if (!fields.date.value) return [null, 'Please pick a day, or choose "Date is not fixed yet".'];
      if (fields.date.value < iso(today)) return [null, 'That day has passed. Please pick another one.'];
    }
    if (step === 'place' && !picked('place') && !fields.area.value.trim()) return [fields.area, 'Please pick a place or write the area.'];
    if (step === 'person' && !fields.name.value.trim()) return [fields.name, 'Please enter your name.'];
    if (step === 'person' && (digits.length < 10 || digits.length > 15)) return [fields.mobile, 'Please enter a valid mobile number, at least 10 digits.'];
    return null;
  }

  // ---------- Call sheet ----------
  function fillSheet() {
    var a = answers();
    sheet.querySelectorAll('.sheet__rows button').forEach(function (row) {
      var line = row.querySelector('b');
      var text = a[row.dataset.row || row.dataset.to];
      if (line.textContent !== text) {
        var typing = line.textContent && text.indexOf(line.textContent.slice(0, -1)) === 0;
        line.textContent = text;
        line.classList.remove('is-new');
        if (text && !typing) { void line.offsetWidth; line.classList.add('is-new'); }
      }
      row.classList.toggle('is-now', row.dataset.to === steps[now].dataset.step && !row.dataset.row);
    });
    sheet.classList.toggle('is-ready', steps.every(function (step) { return !missing(step.dataset.step); }));
  }

  // The picture of the picked shoot fills the background
  var backdrop = document.querySelector('.booking__backdrop');
  function paintBackdrop() {
    var input = form.querySelector('input[name="shoot"]:checked');
    var key = input && input.dataset.key;
    backdrop.querySelectorAll('img').forEach(function (img) { img.classList.toggle('is-on', img.dataset.key === key); });
    if (!key || backdrop.querySelector('[data-key="' + key + '"]')) return;
    var img = new Image();
    img.src = 'images/book/' + key + '.webp';
    img.alt = '';
    img.dataset.key = key;
    backdrop.appendChild(img);
    requestAnimationFrame(function () { requestAnimationFrame(function () { paintBackdrop(); }); });
  }

  // ---------- Month ----------
  var month = form.querySelector('.month');
  var days = form.querySelector('.month__days');
  var start = new Date();
  var today = new Date(start.getFullYear(), start.getMonth(), start.getDate());
  var shown = new Date(today.getFullYear(), today.getMonth(), 1);
  var last = new Date(today.getFullYear() + 2, today.getMonth(), 1);
  function iso(d) { return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); }

  function drawMonth(focusOn) {
    var year = shown.getFullYear(), m = shown.getMonth(), count = new Date(year, m + 1, 0).getDate();
    month.querySelector('strong').textContent = shown.toLocaleDateString('en-IN', { month: 'long', year: 'numeric' });
    month.querySelector('[data-move="-1"]').disabled = shown <= today;
    month.querySelector('[data-move="1"]').disabled = shown >= last;
    days.replaceChildren();
    var reach = null;
    for (var i = 1; i <= count; i++) {
      var day = new Date(year, m, i), b = document.createElement('button');
      b.type = 'button';
      b.textContent = i;
      b.dataset.day = iso(day);
      b.setAttribute('aria-label', longDate(iso(day)));
      b.setAttribute('aria-pressed', String(fields.date.value === iso(day) && !fields.flexible.checked));
      b.disabled = day < today;
      b.tabIndex = -1;
      if (i === 1) b.style.gridColumnStart = (day.getDay() + 6) % 7 + 1; // the week starts on Monday
      days.appendChild(b);
      if (!b.disabled && (!reach || b.dataset.day === (focusOn || fields.date.value))) reach = b;
    }
    if (reach) { reach.tabIndex = 0; if (focusOn) reach.focus(); } // one Tab stop, then the arrow keys
  }
  month.addEventListener('click', function (event) {
    var move = event.target.closest('[data-move]'), day = event.target.closest('[data-day]');
    if (move) { shown = new Date(shown.getFullYear(), shown.getMonth() + Number(move.dataset.move), 1); drawMonth(); }
    if (day) { fields.date.value = day.dataset.day; fields.flexible.checked = false; drawMonth(day.dataset.day); changed(); }
  });
  days.addEventListener('keydown', function (event) {
    var by = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[event.key];
    if (!by || !event.target.dataset.day) return;
    event.preventDefault();
    var p = event.target.dataset.day.split('-').map(Number), to = new Date(p[0], p[1] - 1, p[2] + by);
    if (to < today || to >= new Date(last.getFullYear(), last.getMonth() + 1, 1)) return;
    shown = new Date(to.getFullYear(), to.getMonth(), 1);
    drawMonth(iso(to));
  });

  // ---------- Steps ----------
  function tell(problem) {
    form.querySelectorAll('[aria-invalid]').forEach(function (field) { field.removeAttribute('aria-invalid'); });
    error.textContent = problem ? problem[1] : '';
    if (problem && problem[0]) { problem[0].setAttribute('aria-invalid', 'true'); problem[0].focus(); }
  }
  function show(index, quiet) {
    form.style.setProperty('--way', index < now ? -1 : 1);
    now = index;
    steps.forEach(function (step, i) { step.classList.toggle('is-now', i === now); });
    go.back.hidden = now === 0;
    go.next.hidden = now === steps.length - 1;
    go.send.hidden = go.email.hidden = !go.next.hidden;
    tell(null);
    fillSheet();
    if (quiet) return;
    form.classList.add('is-moving');
    steps[now].querySelector('legend').focus({ preventScroll: true });
    var top = form.getBoundingClientRect().top;
    if (top < 70 || top > window.innerHeight * 0.6) window.scrollTo({ top: window.scrollY + top - 96 });
    if (window.ScrollTrigger) ScrollTrigger.refresh();
  }
  function changed() { tell(null); fillSheet(); paintBackdrop(); }

  form.addEventListener('input', function (event) {
    if (event.target === fields.flexible) { if (fields.flexible.checked) fields.date.value = ''; drawMonth(); }
    changed();
  });
  go.back.addEventListener('click', function () { show(now - 1); });
  function next() {
    var problem = missing(steps[now].dataset.step);
    if (problem) tell(problem); else show(now + 1);
  }
  go.next.addEventListener('click', next);
  sheet.addEventListener('click', function (event) {
    var row = event.target.closest('[data-to]');
    if (!row) return;
    show(steps.findIndex(function (step) { return step.dataset.step === row.dataset.to; }));
    if (row.dataset.row === 'notes') fields.notes.focus({ preventScroll: true });
  });

  // ---------- Send ----------
  function complete() { // opens the first step that still needs an answer
    for (var i = 0; i < steps.length; i++) {
      var problem = missing(steps[i].dataset.step);
      if (!problem) continue;
      if (i !== now) show(i);
      tell(problem);
      return false;
    }
    return true;
  }
  function message() {
    var a = answers();
    return 'Hello Trident, I would like to book a shoot.\n\nShoot: ' + a.shoot + '\nDate: ' + a.date + '\nPlace: ' + a.place +
      '\nName: ' + fields.name.value.trim() + '\nMobile: ' + fields.mobile.value.trim() + (a.notes ? '\nNotes: ' + a.notes : '');
  }
  function open(address, newTab) {
    var link = document.createElement('a');
    link.href = address;
    if (newTab) { link.target = '_blank'; link.rel = 'noopener'; }
    document.body.appendChild(link);
    link.click();
    link.remove();
  }
  form.addEventListener('submit', function (event) {
    event.preventDefault();
    if (now < steps.length - 1) return next(); // Enter in a text field moves on
    if (!complete()) return;
    open('https://wa.me/' + form.dataset.whatsapp + '?text=' + encodeURIComponent(message()), true);
    go.send.textContent = 'Open WhatsApp again';
  });
  go.email.addEventListener('click', function () {
    if (!complete()) return;
    open('mailto:' + form.dataset.email + '?subject=' + encodeURIComponent('Shoot booking: ' + answers().shoot) + '&body=' + encodeURIComponent(message()), false);
  });

  // ---------- Start ----------
  function fromLink() { // book-now.php#wedding
    var key = location.hash.slice(1);
    var input = /^[a-z-]+$/.test(key) && form.querySelector('[data-key="' + key + '"]');
    if (input) { input.checked = true; changed(); }
  }
  form.classList.add('is-steps');
  form.querySelector('.ask__date').hidden = true;
  form.querySelector('.ask__date').style.display = 'none';
  month.hidden = false;
  drawMonth();
  show(0, true);
  paintBackdrop();
  fromLink();
  window.addEventListener('hashchange', fromLink);

  // The round WhatsApp button steps aside while the form is on screen
  var whatsapp = document.querySelector('.whatsapp');
  if ('IntersectionObserver' in window) new IntersectionObserver(function (entries) {
    whatsapp.classList.toggle('is-away', entries[0].isIntersecting);
  }).observe(form);
})();
