<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
// Admin-only shared sidebar include
// Usage: include this file AFTER require ../config/db.php and the admin guard

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="admin-sidebar">
  <h3>Admin Panel</h3>

  <a href="/civicChoice/admin/dashboard.php"
     class="admin-nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
    &#127968; Dashboard
  </a>
  <a href="/civicChoice/admin/manage_products.php"
     class="admin-nav-link <?= $currentPage === 'manage_products.php' ? 'active' : '' ?>">
    &#128218; Products
  </a>
  <a href="/civicChoice/admin/manage_users.php"
     class="admin-nav-link <?= $currentPage === 'manage_users.php' ? 'active' : '' ?>">
    &#128100; Users
  </a>
  <a href="/civicChoice/admin/manage_areas.php"
     class="admin-nav-link <?= $currentPage === 'manage_areas.php' ? 'active' : '' ?>">
    &#128205; Areas
  </a>
  <a href="/civicChoice/admin/reports.php"
     class="admin-nav-link <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
    &#128202; Reports
  </a>

  <hr class="divider" style="margin:1rem 0;">

  <a href="/civicChoice/index.php" class="admin-nav-link">
    &#8592; View Site
  </a>
  <a href="/civicChoice/logout.php" class="admin-nav-link"
     style="color:var(--accent);">
    &#128274; Logout
  </a>
</nav>
