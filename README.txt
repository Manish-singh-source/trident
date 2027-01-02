TRIDENT ENTERTAINMENT - HOME PAGE (Layout 1, Cinematic)

OPEN IT
The page is PHP, so it needs a web server (XAMPP or PHP hosting). Double-clicking the file does not work.
1. Keep the folder inside xampp/htdocs and start Apache.
2. Open http://localhost/ followed by the folder path.

FILES
index.php       Page content
header.php      Page head: title, description, styles
navbar.php      Logo and menu
footer.php      Footer, WhatsApp button, popups and scripts
css/style.css   Design. Colours and fonts are at the top, under "Settings".
js/main.js      Menu, video popup, service pictures and booking form
js/animations.js  Smooth scroll and scroll animations
js/vendor/      GSAP 3.15 and Lenis 1.3 (both free for commercial use)
videos/         Banner video for desktop and for mobile
images/         Photos, logo and client logos
fonts/          Cinzel and Manrope (free, open licence)

COMMON CHANGES
Text            Edit it in index.php (menu: navbar.php, footer: footer.php).
Photo           Put the new file in images/ and change the file name in index.php.
Video           Change the YouTube ID in both places of the link: href and data-video.
WhatsApp number Change data-whatsapp on the form (index.php), and the wa.me links in index.php and footer.php.
No animation    Remove the js/animations.js line at the end of footer.php. The page still works.
Banner video    Replace banner.mp4 (1280x720) and banner-mobile.mp4 (480x720) in videos/,
                and the matching banner pictures in images/.

THE BOOKING FORM
It opens WhatsApp with the visitor's details filled in. The visitor must press send.
Enquiries are not saved or emailed. That needs a form service or a server script.

BEFORE GOING LIVE
- Permission to use the clips in the banner video, and the original 1080p files for a sharper version
- Original large photos (current ones come from the old website and YouTube)
- Client confirmation of the numbers, the Kasturi award wording and photo permissions
- "See all projects" goes to the YouTube channel for now. Link it to the Our Work page when that is ready.


PAGES
index.php        Home
about-us.php     About Us (also css/about.css, js/about.js, images/about/ and videos/about-*.mp4)
services.php     Services (also css/services.css, js/services.js, images/services/ and videos/svc-*.mp4)
contact.php      Contact (also css/contact.css, js/contact.js). Studio hours: data-opens and data-closes at the top
book-now.php     Book Now (also css/book-now.css, js/book-now.js, images/book/). WhatsApp number and email: on the form tag
header.php, navbar.php and footer.php are shared by every page.
A page sets $title, $description and $path, and extra $styles and $scripts, at its top, before it includes header.php.
The .html copies are for viewing without a PHP server. Do not upload them with the .php files.
