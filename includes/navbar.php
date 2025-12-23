<?php
/**
 * Navbar Component
 * Reusable navigation bar for all pages
 */
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav id="navmenu" class="navmenu">
  <ul>
    <li><a href="index.php" class="<?= $currentPage == 'index' ? 'active' : '' ?>">Home</a></li>
    <li><a href="about.php" class="<?= $currentPage == 'about' ? 'active' : '' ?>">About</a></li>
    <li><a href="courses.php" class="<?= $currentPage == 'courses' ? 'active' : '' ?>">Courses</a></li>
    <li><a href="trainers.php" class="<?= $currentPage == 'trainers' ? 'active' : '' ?>">Trainers</a></li>
    <li><a href="events.php" class="<?= $currentPage == 'events' ? 'active' : '' ?>">Events</a></li>
    <li><a href="pricing.php" class="<?= $currentPage == 'pricing' ? 'active' : '' ?>">Pricing</a></li>
    <li><a href="contact.php" class="<?= $currentPage == 'contact' ? 'active' : '' ?>">Contact</a></li>
  </ul>
  <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>

