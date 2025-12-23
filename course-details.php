<?php
/**
 * Course Details Page
 */

require_once __DIR__ . '/config/config.php';

$slug = $_GET['slug'] ?? '';
$course = null;

if ($slug) {
    $course = getContent('course', $slug);
}

if (!$course) {
    header('Location: courses.php');
    exit;
}

$pageTitle = $course['title'];
$pageDescription = $course['excerpt'] ?? '';
$bodyClass = 'course-details-page';

include __DIR__ . '/includes/header.php';
?>

<!-- Page Title -->
<div class="page-title" data-aos="fade">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1><?= htmlspecialchars($course['title']) ?></h1>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li><a href="courses.php">Courses</a></li>
        <li class="current"><?= htmlspecialchars($course['title']) ?></li>
      </ol>
    </div>
  </nav>
</div>

<!-- Course Details Section -->
<section id="course-details" class="course-details section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <?php if ($course['featured_image']): ?>
          <img src="admin/uploads/<?= htmlspecialchars($course['featured_image']) ?>" class="img-fluid" alt="<?= htmlspecialchars($course['title']) ?>">
        <?php endif; ?>
        <h3><?= htmlspecialchars($course['title']) ?></h3>
        <div class="content">
          <?= $course['content'] ?>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="course-info d-flex justify-content-between align-items-center">
          <h5>Course Information</h5>
        </div>
        <ul>
          <li><strong>Type:</strong> <?= htmlspecialchars($course['type']) ?></li>
          <li><strong>Created:</strong> <?= date('F j, Y', strtotime($course['created_at'])) ?></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

