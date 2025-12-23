<?php
/**
 * Header Component
 * Reusable header for all pages
 */
$pageTitle = $pageTitle ?? 'Home';
$pageDescription = $pageDescription ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= htmlspecialchars($pageTitle) ?> - <?= SITE_NAME ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="<?= ASSETS_URL ?>/img/favicon.png" rel="icon">
  <link href="<?= ASSETS_URL ?>/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= ASSETS_URL ?>/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= ASSETS_URL ?>/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= ASSETS_URL ?>/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?= ASSETS_URL ?>/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?= ASSETS_URL ?>/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?= ASSETS_URL ?>/css/main.css" rel="stylesheet">
</head>

<body class="<?= $bodyClass ?? 'index-page' ?>">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.php" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename"><?= SITE_NAME ?></h1>
      </a>

      <?php include __DIR__ . '/navbar.php'; ?>

      <a class="btn-getstarted" href="courses.php">Get Started</a>

    </div>
  </header>

  <main class="main">

