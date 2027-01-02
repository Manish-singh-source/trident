<?php
// On the home page the links scroll to a section. On other pages they open the home page at that section.
$current = basename($_SERVER['SCRIPT_NAME']);
$home    = $current === 'index.php' ? '' : 'index.php';
?>
  <!-- TOP BAR -->
  <header class="site-header" id="site-header">
  <div class="wrap topbar">
    <a href="<?= $home ?: '#top' ?>"><img class="logo" src="images/logo.webp" alt="Trident Entertainment" width="903" height="410"></a>
    <button class="menu-button" type="button" aria-label="Menu" aria-expanded="false" aria-controls="menu">
      <svg width="22" height="16" viewBox="0 0 22 16" aria-hidden="true"><path d="M0 1h22M0 8h22M0 15h22" stroke="currentColor" stroke-width="2"/></svg>
    </button>
    <nav class="menu" data-lenis-prevent id="menu" aria-label="Main">
      <a href="<?= $home ?>#work">Work</a>
      <a href="<?= $home ?>#films">Films</a>
      <a href="services.php"<?= $current === 'services.php' ? ' aria-current="page"' : '' ?>>Services</a>
      <a href="about-us.php"<?= $current === 'about-us.php' ? ' aria-current="page"' : '' ?>>About</a>
      <a href="<?= $home ?>#fashion">Fashion</a>
      <a href="<?= $home ?>#academy">Film Academy</a>
      <a href="contact.php"<?= $current === 'contact.php' ? ' aria-current="page"' : '' ?>>Contact</a>
      <a class="button button--small" href="book-now.php"<?= $current === 'book-now.php' ? ' aria-current="page"' : '' ?>>Book Now</a>
    </nav>
  </div>
  </header>
