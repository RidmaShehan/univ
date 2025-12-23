<?php
/**
 * Pricing Page
 */

require_once __DIR__ . '/config/config.php';

$pageTitle = 'Pricing';
$pageDescription = 'Our pricing plans';
$bodyClass = 'pricing-page';

include __DIR__ . '/includes/header.php';
?>

<!-- Page Title -->
<div class="page-title" data-aos="fade">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1>Pricing</h1>
          <p class="mb-0">Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint voluptas consequatur ut a odio voluptatem.</p>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Pricing</li>
      </ol>
    </div>
  </nav>
</div>

<!-- Pricing Section -->
<section id="pricing" class="pricing section">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="pricing-item">
          <h3>Free Plan</h3>
          <h4><sup>$</sup>0<span> / month</span></h4>
          <ul>
            <li>Quam adipiscing vitae proin</li>
            <li>Nec feugiat nisl pretium</li>
            <li>Nulla at volutpat diam uteera</li>
            <li class="na">Pharetra massa massa ultricies</li>
            <li class="na">Massa ultricies mi quis hendrerit</li>
          </ul>
          <a href="#" class="buy-btn">Buy Now</a>
        </div>
      </div>
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="pricing-item featured">
          <h3>Business Plan</h3>
          <h4><sup>$</sup>29<span> / month</span></h4>
          <ul>
            <li>Quam adipiscing vitae proin</li>
            <li>Nec feugiat nisl pretium</li>
            <li>Nulla at volutpat diam uteera</li>
            <li>Pharetra massa massa ultricies</li>
            <li>Massa ultricies mi quis hendrerit</li>
          </ul>
          <a href="#" class="buy-btn">Buy Now</a>
        </div>
      </div>
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="pricing-item">
          <h3>Developer Plan</h3>
          <h4><sup>$</sup>49<span> / month</span></h4>
          <ul>
            <li>Quam adipiscing vitae proin</li>
            <li>Nec feugiat nisl pretium</li>
            <li>Nulla at volutpat diam uteera</li>
            <li>Pharetra massa massa ultricies</li>
            <li>Massa ultricies mi quis hendrerit</li>
          </ul>
          <a href="#" class="buy-btn">Buy Now</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

