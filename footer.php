  <footer class="wrap footer">
    <span>© <span id="year">2026</span> Trident Entertainment</span>
    <span class="footer__links">
      <a href="https://www.instagram.com/tridententertainment431/" target="_blank" rel="noopener">Instagram</a>
      <a href="https://www.facebook.com/profile.php?id=100064082941369" target="_blank" rel="noopener">Facebook</a>
      <a href="https://www.linkedin.com/company/trident-video-production/" target="_blank" rel="noopener">LinkedIn</a>
    </span>
  </footer>

  <a class="whatsapp" href="https://wa.me/918087881263" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <svg width="28" height="28" viewBox="0 0 28 28" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round"><path d="M4 24l1.5-5.2A10.5 10.5 0 1 1 9.300 22.600z"/><path d="M10 10.500c0 4 3.500 7.500 7.500 7.500l1.300-2-2.600-1.500-1.200 1c-1-.5-2-1.500-2.500-2.500l1-1.200L12 9.200z"/></svg>
  </a>

  <!-- VIDEO POPUP -->
  <dialog class="player" id="player" aria-label="Video">
    <button class="player__close" type="button" aria-label="Close video">&times;</button>
    <div class="player__frame"></div>
  </dialog>

  <!-- PHOTO POPUP -->
  <dialog class="lightbox" id="lightbox" aria-label="Food photo">
    <button class="player__close" type="button" data-close aria-label="Close photo">&times;</button>
    <img class="lightbox__image" src="data:," alt="">
    <div class="lightbox__nav">
      <button type="button" data-step="-1" aria-label="Previous photo">&#8249;</button>
      <span class="lightbox__count" aria-live="polite"></span>
      <button type="button" data-step="1" aria-label="Next photo">&#8250;</button>
    </div>
  </dialog>

  <script src="js/vendor/gsap.min.js"></script>
  <script src="js/vendor/ScrollTrigger.min.js"></script>
  <script src="js/vendor/SplitText.min.js"></script>
  <script src="js/vendor/lenis.min.js"></script>
  <script src="js/main.js"></script>
  <script src="js/animations.js"></script>
<?php foreach ($scripts ?? [] as $file): // extra JS files for one page ?>
  <script src="<?= $file ?>"></script>
<?php endforeach; ?>
</body>
</html>
