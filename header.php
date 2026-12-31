<?php
// Each page can set these before it includes header.php. A page that sets nothing gets the home page text.
$title       = $title       ?? 'Trident Entertainment | Film and Video Production House in Pune';
$description = $description ?? 'Films, ads, weddings and live events from a filmmaker-led production house in Pune. Book a shoot with Trident Entertainment.';
$path        = $path        ?? '';
$styles      = $styles      ?? []; // extra CSS files for one page, for example ['css/about.css']
$url         = 'https://tridententertainment.in/' . $path;
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($description) ?>">
  <link rel="canonical" href="<?= $url ?>">
  <meta name="theme-color" content="#07090c">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= htmlspecialchars($title) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
  <meta property="og:url" content="<?= $url ?>">
  <meta property="og:image" content="https://tridententertainment.in/images/share.jpg">
  <link rel="icon" href="images/favicon-32.png" sizes="32x32">
  <link rel="apple-touch-icon" href="images/favicon-180.png">
  <link rel="stylesheet" href="css/style.css">
<?php foreach ($styles as $file): ?>
  <link rel="stylesheet" href="<?= $file ?>">
<?php endforeach; ?>
  <script>document.documentElement.className = 'js';</script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "Trident Entertainment",
    "url": "https://tridententertainment.in/",
    "telephone": "+918087881263",
    "email": "hello@tridententertainment.in",
    "foundingDate": "2019",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Studio 201, 2nd floor, Porwal Road, near Cafe Durga",
      "addressLocality": "Pune",
      "addressRegion": "Maharashtra",
      "postalCode": "411047",
      "addressCountry": "IN"
    },
    "openingHours": "Mo-Sa 10:00-20:00",
    "sameAs": [
      "https://www.instagram.com/tridententertainment431/",
      "https://www.facebook.com/profile.php?id=100064082941369",
      "https://www.linkedin.com/company/trident-video-production/"
    ]
  }
  </script>
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
