<?php
/**
 * Courses Page
 */

require_once __DIR__ . '/config/config.php';

$pageTitle = 'Courses';
$pageDescription = 'Browse our courses';
$bodyClass = 'courses-page';

// Get courses from database
$courses = getContent('course', null, null);

include __DIR__ . '/includes/header.php';
?>

<!-- Page Title -->
<div class="page-title" data-aos="fade">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1>Courses</h1>
          <p class="mb-0">Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint voluptas consequatur ut a odio voluptatem. Sit dolorum debitis veritatis natus dolores. Quasi ratione sint. Sit quaerat ipsum dolorem.</p>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Courses</li>
      </ol>
    </div>
  </nav>
</div><!-- End Page Title -->

<!-- Courses Section -->
<section id="courses" class="courses section">
  <div class="container">
    <div class="row">
      <?php if (!empty($courses)): ?>
        <?php foreach ($courses as $course): ?>
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
              <?php if ($course['featured_image']): ?>
                <img src="admin/uploads/<?= htmlspecialchars($course['featured_image']) ?>" class="img-fluid" alt="<?= htmlspecialchars($course['title']) ?>">
              <?php else: ?>
                <img src="assets/img/course-1.jpg" class="img-fluid" alt="<?= htmlspecialchars($course['title']) ?>">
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
            <img src="assets/img/course-1.jpg" class="img-fluid" alt="...">
            <div class="course-content">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="category">Web Development</p>
                <p class="price">$169</p>
              </div>
              <h3><a href="course-details.php">Website Design</a></h3>
              <p class="description">Et architecto provident deleniti facere repellat nobis iste. Id facere quia quae dolores dolorem tempore.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-md-0" data-aos="zoom-in" data-aos-delay="200">
          <div class="course-item">
            <img src="assets/img/course-2.jpg" class="img-fluid" alt="...">
            <div class="course-content">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="category">Marketing</p>
                <p class="price">$250</p>
              </div>
              <h3><a href="course-details.php">Search Engine Optimization</a></h3>
              <p class="description">Et architecto provident deleniti facere repellat nobis iste. Id facere quia quae dolores dolorem tempore.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="300">
          <div class="course-item">
            <img src="assets/img/course-3.jpg" class="img-fluid" alt="...">
            <div class="course-content">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="category">Content</p>
                <p class="price">$180</p>
              </div>
              <h3><a href="course-details.php">Copywriting</a></h3>
              <p class="description">Et architecto provident deleniti facere repellat nobis iste. Id facere quia quae dolores dolorem tempore.</p>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section><!-- /Courses Section -->

<?php include __DIR__ . '/includes/footer.php'; ?>

