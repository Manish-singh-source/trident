/* Trident Entertainment - used on every page. Each part runs only where its section is on the page. */
(function () {
  'use strict';

  // Mobile menu
  var menuButton = document.querySelector('.menu-button');
  var menu = document.getElementById('menu');

  function setMenu(open) {
    menu.classList.toggle('is-open', open);
    menuButton.setAttribute('aria-expanded', String(open));
  }
  menuButton.addEventListener('click', function () {
    setMenu(!menu.classList.contains('is-open'));
  });
  menu.addEventListener('click', function (event) {
    if (event.target.closest('a')) setMenu(false);
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && menu.classList.contains('is-open')) {
      setMenu(false);
      menuButton.focus();
    }
  });

  // Banner video: plays only while the banner is on screen, and not when the visitor turned off motion
  var banner = document.getElementById('banner-video');
  if (!banner) {
    // no banner video on this page
  } else if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    banner.removeAttribute('autoplay');
    banner.pause();
  } else if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      if (entries[0].isIntersecting) {
        var started = banner.play();
        if (started) started.catch(function () {}); // the picture stays if the phone blocks autoplay
      } else {
        banner.pause();
      }
    }).observe(banner);
  }

  // Video popup. YouTube does not play inside a page opened straight from a folder,
  // so in that case the link opens YouTube in a new tab instead.
  var player = document.getElementById('player');
  var frame = player.querySelector('.player__frame');
  var canPopup = location.protocol !== 'file:' && typeof player.showModal === 'function';

  // Keeps the page still behind the popup, without a jump when the scrollbar goes away
  function lockPage(locked) {
    var bar = window.innerWidth - document.documentElement.clientWidth;
    document.body.style.paddingRight = locked && bar ? bar + 'px' : '';
    document.documentElement.style.overflow = locked ? 'hidden' : '';
  }

  document.addEventListener('click', function (event) {
    var link = event.target.closest('a[data-video]');
    if (!link || !canPopup || event.ctrlKey || event.metaKey || event.shiftKey) return;
    event.preventDefault();
    var iframe = document.createElement('iframe');
    iframe.src = 'https://www.youtube-nocookie.com/embed/' + link.dataset.video + '?autoplay=1&rel=0';
    iframe.title = link.dataset.title || 'Video';
    iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    iframe.allowFullscreen = true;
    iframe.referrerPolicy = 'strict-origin-when-cross-origin';
    frame.replaceChildren(iframe);
    lockPage(true);
    player.showModal();
    document.dispatchEvent(new Event('popup:open'));
  });
  player.querySelector('.player__close').addEventListener('click', function () { player.close(); });
  player.addEventListener('click', function (event) { if (event.target === player) player.close(); });
  player.addEventListener('close', function () {
    frame.replaceChildren();
    lockPage(false);
    document.dispatchEvent(new Event('popup:close'));
  });

  // Services: the picture changes with the service under the pointer
  var servicePictures = document.querySelectorAll('.services__media img');
  document.querySelectorAll('.services__list a').forEach(function (row, index) {
    function show() {
      servicePictures.forEach(function (picture, i) { picture.classList.toggle('is-active', i === index + 1); });
    }
    row.addEventListener('pointerenter', show);
    row.addEventListener('focus', show);
  });

  // On a wide screen the picture also follows the row in the middle of the screen while scrolling
  if ('IntersectionObserver' in window) {
    var serviceRows = document.querySelectorAll('.services__list a');
    var rowWatcher = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting || !window.matchMedia('(min-width: 1001px) and (min-height: 640px)').matches) return;
        serviceRows.forEach(function (row, index) {
          row.classList.toggle('is-current', row === entry.target);
          if (row === entry.target) servicePictures.forEach(function (picture, i) { picture.classList.toggle('is-active', i === index + 1); });
        });
      });
    }, { rootMargin: '-50% 0px -50% 0px' });
    serviceRows.forEach(function (row) { rowWatcher.observe(row); });
  }

  // Top bar: gets a background after the banner starts to move, hides on the way down, returns on the way up
  var header = document.getElementById('site-header');
  var lastY = window.scrollY;
  function updateHeader() {
    var y = window.scrollY;
    header.classList.toggle('is-solid', y > 60);
    if (Math.abs(y - lastY) > 6) {
      header.classList.toggle('is-hidden', y > lastY && y > 500 && !menu.classList.contains('is-open'));
      lastY = y;
    }
  }
  window.addEventListener('scroll', updateHeader, { passive: true });
  header.addEventListener('focusin', function () { header.classList.remove('is-hidden'); });
  updateHeader();

  // Menu: marks the section on screen. The WhatsApp button steps aside in the contact section.
  if ('IntersectionObserver' in window) {
    var links = menu.querySelectorAll('a[href^="#"]:not(.button)');
    var watcher = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        links.forEach(function (link) {
          if (link.hash !== '#' + entry.target.id) return;
          if (entry.isIntersecting) link.setAttribute('aria-current', 'true');
          else link.removeAttribute('aria-current');
        });
      });
    }, { rootMargin: '-45% 0px -54% 0px' });
    ['work', 'films', 'services', 'about'].forEach(function (id) {
      var section = document.getElementById(id);
      if (section) watcher.observe(section);
    });
    var whatsapp = document.querySelector('.whatsapp');
    var contact = document.getElementById('contact') || document.querySelector('.closing');
    if (contact) new IntersectionObserver(function (entries) {
      whatsapp.classList.toggle('is-away', entries[0].isIntersecting);
    }, { threshold: 0.2 }).observe(contact);
  }

  // Booking form
  (function () {
  var form = document.getElementById('booking-form');
  if (!form) return;

  // Clicking a service selects it in the form
  var note = document.getElementById('form-note');
  var noteText = note.textContent;
  document.querySelectorAll('[data-service]').forEach(function (link) {
    link.addEventListener('click', function () {
      form.elements.service.value = link.dataset.service;
      note.classList.remove('is-error');
      note.textContent = link.dataset.service + ' is selected. Fill in your name and number.';
    });
  });

  // Booking form: checks the details, then opens WhatsApp with the message ready
  function showError(field, message) {
    field.setAttribute('aria-invalid', 'true');
    note.textContent = message;
    note.classList.add('is-error');
    field.focus();
  }
  form.addEventListener('submit', function (event) {
    event.preventDefault();
    var name = form.elements.name;
    var mobile = form.elements.mobile;
    name.removeAttribute('aria-invalid');
    mobile.removeAttribute('aria-invalid');
    note.textContent = noteText;
    note.classList.remove('is-error');

    if (!name.value.trim()) return showError(name, 'Please enter your name.');
    var digits = mobile.value.replace(/\D/g, '');
    if (digits.length < 10 || digits.length > 15) return showError(mobile, 'Please enter a valid mobile number, at least 10 digits.');

    var message = 'Hello Trident, I would like to book.\n' +
      'Name: ' + name.value.trim() + '\n' +
      'Mobile: ' + mobile.value.trim() + '\n' +
      'Service: ' + form.elements.service.value;
    window.open('https://wa.me/' + form.dataset.whatsapp + '?text=' + encodeURIComponent(message), '_blank', 'noopener');
    note.textContent = 'WhatsApp is open in a new tab. Press send there to reach us.';
  });
  })();

  // Food photos: a click opens the photo large, with previous and next
  (function () {
    var box = document.getElementById('lightbox');
    var row = document.querySelector('.food__photos');
    if (!box || !row || typeof box.showModal !== 'function') return;
    var image = box.querySelector('.lightbox__image');
    var count = box.querySelector('.lightbox__count');
    // read before the auto scroll adds its copies
    var photos = Array.prototype.map.call(row.querySelectorAll('img'), function (photo) {
      photo.tabIndex = 0;
      photo.setAttribute('role', 'button');
      return photo;
    });
    var current = 0, startX = null;

    function show(index) {
      current = (index + photos.length) % photos.length;
      image.src = photos[current].src;
      image.alt = photos[current].alt;
      count.textContent = (current + 1) + ' / ' + photos.length;
    }
    function open(target) {
      var photo = target.closest('img');
      if (!photo) return;
      // a copy in the row has the same file as its original
      show(photos.map(function (p) { return p.src; }).indexOf(photo.src));
      lockPage(true);
      box.showModal();
      document.dispatchEvent(new Event('popup:open'));
    }
    row.addEventListener('click', function (event) { open(event.target); });
    row.addEventListener('keydown', function (event) {
      if (event.key !== 'Enter' && event.key !== ' ') return;
      event.preventDefault();
      open(event.target);
    });
    box.addEventListener('click', function (event) {
      var step = event.target.closest('[data-step]');
      if (step) show(current + Number(step.dataset.step));
      else if (event.target === box || event.target.closest('[data-close]')) box.close();
    });
    box.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowLeft') show(current - 1);
      if (event.key === 'ArrowRight') show(current + 1);
    });
    // swipe on phones
    box.addEventListener('touchstart', function (event) { startX = event.touches[0].clientX; }, { passive: true });
    box.addEventListener('touchend', function (event) {
      var moved = startX === null ? 0 : event.changedTouches[0].clientX - startX;
      if (Math.abs(moved) > 50) show(current + (moved < 0 ? 1 : -1));
      startX = null;
    });
    box.addEventListener('close', function () {
      lockPage(false);
      document.dispatchEvent(new Event('popup:close'));
    });
  })();

  // Food photos: the row scrolls on its own and starts again without a jump. It waits while the visitor
  // points at it or touches it, and stays still for visitors who turned off motion.
  (function () {
    var row = document.querySelector('.food__photos');
    if (!row || !('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var photos = Array.prototype.slice.call(row.children);
    var copy;

    // Copies of the photos fill the row, so there is always a next one to show
    function addCopies() {
      var first;
      photos.forEach(function (photo) {
        var clone = photo.cloneNode(true);
        clone.alt = '';
        clone.removeAttribute('tabindex');
        clone.removeAttribute('role');
        clone.setAttribute('aria-hidden', 'true');
        clone.loading = 'eager';
        row.appendChild(clone);
        first = first || clone;
      });
      copy = copy || first;
    }
    function loopWidth() { return copy.offsetLeft - photos[0].offsetLeft; }
    addCopies();
    for (var i = 0; i < 4 && row.scrollWidth - row.clientWidth < loopWidth(); i++) addCopies();

    var speed = 40; // pixels per second
    var position = 0, written = 0, last = 0, frame = 0;
    var visible = false, hover = false, touch = false, popup = false, timer;

    function step(time) {
      // the visitor swiped: carry on from where they left it
      if (Math.abs(row.scrollLeft - written) > 2) position = row.scrollLeft;
      if (!hover && !touch && !popup && last) position += speed * Math.min(time - last, 50) / 1000;
      last = time;
      if (!touch) {
        if (position >= loopWidth()) position -= loopWidth();
        row.scrollLeft = position;
        written = row.scrollLeft;
      }
      frame = requestAnimationFrame(step);
    }

    new IntersectionObserver(function (entries) {
      visible = entries[0].isIntersecting;
      cancelAnimationFrame(frame);
      last = 0;
      if (visible) frame = requestAnimationFrame(step);
    }).observe(row);

    document.addEventListener('popup:open', function () { popup = true; });
    document.addEventListener('popup:close', function () { popup = false; hover = false; });
    row.addEventListener('pointerenter', function (event) { if (event.pointerType === 'mouse') hover = true; });
    row.addEventListener('pointerleave', function () { hover = false; });
    row.addEventListener('touchstart', function () { clearTimeout(timer); touch = true; }, { passive: true });
    function release() { timer = setTimeout(function () { touch = false; }, 1500); }
    row.addEventListener('touchend', release);
    row.addEventListener('touchcancel', release);
  })();

  document.getElementById('year').textContent = new Date().getFullYear();
})();
