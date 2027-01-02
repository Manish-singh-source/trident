<?php
$title       = 'Services | Ad Films, Weddings, Events and Photography in Pune | Trident Entertainment';
$description = 'Commercial ads, films, music videos, corporate films, weddings, event management and photography by Trident Entertainment, Pune.';
$path        = 'services.php';
$styles      = ['css/services.css'];
$scripts     = ['js/services.js'];
include __DIR__ . '/header.php';
include __DIR__ . '/navbar.php';
?>

  <main id="main">

    <!-- OPENING: a film slate that claps shut. Its fields link to the services. -->
    <section class="slate" id="top" aria-label="Introduction">
      <div class="slate__board">
        <div class="slate__stick" aria-hidden="true"></div>
        <div class="slate__bar" aria-hidden="true"></div>
        <div class="slate__screen">
          <video class="slate__video" data-loop muted loop playsinline preload="auto" poster="images/services/hero.webp" width="960" height="540" aria-hidden="true" tabindex="-1"><source src="videos/svc-hero.mp4" type="video/mp4"></video>
          <h1>What are we shooting for you?</h1>
        </div>
        <nav class="slate__fields" aria-label="Services">
            <a href="#ads">Commercial ads</a>
            <a href="#film">Films and music videos</a>
            <a href="#corporate">Corporate films</a>
            <a href="#weddings">Weddings</a>
            <a href="#events">Events</a>
            <a href="#photography">Photography</a>
        </nav>
      </div>
    </section>

    <!-- COMMERCIAL ADS: a 60 second clock that runs down while the page scrolls -->
    <section class="ads" id="ads">
      <div class="ads__screen">
        <video class="ads__video" data-loop muted loop playsinline preload="none" poster="images/services/ad.webp" width="1280" height="720" aria-hidden="true" tabindex="-1">
          <source src="videos/svc-ad-mobile.mp4" type="video/mp4" media="(max-width: 700px)">
          <source src="videos/svc-ad.mp4" type="video/mp4">
        </video>
        <div class="wrap ads__content">
          <h2>Commercial ads</h2>
          <p class="ads__clock" aria-hidden="true">0:60</p>
          <ol class="ads__steps">
            <li><strong>Stop the scroll</strong>An ad has less than 60 seconds to make its mark.</li>
            <li><strong>Show the product</strong>We film it so that people want to hold it.</li>
            <li><strong>Win the sale</strong>One clear reason to buy, on TV and online.</li>
          </ol>
          <a class="text-link" href="https://wa.me/918087881263?text=Hello%20Trident%2C%20I%20would%20like%20to%20book%3A%20Commercial%20ad" target="_blank" rel="noopener">Book a commercial ad</a>
        </div>
      </div>
    </section>

    <!-- FILMS AND MUSIC VIDEOS: the picture starts in slices and joins while the page scrolls -->
    <section class="wrap section cut" id="film">
      <div class="cut__strips">
        <i></i><i></i><i></i><i></i><i></i><i></i><i></i>
        <video class="cut__video" data-loop muted loop playsinline preload="none" poster="images/services/film.webp" width="1280" height="720" aria-hidden="true" tabindex="-1"><source src="videos/svc-film.mp4" type="video/mp4"></video>
      </div>
      <div class="cut__text">
        <h2>Films and music videos</h2>
        <div>
          <p>Short films, web series, music albums and rap videos. Our directors, producers and editors work with the artist from the first idea to the final cut.</p>
          <p class="cut__links">Songs on our reel:
            <a class="text-link" href="https://www.youtube.com/watch?v=dMN4xx9YftY" data-video="dMN4xx9YftY" data-title="Tere Ishq Mein" target="_blank" rel="noopener">Tere Ishq Mein</a>
            <a class="text-link" href="https://www.youtube.com/watch?v=XS9aNN9bZVA" data-video="XS9aNN9bZVA" data-title="Hrid Main Aaye Mere Shyam" target="_blank" rel="noopener">Hrid Main Aaye Mere Shyam</a>
          </p>
          <a class="text-link" href="https://wa.me/918087881263?text=Hello%20Trident%2C%20I%20would%20like%20to%20book%3A%20Film%20or%20music%20video" target="_blank" rel="noopener">Talk about your film or song</a>
        </div>
      </div>
    </section>

    <!-- CORPORATE: a stage screen that tilts up to face the visitor -->
    <section class="stage" id="corporate">
      <div class="wrap stage__head">
        <h2>Corporate films</h2>
        <p>Old visuals make a good company look dated. We film your people, your plant and your big days.</p>
      </div>
      <div class="stage__view">
        <div class="stage__screen"><video class="stage__video" data-loop muted loop playsinline preload="none" poster="images/services/corporate.webp" width="1280" height="720" aria-hidden="true" tabindex="-1"><source src="videos/svc-corporate.mp4" type="video/mp4"></video></div>
      </div>
      <div class="wrap stage__uses">
        <div><h3>Launch a product</h3><p>A film that explains it in one viewing.</p></div>
        <div><h3>Show your factory</h3><p>Plant tours, 2D and 3D animation for what a camera cannot see.</p></div>
        <div><h3>Inspire your team</h3><p>Conferences, award nights and internal films.</p></div>
      </div>
      <p class="wrap"><a class="text-link" href="https://wa.me/918087881263?text=Hello%20Trident%2C%20I%20would%20like%20to%20book%3A%20Corporate%20film" target="_blank" rel="noopener">Plan a corporate film</a></p>
    </section>

    <!-- WEDDINGS: pictures that move at different speeds -->
    <section class="section vows" id="weddings">
      <div class="wrap vows__grid">
        <img class="vows__cliff" src="images/services/wedding-cliff.webp" alt="Couple standing on a cliff above a valley" width="1200" height="797" loading="lazy">
        <div class="vows__text">
          <h2>Weddings</h2>
          <p>From the pre-wedding shoot to the last dance. We stay out of your way and film what really happened, the dog included.</p>
          <ul>
            <li>Pre-wedding films and photos</li>
            <li>Haldi, mehendi and wedding day</li>
            <li>Teaser, trailer and full film</li>
          </ul>
          <a class="text-link" href="https://wa.me/918087881263?text=Hello%20Trident%2C%20I%20would%20like%20to%20book%3A%20Wedding%20film" target="_blank" rel="noopener">Check your wedding date</a>
        </div>
        <img class="vows__dog" src="images/services/wedding-dog.webp" alt="Bride and groom hugging their dog in a garden" width="1280" height="720" loading="lazy">
        <div class="vows__dance"><video data-loop muted loop playsinline preload="none" poster="images/services/wedding.webp" width="960" height="540" aria-hidden="true" tabindex="-1"><source src="videos/svc-wedding.mp4" type="video/mp4"></video></div>
        <img class="vows__haldi" src="images/services/wedding-haldi.webp" alt="Woman smiling as turmeric is put on her cheeks at a haldi ceremony" width="1280" height="720" loading="lazy">
      </div>
    </section>

    <!-- EVENTS: the visitor walks through the arches to the stage while the page scrolls -->
    <section class="walk" id="events">
      <div class="walk__screen">
        <img class="walk__tunnel" src="images/services/event-tunnel.webp" alt="Red carpet under arches of light bulbs" width="1400" height="932" loading="lazy">
        <img class="walk__stage" src="images/services/event-stage.webp" alt="Wedding stage covered in white flowers and lit at night" width="1400" height="932" loading="lazy">
        <div class="wrap walk__title">
          <h2>Events</h2>
          <p>You walk in as a guest. We take care of everything behind it.</p>
        </div>
      </div>
    </section>
    <section class="wrap section crewlist">
      <ul>
        <li><strong>Venue</strong>Selection and booking</li>
        <li><strong>Decor and stage</strong>Entrances, seating, flowers</li>
        <li><strong>Sound and light</strong>Setup and operators</li>
        <li><strong>Artists</strong>Bands, dancers, hosts</li>
        <li><strong>Catering</strong>Menu and service</li>
        <li><strong>Vendors</strong>One contact for all of them</li>
      </ul>
      <div class="crewlist__photos">
        <img src="images/services/event-concert.webp" alt="Guitarist and singer facing a packed crowd" width="939" height="625" loading="lazy">
        <img src="images/services/event-arches.webp" alt="Entrance with pink flower arches and a red carpet" width="939" height="625" loading="lazy">
        <img src="images/services/event-costumes.webp" alt="Dancers in bright feather costumes" width="939" height="625" loading="lazy">
        <img src="images/services/event-lounge.webp" alt="Lounge with cream sofas and a gold wall" width="939" height="625" loading="lazy">
      </div>
      <a class="text-link" href="https://wa.me/918087881263?text=Hello%20Trident%2C%20I%20would%20like%20to%20book%3A%20Event%20management" target="_blank" rel="noopener">Plan your event</a>
    </section>

    <!-- PHOTOGRAPHY: a camera viewfinder. Each button takes a new picture. -->
    <section class="finder band" id="photography">
      <div class="wrap section finder__grid">
        <div class="finder__side">
          <h2>Photography</h2>
          <div class="finder__buttons" role="group" aria-label="Choose a kind of photography">
          <button type="button" aria-pressed="true" data-shot="food"><strong>Food</strong><span>Menus, delivery apps and packaging</span></button>
          <button type="button" aria-pressed="false" data-shot="product"><strong>Product</strong><span>Catalogues, online stores and launches</span></button>
          <button type="button" aria-pressed="false" data-shot="fashion"><strong>Fashion</strong><span>Model portfolios and lookbooks</span></button>
          <button type="button" aria-pressed="false" data-shot="bakery"><strong>Bakery</strong><span>Cafes, bakeries and gift boxes</span></button>
          <button type="button" aria-pressed="false" data-shot="corporate"><strong>Corporate</strong><span>Openings, teams and company events</span></button>
          </div>
          <a class="text-link" href="https://wa.me/918087881263?text=Hello%20Trident%2C%20I%20would%20like%20to%20book%3A%20Photography" target="_blank" rel="noopener">Book a photo shoot</a>
        </div>
        <div class="finder__view">
          <img data-shot="food" data-focus="42% 46%" class="is-active" src="images/services/photo-platter.webp" alt="Baked dish on a wooden board with fresh vegetables" width="939" height="847" loading="lazy">
          <img data-shot="product" data-focus="59% 38%" src="images/services/photo-bag.webp" alt="Olive green NFI handbag held in front" width="1280" height="720" loading="lazy">
          <img data-shot="fashion" data-focus="66% 44%" src="images/services/photo-fashion.webp" alt="Model with a brown handbag at night" width="1280" height="720" loading="lazy">
          <img data-shot="bakery" data-focus="72% 62%" src="images/services/photo-cookies.webp" alt="Chocolate cookies stacked beside a coffee cup" width="772" height="910" loading="lazy">
          <img data-shot="corporate" data-focus="58% 40%" src="images/services/photo-corporate.webp" alt="Guests light a lamp at a company opening ceremony" width="1280" height="720" loading="lazy">
          <span class="finder__focus" aria-hidden="true"></span>
          <span class="finder__corners" aria-hidden="true"></span>
        </div>
      </div>
    </section>

    <!-- BUILD YOUR SHOOT: picks services and writes the WhatsApp message -->
    <section class="wrap section build">
      <h2>Build your shoot</h2>
      <p>Pick everything you need. We will plan it as one job, with one team.</p>
      <form class="build__form">
        <div class="build__chips">
          <label><input type="checkbox" value="Commercial ad"><span>Commercial ad</span></label>
          <label><input type="checkbox" value="Short film or web series"><span>Short film or web series</span></label>
          <label><input type="checkbox" value="Music video"><span>Music video</span></label>
          <label><input type="checkbox" value="Corporate film"><span>Corporate film</span></label>
          <label><input type="checkbox" value="Pre-wedding shoot"><span>Pre-wedding shoot</span></label>
          <label><input type="checkbox" value="Wedding film"><span>Wedding film</span></label>
          <label><input type="checkbox" value="Event management"><span>Event management</span></label>
          <label><input type="checkbox" value="Event video"><span>Event video</span></label>
          <label><input type="checkbox" value="Food photography"><span>Food photography</span></label>
          <label><input type="checkbox" value="Product photography"><span>Product photography</span></label>
          <label><input type="checkbox" value="Fashion portfolio"><span>Fashion portfolio</span></label>
          <label><input type="checkbox" value="2D or 3D animation"><span>2D or 3D animation</span></label>
        </div>
        <a class="button button--large build__send" href="https://wa.me/918087881263?text=Hello%20Trident%2C%20I%20would%20like%20to%20book%3A%20a%20shoot" target="_blank" rel="noopener">Send on WhatsApp</a>
        <p class="build__note" role="status">Nothing picked yet. You can also just say hello.</p>
      </form>
      <p class="build__more">We also run a modelling agency and a film academy. <a class="text-link" href="https://wa.me/918087881263?text=Hello%20Trident%2C%20I%20would%20like%20to%20book%3A%20Modelling%20or%20film%20academy" target="_blank" rel="noopener">Ask about them</a></p>
    </section>
  </main>

<?php include __DIR__ . '/footer.php'; ?>
