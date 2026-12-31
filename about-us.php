<?php
$title       = 'About Us | Trident Entertainment, Pune';
$description = 'Meet the filmmakers behind Trident Entertainment, a film, video production and event team in Pune founded by Rajat Dubey in 2019.';
$path        = 'about-us.php';
$styles      = ['css/about.css'];
$scripts     = ['js/about.js'];
include __DIR__ . '/header.php';
include __DIR__ . '/navbar.php';
?>

  <main id="main">

    <!-- OPENING: the video plays inside the word TRIDENT. Scrolling opens it to the full screen (js/about.js). -->
    <section class="opening" id="top" aria-label="Introduction">
      <div class="opening__screen">
        <picture>
          <source media="(max-width: 700px)" srcset="images/about/reel-mobile.webp">
          <img class="opening__media" src="images/about/reel.webp" alt="" width="1280" height="720" fetchpriority="high">
        </picture>
        <video class="opening__media" data-loop muted loop playsinline preload="auto" aria-hidden="true" tabindex="-1">
          <source src="videos/about-reel-mobile.mp4" type="video/mp4" media="(max-width: 700px)">
          <source src="videos/about-reel.mp4" type="video/mp4">
        </video>
        <canvas class="opening__letters" aria-hidden="true"></canvas>
        <p class="opening__start wrap" aria-hidden="true"><span>Film, video and live events. Pune, since 2019.</span><span>Scroll to look inside</span></p>
        <div class="opening__end wrap">
          <h1>The filmmakers behind Trident</h1>
        </div>
      </div>
    </section>

    <!-- WHO WE ARE -->
    <section class="wrap section words">
      <p class="words__text">Some stories need a film. Some need a stage. Some happen only once, at a wedding. We are a full-service video and event team, and we are there for all of them.</p>
    </section>

    <!-- OUR STORY: a film strip that moves sideways while the page scrolls -->
    <section class="reel" aria-labelledby="reel-title">
      <div class="reel__screen">
        <h2 class="wrap" id="reel-title">Our story so far</h2>
        <div class="reel__view">
          <ol class="reel__strip">
            <li class="reel__item">
              <img class="reel__wide" src="images/about/plan.webp" alt="Three filmmakers planning a shoot" loading="lazy">
              <span class="reel__year">2019</span>
              <strong>Trident begins</strong>
              <span class="reel__note">Rajat Dubey starts the company.</span>
            </li>
            <li class="reel__item">
              <img class="reel__poster" src="images/film-doctor-doctor.webp" alt="Doctor Doctor film poster" loading="lazy">
              <span class="reel__year">2020</span>
              <strong>Doctor Doctor</strong>
              <span class="reel__note">Marathi film directed by Pritam SK Patil.</span>
            </li>
            <li class="reel__item">
              <img class="reel__wide" src="images/about/kasturi-still.webp" alt="Lead actor in a still from Kasturi" loading="lazy">
              <span class="reel__year">2021</span>
              <strong>Kasturi</strong>
              <span class="reel__note">Our short film reaches the FFTG Awards, U.S.A.</span>
            </li>
            <li class="reel__item">
              <img class="reel__poster" src="images/film-dhishkyaoon.webp" alt="Dhishkyaoon film poster" loading="lazy">
              <span class="reel__year">2023</span>
              <strong>Dhishkyaoon</strong>
              <span class="reel__note">Marathi film directed by Pritam SK Patil.</span>
            </li>
            <li class="reel__item">
              <img class="reel__wide" src="images/about/frame-10.webp" alt="Dancers on stage at the Audi Twin Cup" loading="lazy">
              <span class="reel__year">2023</span>
              <strong>Audi Twin Cup</strong>
              <span class="reel__note">We film the national final in Pune.</span>
            </li>
            <li class="reel__item">
              <img class="reel__poster" src="images/film-alyad-palyad.webp" alt="Alyad Palyad film poster" loading="lazy">
              <span class="reel__year">2024</span>
              <strong>Alyad Palyad</strong>
              <span class="reel__note">Marathi film directed by Pritam SK Patil.</span>
            </li>
            <li class="reel__item">
              <img class="reel__poster" src="images/film-ghabadkund.webp" alt="Ghabadkund film poster" loading="lazy">
              <span class="reel__year">2026</span>
              <strong>Ghabadkund</strong>
              <span class="reel__note">Marathi film directed by Pritam SK Patil.</span>
            </li>
            <li class="reel__item">
              <img class="reel__wide" src="images/about/durga-rise.webp" alt="Night shoot under red neon light" loading="lazy">
              <span class="reel__year">Next</span>
              <strong>Durga Rise</strong>
              <span class="reel__note">Coming soon.</span>
            </li>
          </ol>
        </div>
      </div>
    </section>

    <!-- TEAM -->
    <section class="wrap section">
      <h2>The people behind the camera</h2>
      <div class="crew">
        <a class="crew__panel" href="https://www.imdb.com/name/nm12918147/" target="_blank" rel="noopener">
          <img src="images/team-rajat-dubey.webp" alt="" width="720" height="900" loading="lazy">
          <span class="crew__text">
            <strong>Rajat Dubey</strong>
            <span class="crew__role">Founder, CEO and filmmaker</span>
            <span class="crew__note">Director and cinematographer. He shot Kasturi and has directed short films, music albums and rap videos. <u>See IMDb</u></span>
          </span>
        </a>
        <a class="crew__panel" href="https://www.imdb.com/name/nm12918142/" target="_blank" rel="noopener">
          <img src="images/team-deepankar-kumar.webp" alt="" width="720" height="900" loading="lazy">
          <span class="crew__text">
            <strong>Deepankar Kumar</strong>
            <span class="crew__role">Actor and filmmaker</span>
            <span class="crew__note">Director of the short film Kasturi, recognised at the FFTG Awards. <u>See IMDb</u></span>
          </span>
        </a>
        <a class="crew__panel" href="https://www.imdb.com/name/nm10931608/" target="_blank" rel="noopener">
          <img src="images/team-pritam-sk-patil.webp" alt="" width="720" height="900" loading="lazy">
          <span class="crew__text">
            <strong>Pritam SK Patil</strong>
            <span class="crew__role">Film director</span>
            <span class="crew__note">Director of the Marathi films Ghabadkund, Alyad Palyad, Dhishkyaoon and Doctor Doctor. <u>See IMDb</u></span>
          </span>
        </a>
      </div>
    </section>

    <!-- HOW WE WORK: each card slides over the one before it -->
    <section class="wrap section craft">
      <h2>How we work</h2>
      <ul class="craft__cards">
        <li class="craft__card">
          <div><h3>Soulful content</h3><p>We tell stories that reflect what your audience feels, in new and compelling ways.</p></div>
          <video data-loop muted loop playsinline preload="none" poster="images/about/story.webp" width="960" height="540" aria-hidden="true" tabindex="-1"><source src="videos/about-story.mp4" type="video/mp4"></video>
        </li>
        <li class="craft__card">
          <div><h3>Meaningful strategy</h3><p>We study your customers to find the right tone and the right moment to reach them.</p></div>
          <video data-loop muted loop playsinline preload="none" poster="images/about/plan.webp" width="960" height="540" aria-hidden="true" tabindex="-1"><source src="videos/about-plan.mp4" type="video/mp4"></video>
        </li>
        <li class="craft__card">
          <div><h3>Powerful execution</h3><p>Every project gets the right equipment and an experienced crew.</p></div>
          <video data-loop muted loop playsinline preload="none" poster="images/about/shoot.webp" width="960" height="540" aria-hidden="true" tabindex="-1"><source src="videos/about-shoot.mp4" type="video/mp4"></video>
        </li>
        <li class="craft__card">
          <div><h3>Our own post-production studio</h3><p>We edit in-house, so we keep creative control over each video.</p></div>
          <video data-loop muted loop playsinline preload="none" poster="images/about/edit.webp" width="960" height="540" aria-hidden="true" tabindex="-1"><source src="videos/about-edit.mp4" type="video/mp4"></video>
        </li>
      </ul>
    </section>

    <!-- FESTIVALS -->
    <section class="festival">
      <video class="festival__media" data-loop muted loop playsinline preload="none" poster="images/about/festival.webp" width="1280" height="720" aria-hidden="true" tabindex="-1"><source src="videos/about-festival.mp4" type="video/mp4"></video>
      <div class="wrap festival__text">
        <h2>One short film, three festivals</h2>
        <p>Kasturi, directed by Deepankar Kumar and shot by Rajat Dubey.</p>
        <ul>
          <li><strong>FFTG Awards, U.S.A.</strong><span>Official Selection</span></li>
          <li><strong>Adbhooture Film Festival</strong><span>Special Mention</span></li>
          <li><strong>Santiago Film Festival</strong><span>Official Selection</span></li>
        </ul>
      </div>
    </section>

    <!-- FRAMES: two rows that move in opposite directions while the page scrolls -->
    <section class="frames section">
      <h2 class="wrap">Frames from our work</h2>
      <div class="frames__rows">
        <div class="frames__row">
          <img src="images/about/frame-01.webp" alt="Boat on open water, seen from the air" width="640" height="360" loading="lazy">
          <img src="images/about/frame-02.webp" alt="Bride and groom at the wedding fire" width="640" height="360" loading="lazy">
          <img src="images/about/frame-03.webp" alt="Laser show at an event" width="640" height="360" loading="lazy">
          <img src="images/about/frame-04.webp" alt="Model with a grey handbag" width="640" height="360" loading="lazy">
          <img src="images/about/frame-05.webp" alt="Car on a palm-lined road, seen from the air" width="640" height="360" loading="lazy">
          <img src="images/about/frame-06.webp" alt="Bride and groom during a ritual" width="640" height="360" loading="lazy">
          <img src="images/about/frame-07.webp" alt="Actor walking past a dark staircase in Kasturi" width="640" height="360" loading="lazy">
          <img src="images/about/frame-08.webp" alt="Night shoot with coloured smoke" width="640" height="360" loading="lazy">
        </div>
        <div class="frames__row">
          <img src="images/about/frame-09.webp" alt="Yacht seen from above" width="640" height="360" loading="lazy">
          <img src="images/about/frame-10.webp" alt="Dancers on a lit stage" width="640" height="360" loading="lazy">
          <img src="images/about/frame-11.webp" alt="Two-tone handbag in close-up" width="640" height="360" loading="lazy">
          <img src="images/about/frame-12.webp" alt="Groom kneeling before the bride" width="640" height="360" loading="lazy">
          <img src="images/about/frame-13.webp" alt="Couple walking on a rock by the sea" width="640" height="360" loading="lazy">
          <img src="images/about/frame-14.webp" alt="Haldi ceremony" width="640" height="360" loading="lazy">
          <img src="images/about/frame-15.webp" alt="Actor in a still from Kasturi" width="640" height="360" loading="lazy">
          <img src="images/about/frame-16.webp" alt="Couple on the beach at sunset" width="640" height="360" loading="lazy">
        </div>
      </div>
    </section>

    <!-- BOOK -->
    <section class="closing">
      <video class="closing__media" data-loop muted loop playsinline preload="none" poster="images/about/closing.webp" width="1280" height="720" aria-hidden="true" tabindex="-1"><source src="videos/about-closing.mp4" type="video/mp4"></video>
      <div class="wrap closing__text">
        <h2>Let us bring your story to life</h2>
        <div class="closing__buttons">
          <a class="button button--large" href="index.php#contact">Book Now</a>
          <a class="button button--large button--outline" href="https://wa.me/918087881263" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </div>
      </div>
    </section>
  </main>

<?php include __DIR__ . '/footer.php'; ?>
