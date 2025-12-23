<?php
/**
 * Footer Component
 * Reusable footer for all pages
 */
?>
  </main><!-- End #main -->

  <footer id="footer" class="footer">

    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-info">
          <a href="index.php" class="logo d-flex align-items-center">
            <span><?= SITE_NAME ?></span>
          </a>
          <p><?= htmlspecialchars(getFrontendSection('footer', 'description', getSetting('site_description', 'Education Bootstrap Template'))) ?></p>
          <div class="social-links d-flex mt-4">
            <a href="#"><i class="bi bi-twitter"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About us</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="contact.php">Contact</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>Our Courses</h4>
          <ul>
            <li><a href="courses.php">Web Design</a></li>
            <li><a href="courses.php">Web Development</a></li>
            <li><a href="courses.php">Product Management</a></li>
            <li><a href="courses.php">Marketing</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
          <h4>Contact Us</h4>
          <p>
            <?= htmlspecialchars(getFrontendSection('footer', 'address', 'A108 Adam Street, New York, NY 535022')) ?><br>
            <strong>Phone:</strong> <?= htmlspecialchars(getFrontendSection('footer', 'phone', '+1 5589 55488 55')) ?><br>
            <strong>Email:</strong> <?= htmlspecialchars(getFrontendSection('footer', 'email', getSetting('site_email', 'info@example.com'))) ?><br>
          </p>
        </div>

      </div>
    </div>

    <div class="container mt-4">
      <div class="copyright">
        &copy; Copyright <strong><span><?= SITE_NAME ?></span></strong>. All Rights Reserved
      </div>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>

  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="<?= ASSETS_URL ?>/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="<?= ASSETS_URL ?>/vendor/aos/aos.js"></script>
  <script src="<?= ASSETS_URL ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= ASSETS_URL ?>/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?= ASSETS_URL ?>/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="<?= ASSETS_URL ?>/vendor/php-email-form/validate.js"></script>

  <!-- Main JS File -->
  <script src="<?= ASSETS_URL ?>/js/main.js"></script>

</body>

</html>

