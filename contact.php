<?php
$title       = 'Contact | Trident Entertainment, Porwal Road, Pune';
$description = 'Call, WhatsApp, email or visit Trident Entertainment. Studio 201, 2nd floor, Porwal Road, near Cafe Durga, Pune 411047. Open Monday to Saturday, 10 AM to 8 PM.';
$path        = 'contact.php';
$styles      = ['css/contact.css'];
$scripts     = ['js/contact.js'];
include __DIR__ . '/header.php';
include __DIR__ . '/navbar.php';
?>

  <main id="main">

    <!-- OPENING: the sign is lit while the studio is open (Mon-Sat, 10 AM to 8 PM, Pune time). Hours are set in data-opens and data-closes. -->
    <section class="studio" id="top" data-opens="10" data-closes="20">
      <video class="studio__video" data-loop muted loop playsinline preload="auto" poster="images/contact-studio.webp" width="1280" height="720" aria-hidden="true" tabindex="-1"><source src="videos/contact-studio.mp4" type="video/mp4"></video>
      <div class="sign">
        <p class="sign__box">Mon to Sat</p>
      </div>
      <div class="wrap studio__text">
        <h1>Call, write or walk in</h1>
        <p class="studio__status">We are at the studio Monday to Saturday, 10 AM to 8 PM.</p>
      </div>
    </section>

    <!-- PHONE AND EMAIL -->
    <section class="wrap dial" aria-label="Phone and email">
      <a class="dial__number" href="tel:+918087881263" aria-label="Call +91 80878 81263"><span aria-hidden="true"><span class="dial__digit" data-digit="8">8</span><span class="dial__digit" data-digit="0">0</span><span class="dial__digit" data-digit="8">8</span><span class="dial__digit" data-digit="7">7</span><span class="dial__digit" data-digit="8">8</span><span class="dial__gap"> </span><span class="dial__digit" data-digit="8">8</span><span class="dial__digit" data-digit="1">1</span><span class="dial__digit" data-digit="2">2</span><span class="dial__digit" data-digit="6">6</span><span class="dial__digit" data-digit="3">3</span></span></a>
      <div class="dial__row">
        <a class="button button--large" href="tel:+918087881263">Call the studio</a>
        <button class="button button--large button--outline" type="button" data-copy="+918087881263">Copy number</button>
        <p class="dial__mail"><a class="text-link" href="mailto:hello@tridententertainment.in">hello@tridententertainment.in</a>
          <button type="button" data-copy="hello@tridententertainment.in">Copy email</button></p>
      </div>
      <p class="dial__note" role="status"></p>
    </section>

    <!-- WHATSAPP: each bubble opens WhatsApp with that message already typed -->
    <section class="band chat">
      <div class="wrap section chat__grid">
        <div>
          <h2>Not sure what to write?</h2>
          <p>Tap a message. WhatsApp opens with it typed, and you can change it before you send.</p>
        </div>
        <div class="chat__bubbles">
          <a href="https://wa.me/918087881263?text=Hello%20Trident%21%20How%20do%20I%20book%20a%20one%20minute%20ad%3F" target="_blank" rel="noopener">How do I book a one minute ad?</a>
          <a href="https://wa.me/918087881263?text=Hello%20Trident%21%20Are%20you%20free%20on%20my%20wedding%20date%3F" target="_blank" rel="noopener">Are you free on my wedding date?</a>
          <a href="https://wa.me/918087881263?text=Hello%20Trident%21%20Can%20you%20manage%20my%20event%20in%20Pune%3F" target="_blank" rel="noopener">Can you manage my event in Pune?</a>
          <a href="https://wa.me/918087881263?text=Hello%20Trident%21%20I%20want%20to%20join%20the%20film%20academy." target="_blank" rel="noopener">I want to join the film academy.</a>
          <a href="https://wa.me/918087881263?text=Hello%20Trident%21%20Can%20I%20visit%20the%20studio%20this%20week%3F" target="_blank" rel="noopener">Can I visit the studio this week?</a>
        </div>
      </div>
    </section>

    <!-- VISIT: the address as steps going up to the studio -->
    <section class="wrap section visit" id="visit">
      <h2>Way to the studio</h2>
      <ol class="visit__steps">
        <li><strong>Porwal Road</strong>Pune 411047</li>
        <li><strong>Cafe Durga</strong>Our building is near it</li>
        <li><strong>2nd floor</strong>Come up</li>
        <li><strong>Studio 201</strong>You are here</li>
      </ol>
      <div class="visit__map">
        <p>Studio 201, 2nd floor, Porwal Road, near Cafe Durga, Pune 411047</p>
        <div class="visit__buttons">
          <a class="button" href="https://www.google.com/maps/search/?api=1&amp;query=Porwal%20Road%2C%20near%20Cafe%20Durga%2C%20Pune%20411047" target="_blank" rel="noopener">Open in Google Maps</a>
          <button class="button button--outline" type="button" data-copy="Studio 201, 2nd floor, Porwal Road, near Cafe Durga, Pune 411047">Copy address</button>
          <button class="button button--outline visit__show" type="button">Show map here</button>
        </div>
      </div>
    </section>

    <section class="wrap ready">
      <a href="book-now.php"><span>Have a date in mind?</span> <strong>Book your shoot</strong></a>
    </section>
  </main>

<?php include __DIR__ . '/footer.php'; ?>
