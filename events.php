<?php
/**
 * Events Page
 */

require_once __DIR__ . '/config/config.php';

$pageTitle = 'Events';
$pageDescription = 'Upcoming events';
$bodyClass = 'events-page';

// Get events from database
$events = getContent('event', null, null);

include __DIR__ . '/includes/header.php';
?>

<!-- Page Title -->
<div class="page-title" data-aos="fade">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1>Events</h1>
          <p class="mb-0">Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint voluptas consequatur ut a odio voluptatem.</p>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Events</li>
      </ol>
    </div>
  </nav>
</div>

<!-- Events Section -->
<section id="events" class="events section">
  <div class="container">
    <div class="row">
      <?php if (!empty($events)): ?>
        <?php foreach ($events as $event): ?>
          <div class="col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
            <div class="card">
              <?php if ($event['featured_image']): ?>
                <img src="admin/uploads/<?= htmlspecialchars($event['featured_image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($event['title']) ?>">
              <?php endif; ?>
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($event['title']) ?></h5>
                <p class="card-text"><?= htmlspecialchars($event['excerpt'] ?? substr(strip_tags($event['content']), 0, 150)) ?>...</p>
                <a href="#" class="btn btn-primary">Learn More</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <p>No events scheduled at this time.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

