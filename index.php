<?php include __DIR__ . '/header.php'; ?>
<?php include __DIR__ . '/navbar.php'; ?>

  <main id="main">

  <!-- BANNER -->
  <section class="hero" id="top" aria-label="Introduction">
    <!-- Banner video. The picture shows until the video loads, and for visitors who turn off motion.
         To change it, replace the two files in videos/ and the two banner pictures in images/. -->
    <div class="hero__bg">
    <picture>
      <source media="(max-width: 700px)" srcset="images/banner-mobile.webp">
      <img class="hero__media" src="images/banner.webp" alt="" width="1280" height="720" fetchpriority="high">
    </picture>
    <video class="hero__media" id="banner-video" autoplay muted loop playsinline preload="auto" aria-hidden="true" tabindex="-1">
      <source src="videos/banner-mobile.mp4" type="video/mp4" media="(max-width: 700px)">
      <source src="videos/banner.mp4" type="video/mp4">
    </video>
    </div>
    <div class="wrap hero__content">
      <div class="hero__text">
        <h1>Catching your vision, telling your story</h1>
        <p>Films, ads, weddings and live events from a filmmaker-led production house in Pune.</p>
        <a class="button button--large" href="#contact">Book Now</a>
      </div>
      <a class="trailer" href="https://www.youtube.com/watch?v=6mX-zcN_fQ8" data-video="6mX-zcN_fQ8" data-title="Kasturi trailer" target="_blank" rel="noopener"><span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>Watch the Kasturi trailer</a>
    </div>
  </section>

    <!-- SELECTED WORK -->
    <section class="wrap section" id="work">
      <div class="heading-row">
        <h2>Selected work</h2>
        <!-- Link this to the Our Work page when it is ready -->
        <a class="text-link" href="https://www.youtube.com/channel/UC9FTFry8D8ow06V9xC8BLfg/videos" target="_blank" rel="noopener">See all projects</a>
      </div>
      <div class="projects">
        <a class="project project--wide" href="https://www.youtube.com/watch?v=YhCc6i6u-Rw" data-video="YhCc6i6u-Rw" data-title="Mukul &amp; Ritika" target="_blank" rel="noopener">
          <span class="media"><img src="images/wedding-mukul-ritika.webp" alt="Bride, groom and brother at a Maharashtrian wedding" width="1280" height="720" loading="lazy"></span>
          <span class="project__text"><strong>Mukul &amp; Ritika</strong><span>Wedding film</span></span>
          <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
        </a>
        <a class="project" href="https://www.youtube.com/watch?v=8X2-lamL3Nk" data-video="8X2-lamL3Nk" data-title="NFI Handbags" target="_blank" rel="noopener">
          <span class="media"><img src="images/nfi-handbags.webp" alt="Model carrying a pink NFI handbag" width="1280" height="720" loading="lazy"></span>
          <span class="project__text"><strong>NFI Handbags</strong><span>Commercial ad</span></span>
          <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
        </a>
        <a class="project" href="https://www.youtube.com/watch?v=ffzi55MVEf4" data-video="ffzi55MVEf4" data-title="Shubham &amp; Pranita" target="_blank" rel="noopener">
          <span class="media"><img src="images/prewedding-shubham-pranita.webp" alt="Couple smiling at each other in a Goa lane" width="1280" height="720" loading="lazy"></span>
          <span class="project__text"><strong>Shubham &amp; Pranita</strong><span>Pre-wedding, Goa</span></span>
          <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
        </a>
        <a class="project project--wide" href="https://www.youtube.com/watch?v=Xs2kIKirpjY" data-video="Xs2kIKirpjY" data-title="Crown Rubber" target="_blank" rel="noopener">
          <span class="media"><img src="images/crown-rubber.webp" alt="Red rubber part being machined" width="1280" height="720" loading="lazy"></span>
          <span class="project__text"><strong>Crown Rubber</strong><span>Corporate film</span></span>
          <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
        </a>
        <a class="project project--wide project--skf" href="https://www.youtube.com/watch?v=W-YUy3_UOi8" data-video="W-YUy3_UOi8" data-title="SKF" target="_blank" rel="noopener">
          <span class="media"><img src="images/skf-event.webp" alt="Two speakers on stage at an SKF event" width="1280" height="720" loading="lazy"></span>
          <span class="project__text"><strong>SKF</strong><span>Corporate event film</span></span>
          <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
        </a>
        <a class="project" href="https://www.youtube.com/watch?v=82PdYxyQem4" data-video="82PdYxyQem4" data-title="Audi Twin Cup" target="_blank" rel="noopener">
          <span class="media"><img src="images/audi-twin-cup.webp" alt="Award presentation at the Audi Twin Cup in Pune" width="1280" height="616" loading="lazy"></span>
          <span class="project__text"><strong>Audi Twin Cup</strong><span>Event film</span></span>
          <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
        </a>
      </div>
    </section>

    <!-- FILMS -->
    <section class="band" id="films">
      <div class="wrap section">
        <h2>Films from our team</h2>
        <div class="feature">
          <a class="feature__media" href="https://www.youtube.com/watch?v=6mX-zcN_fQ8" data-video="6mX-zcN_fQ8" data-title="Kasturi trailer" target="_blank" rel="noopener">
            <span class="media"><img src="images/kasturi.webp" alt="Watch the trailer of the short film Kasturi" width="1280" height="720" loading="lazy"></span>
            <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
          </a>
          <div class="feature__text">
            <h3>Kasturi</h3>
            <p>Our Hindi short film on untouchability in India. Recognised at the FFTG Awards in the U.S.A. and featured on Hotstar.</p>
            <img src="images/fftg-award.webp" alt="Official Selection, FFTG Awards 2020" width="364" height="228" loading="lazy">
          </div>
        </div>
        <div class="films">
          <a class="film" href="https://www.youtube.com/watch?v=8xwRcqg-ynI" data-video="8xwRcqg-ynI" data-title="Ghabadkund" target="_blank" rel="noopener">
            <img src="images/film-ghabadkund.webp" alt="" width="600" height="887" loading="lazy">
            <strong>Ghabadkund</strong>
            <span class="film__credit">2026</span>
            <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
          </a>
          <a class="film" href="https://www.youtube.com/watch?v=sQ2vCQ0z7c0" data-video="sQ2vCQ0z7c0" data-title="Alyad Palyad" target="_blank" rel="noopener">
            <img src="images/film-alyad-palyad.webp" alt="" width="600" height="887" loading="lazy">
            <strong>Alyad Palyad</strong>
            <span class="film__credit">2024</span>
            <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
          </a>
          <a class="film" href="https://www.youtube.com/watch?v=fSFnGMeurqA" data-video="fSFnGMeurqA" data-title="Dhishkyaoon" target="_blank" rel="noopener">
            <img src="images/film-dhishkyaoon.webp" alt="" width="600" height="887" loading="lazy">
            <strong>Dhishkyaoon</strong>
            <span class="film__credit">2023</span>
            <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
          </a>
          <a class="film" href="https://www.youtube.com/watch?v=a74uchuZmtc" data-video="a74uchuZmtc" data-title="Doctor Doctor" target="_blank" rel="noopener">
            <img src="images/film-doctor-doctor.webp" alt="" width="600" height="843" loading="lazy">
            <strong>Doctor Doctor</strong>
            <span class="film__credit">2020</span>
            <span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>
          </a>
        </div>
      </div>
    </section>

    <!-- SERVICES -->
    <section class="wrap section services" id="services">
      <div class="services__intro">
        <h2>What we make</h2>
        <p>From concept to final cut, with our own in-house post-production studio. <a class="text-link" href="services.php">See all services</a></p>
        <div class="services__media">
          <img class="is-active" src="images/studio-shoot.webp" alt="Two actors on set with lights and camera" width="765" height="536" loading="lazy">
          <img src="images/nfi-handbags.webp" alt="" width="1280" height="720" loading="lazy">
          <img src="images/kasturi.webp" alt="" width="1280" height="720" loading="lazy">
          <img src="images/beyond-runway.webp" alt="" width="1280" height="720" loading="lazy">
          <img src="images/crown-rubber.webp" alt="" width="1280" height="720" loading="lazy">
          <img src="images/wedding-mukul-ritika.webp" alt="" width="1280" height="720" loading="lazy">
          <img src="images/audi-twin-cup.webp" alt="" width="1280" height="616" loading="lazy">
          <img src="images/food-biryani.webp" alt="" width="829" height="658" loading="lazy">
        </div>
      </div>
      <div class="services__list">
          <a href="#contact" data-service="Commercial ad"><strong>Commercial ads</strong><span>Ad films for TV and online that drive sales</span></a>
          <a href="#contact" data-service="Film"><strong>Films</strong><span>Feature films, short films and web series</span></a>
          <a href="#contact" data-service="Music video"><strong>Music videos</strong><span>Artist videos, music albums and rap videos</span></a>
          <a href="#contact" data-service="Corporate shoot"><strong>Corporate shoots</strong><span>Factory tours, brand films, 2D and 3D animation</span></a>
          <a href="#contact" data-service="Wedding"><strong>Weddings</strong><span>Pre-wedding and wedding films and photos</span></a>
          <a href="#contact" data-service="Event"><strong>Events</strong><span>Stage, sound, lighting and artist management</span></a>
          <a href="#contact" data-service="Photography"><strong>Photography</strong><span>Food, fashion, product and corporate</span></a>
      </div>
    </section>

    <!-- FOOD PHOTOGRAPHY -->
    <section class="food" aria-label="Food photography">
      <div class="food__photos">
        <img class="wide" src="images/food-brownie.webp" alt="Chocolate brownies on a dark plate" width="829" height="547" loading="lazy">
        <img src="images/food-granola.webp" alt="Stack of granola cookies tied with string" width="829" height="1249" loading="lazy">
        <img class="wide" src="images/food-biryani.webp" alt="Biryani with raita and whole spices" width="829" height="658" loading="lazy">
        <img src="images/food-cookies.webp" alt="Cookies cooling on a rack with a bottle of milk" width="829" height="1249" loading="lazy">
      </div>
      <p class="wrap">Food photography by Trident</p>
    </section>

    <!-- ABOUT -->
    <section id="about">
      <a class="bts" href="https://www.youtube.com/watch?v=pgYfhlf19Sw" data-video="pgYfhlf19Sw" data-title="Behind the scenes" target="_blank" rel="noopener">
        <span class="media"><img src="images/behind-the-scenes.webp" alt="A film crew on set behind the cameras" width="1264" height="338" loading="lazy"></span>
        <span class="bts__label"><span class="play" aria-hidden="true"><svg viewBox="0 0 24 28"><path d="M3 2l20 12L3 26z" fill="currentColor"/></svg></span>Behind the scenes</span>
      </a>
      <div class="wrap about">
        <img class="about__photo" src="images/rajat-dubey.webp" alt="Rajat Dubey" width="560" height="560" loading="lazy">
        <div class="about__text">
          <h2>Led by filmmaker Rajat Dubey</h2>
          <p>Rajat founded Trident Entertainment in 2019. A director and cinematographer, he shot Kasturi and has directed short films, music albums and rap videos.</p>
          <div class="numbers">
            <div><strong>50+</strong>ad films and short films</div>
            <div><strong>100+</strong>happy clients</div>
            <div><strong>2019</strong>founded</div>
          </div>
          <a class="text-link about__more" href="about-us.php">More about us</a>
        </div>
      </div>
    </section>

    <!-- CLIENTS AND REVIEWS -->
    <section class="band">
      <div class="wrap section section--clients">
        <h2 class="h2--small">Brands we have worked with</h2>
        <div class="clients">
          <img class="clients__light" src="images/client-tata.webp" alt="Tata" width="360" height="200" loading="lazy">
          <img class="clients__light" src="images/client-powergrid.webp" alt="Powergrid" width="360" height="200" loading="lazy">
          <img class="clients__light" src="images/client-cognilements.webp" alt="Cognilements" width="360" height="200" loading="lazy">
          <img class="clients__light" src="images/client-2bhk.webp" alt="2BHK" width="360" height="200" loading="lazy">
          <img src="images/client-escada.webp" alt="Escada" width="360" height="200" loading="lazy">
          <img src="images/client-millers.webp" alt="Millers" width="360" height="200" loading="lazy">
          <img src="images/client-d-and-f.webp" alt="D&amp;F" width="360" height="200" loading="lazy">
          <img src="images/client-unicorn-house.webp" alt="Unicorn House" width="360" height="200" loading="lazy">
          <img src="images/client-elrow.webp" alt="Elrow" width="360" height="200" loading="lazy">
          <img class="clients__light" src="images/client-mudrakwik.webp" alt="Mudrakwik" width="360" height="200" loading="lazy">
        </div>
        <div class="reviews">
          <figure>
            <blockquote>“The product shots were sharp, aesthetic, and elevated our entire catalog.”</blockquote>
            <figcaption>Ritesh, Founder</figcaption>
          </figure>
          <figure>
            <blockquote>“Clean, well-edited, and professionally shot. Trident nailed our corporate video perfectly.”</blockquote>
            <figcaption>Sonal, HR Head</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section class="contact" id="contact">
      <img class="contact__bg" src="images/contact-background.webp" alt="" width="738" height="536" loading="lazy">
      <div class="wrap section contact__content">
        <div class="contact__details">
          <h2>Tell us your story</h2>
          <p class="contact__links"><a href="tel:+918087881263">+91 80878 81263</a><br><a href="mailto:hello@tridententertainment.in">hello@tridententertainment.in</a></p>
          <p>Studio 201, 2nd floor, Porwal Road,<br>near Cafe Durga, Pune 411047<br>Mon–Sat, 10 AM – 8 PM</p>
          <a class="button button--outline" href="https://wa.me/918087881263" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </div>
        <!-- The form opens WhatsApp with the details filled in. The number is set in data-whatsapp. -->
        <form class="form" id="booking-form" data-whatsapp="918087881263" novalidate>
          <label>Name<input type="text" name="name" autocomplete="name" required></label>
          <label>Mobile number<input type="tel" name="mobile" autocomplete="tel" inputmode="tel" required></label>
          <label>What do you need?
            <select name="service">
              <option>Commercial ad</option>
              <option>Film</option>
              <option>Music video</option>
              <option>Corporate shoot</option>
              <option>Wedding</option>
              <option>Event</option>
              <option>Photography</option>
              <option>Film Academy demo class</option>
            </select>
          </label>
          <button class="button" type="submit">Book Now</button>
          <p class="form__note" id="form-note" role="status">WhatsApp will open with your details. Press send to reach us.</p>
        </form>
      </div>
    </section>
  </main>

<?php include __DIR__ . '/footer.php'; ?>
