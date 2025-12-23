<?php
/**
 * Home Page
 * Main landing page
 */

require_once __DIR__ . '/config/config.php';

$pageTitle = 'Home';
$pageDescription = getSetting('site_description', 'Education Bootstrap Template');
$bodyClass = 'index-page';

// Get courses for display
$courses = getContent('course', null, 3);

include __DIR__ . '/includes/header.php';
?>

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
      <?php 
      $heroBg = getFrontendSectionImage('home', 'hero_bg');
      $heroBgPath = $heroBg ? 'admin/uploads/' . htmlspecialchars($heroBg) : ASSETS_URL . '/img/hero-bg.jpg';
      ?>
      <img src="<?= $heroBgPath ?>" alt="" data-aos="fade-in">
      <div class="container">
        <h2 data-aos="fade-up" data-aos-delay="100"><?= getFrontendSection('home', 'hero_title', 'Learning Today,<br>Leading Tomorrow') ?></h2>
        <p data-aos="fade-up" data-aos-delay="200"><?= htmlspecialchars(getFrontendSection('home', 'hero_subtitle', 'We are team of talented designers making websites with Bootstrap')) ?></p>
        <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
          <a href="<?= getFrontendSection('home', 'hero_button_link', 'courses.php') ?>" class="btn-get-started"><?= htmlspecialchars(getFrontendSection('home', 'hero_button_text', 'Get Started')) ?></a>
        </div>
      </div>
    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
            <img src="<?= ASSETS_URL ?>/img/about.jpg" class="img-fluid" alt="">
          </div>
          <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">
            <h3><?= htmlspecialchars(getFrontendSection('home', 'about_title', 'Voluptatem dignissimos provident quasi corporis')) ?></h3>
            <p class="fst-italic">
              <?= htmlspecialchars(getFrontendSection('home', 'about_subtitle', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.')) ?>
            </p>
            <ul>
              <?php 
              $aboutPoints = getFrontendSection('home', 'about_points', '[]');
              $points = json_decode($aboutPoints, true) ?: [
                  'Ullamco laboris nisi ut aliquip ex ea commodo consequat.',
                  'Duis aute irure dolor in reprehenderit in voluptate velit.',
                  'Ullamco laboris nisi ut aliquip ex ea commodo consequat.'
              ];
              foreach ($points as $point): 
              ?>
                <li><i class="bi bi-check-circle"></i> <span><?= htmlspecialchars($point) ?></span></li>
              <?php endforeach; ?>
            </ul>
            <a href="about.php" class="read-more"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </section><!-- /About Section -->

    <!-- Counts Section -->
    <section id="counts" class="section counts light-background">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <?php 
          $statistics = getStatistics();
          if (!empty($statistics)):
            foreach ($statistics as $stat): 
          ?>
            <div class="col-lg-3 col-md-6">
              <div class="stats-item text-center w-100 h-100">
                <span data-purecounter-start="0" data-purecounter-end="<?= htmlspecialchars($stat['value']) ?>" data-purecounter-duration="1" class="purecounter"></span>
                <p><?= htmlspecialchars($stat['label']) ?></p>
              </div>
            </div>
          <?php 
            endforeach;
          else:
            // Default fallback
          ?>
            <div class="col-lg-3 col-md-6">
              <div class="stats-item text-center w-100 h-100">
                <span data-purecounter-start="0" data-purecounter-end="1232" data-purecounter-duration="1" class="purecounter"></span>
                <p>Students</p>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="stats-item text-center w-100 h-100">
                <span data-purecounter-start="0" data-purecounter-end="64" data-purecounter-duration="1" class="purecounter"></span>
                <p>Courses</p>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="stats-item text-center w-100 h-100">
                <span data-purecounter-start="0" data-purecounter-end="42" data-purecounter-duration="1" class="purecounter"></span>
                <p>Events</p>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="stats-item text-center w-100 h-100">
                <span data-purecounter-start="0" data-purecounter-end="24" data-purecounter-duration="1" class="purecounter"></span>
                <p>Trainers</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section><!-- /Counts Section -->

    <!-- Courses Section -->
    <section id="courses" class="courses section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Courses</h2>
        <p>Popular Courses</p>
      </div>
      <div class="container">
        <div class="row">
          <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $course): ?>
              <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                <div class="course-item">
                  <?php if ($course['featured_image']): ?>
                    <img src="admin/uploads/<?= htmlspecialchars($course['featured_image']) ?>" class="img-fluid" alt="<?= htmlspecialchars($course['title']) ?>">
                  <?php else: ?>
                    <img src="<?= ASSETS_URL ?>/img/course-1.jpg" class="img-fluid" alt="<?= htmlspecialchars($course['title']) ?>">
                  <?php endif; ?>
                  <div class="course-content">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <p class="category"><?= htmlspecialchars($course['type']) ?></p>
                    </div>
                    <h3><a href="course-details.php?slug=<?= htmlspecialchars($course['slug']) ?>"><?= htmlspecialchars($course['title']) ?></a></h3>
                    <p class="description"><?= htmlspecialchars($course['excerpt'] ?? substr(strip_tags($course['content']), 0, 100)) ?>...</p>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <!-- Default courses if none in database -->
            <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
              <div class="course-item">
                <img src="<?= ASSETS_URL ?>/img/course-1.jpg" class="img-fluid" alt="...">
                <div class="course-content">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="category">Web Development</p>
                    <p class="price">$169</p>
                  </div>
                  <h3><a href="course-details.php">Website Design</a></h3>
                  <p class="description">Et architecto provident deleniti facere repellat nobis iste.</p>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section><!-- /Courses Section -->

<?php include __DIR__ . '/includes/footer.php'; ?>

