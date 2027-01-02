<?php
$title       = 'Book Now | Book a Shoot with Trident Entertainment, Pune';
$description = 'Book an ad, film, music video, corporate film, wedding, event or photo shoot with Trident Entertainment, Pune. Fill a short call sheet and send it on WhatsApp.';
$path        = 'book-now.php';
$styles      = ['css/book-now.css'];
$scripts     = ['js/book-now.js'];
include __DIR__ . '/header.php';
include __DIR__ . '/navbar.php';
?>

  <main id="main">

    <!-- BOOKING: four short questions. The answers are written on the call sheet at the side.
         A link such as book-now.php#wedding opens the page with that shoot picked (names are in data-key). -->
    <section class="booking" id="top">
      <div class="booking__backdrop" aria-hidden="true"></div>
      <div class="wrap booking__grid">
        <div class="booking__main">
          <h1>Book your shoot</h1>
          <form class="ask" id="call-sheet" data-whatsapp="918087881263" data-email="hello@tridententertainment.in" novalidate>

            <fieldset class="ask__step" data-step="shoot">
              <legend tabindex="-1">What are we filming?</legend>
              <div class="picks">
              <label class="pick"><input type="radio" name="shoot" value="Commercial ad" data-key="ad"><span><img src="images/book/ad.webp" alt="" width="1120" height="630">Commercial ad</span></label>
              <label class="pick"><input type="radio" name="shoot" value="Film or web series" data-key="film"><span><img src="images/book/film.webp" alt="" width="1120" height="630">Film or web series</span></label>
              <label class="pick"><input type="radio" name="shoot" value="Music video" data-key="music"><span><img src="images/book/music.webp" alt="" width="1120" height="630">Music video</span></label>
              <label class="pick"><input type="radio" name="shoot" value="Corporate film" data-key="corporate"><span><img src="images/book/corporate.webp" alt="" width="1120" height="630">Corporate film</span></label>
              <label class="pick"><input type="radio" name="shoot" value="Pre-wedding" data-key="pre-wedding"><span><img src="images/book/pre-wedding.webp" alt="" width="1120" height="630">Pre-wedding</span></label>
              <label class="pick"><input type="radio" name="shoot" value="Wedding" data-key="wedding"><span><img src="images/book/wedding.webp" alt="" width="1120" height="630">Wedding</span></label>
              <label class="pick"><input type="radio" name="shoot" value="Event" data-key="event"><span><img src="images/book/event.webp" alt="" width="1120" height="630">Event</span></label>
              <label class="pick"><input type="radio" name="shoot" value="Photography" data-key="photography"><span><img src="images/book/photography.webp" alt="" width="1120" height="630">Photography</span></label>
              </div>
              <label class="chip"><input type="radio" name="shoot" value="Something else"><span>Something else</span></label>
            </fieldset>

            <fieldset class="ask__step" data-step="date">
              <legend tabindex="-1">Which day?</legend>
              <label class="field ask__date">Shoot date<input type="date" name="date"></label>
              <div class="month" hidden>
                <div class="month__bar">
                  <button type="button" data-move="-1" aria-label="Previous month">&#8249;</button>
                  <strong aria-live="polite"></strong>
                  <button type="button" data-move="1" aria-label="Next month">&#8250;</button>
                </div>
                <div class="month__names" aria-hidden="true"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
                <div class="month__days" role="group" aria-label="Choose a day"></div>
              </div>
              <label class="chip"><input type="checkbox" name="flexible" value="1"><span>Date is not fixed yet</span></label>
            </fieldset>

            <fieldset class="ask__step" data-step="place">
              <legend tabindex="-1">Where will it happen?</legend>
              <div class="chips">
              <label class="chip"><input type="radio" name="place" value="Our home or office"><span>Our home or office</span></label>
              <label class="chip"><input type="radio" name="place" value="Trident studio"><span>Trident studio</span></label>
              <label class="chip"><input type="radio" name="place" value="Outdoors"><span>Outdoors</span></label>
              <label class="chip"><input type="radio" name="place" value="A venue or hall"><span>A venue or hall</span></label>
              <label class="chip"><input type="radio" name="place" value="Outside Pune"><span>Outside Pune</span></label>
              <label class="chip"><input type="radio" name="place" value="Not decided yet"><span>Not decided yet</span></label>
              </div>
              <label class="field">Area or city<input type="text" name="area" autocomplete="address-level2" maxlength="80"></label>
            </fieldset>

            <fieldset class="ask__step" data-step="person">
              <legend tabindex="-1">Who do we call back?</legend>
              <label class="field">Your name<input type="text" name="name" autocomplete="name" maxlength="80"></label>
              <label class="field">Mobile number<input type="tel" name="mobile" autocomplete="tel" inputmode="tel" maxlength="20"></label>
              <label class="field">Anything we should know? (optional)<textarea name="notes" rows="3" maxlength="500"></textarea></label>
            </fieldset>

            <p class="ask__error" role="alert"></p>
            <div class="ask__buttons">
              <button class="button button--outline" type="button" data-go="back" hidden>Back</button>
              <button class="button button--large" type="button" data-go="next" hidden>Next</button>
              <button class="button button--large" type="submit" data-go="send">Send on WhatsApp</button>
              <button class="ask__mail text-link" type="button" data-go="email">or send by email</button>
            </div>
          </form>
        </div>

        <aside class="sheet" aria-label="Your call sheet">
          <div class="sheet__head"><strong>Call sheet</strong><span>Trident Entertainment, Pune</span></div>
          <div class="sheet__rows">
            <button type="button" data-to="shoot"><span>Shoot</span><b></b></button>
            <button type="button" data-to="date"><span>Date</span><b></b></button>
            <button type="button" data-to="place"><span>Place</span><b></b></button>
            <button type="button" data-to="person"><span>Contact</span><b></b></button>
            <button type="button" data-to="person" data-row="notes"><span>Notes</span><b></b></button>
          </div>
          <p class="sheet__stamp" aria-hidden="true">Ready to send</p>
        </aside>
      </div>
    </section>

    <!-- AFTER SENDING -->
    <section class="wrap section after">
      <h2>After you send it</h2>
      <ol>
        <li><strong>We read your sheet</strong>It reaches our team on WhatsApp or email.</li>
        <li><strong>We call you back</strong>To talk about the date, the place and the price.</li>
        <li><strong>We plan the shoot</strong>Your booking is confirmed only after we both agree.</li>
      </ol>
      <p>Rather talk first? <a class="text-link" href="tel:+918087881263">Call +91 80878 81263</a> or see the <a class="text-link" href="contact.php">contact page</a>.</p>
    </section>
  </main>

<?php include __DIR__ . '/footer.php'; ?>
