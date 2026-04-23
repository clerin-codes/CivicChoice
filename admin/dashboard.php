<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Admin Dashboard';
$pageCSS   = 'admin';
session_start();

// Admin guard
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /civicChoice/login.php');
    exit;
}

require_once '../config/db.php';

// ---- Stats ----
$totalProducts = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalUsers    = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalVotes    = (int)$pdo->query('SELECT COUNT(*) FROM votes')->fetchColumn();
$totalAreas    = (int)$pdo->query('SELECT COUNT(*) FROM areas')->fetchColumn();

// ---- Chart 1: Top 5 products by YES votes ----
$top5 = $pdo->query(
    "SELECT p.name, COUNT(v.id) AS yes_votes
       FROM products p
       JOIN votes v ON v.product_id = p.id
      WHERE v.vote = 'yes'
      GROUP BY p.id
      ORDER BY yes_votes DESC
      LIMIT 5"
)->fetchAll();

$chartBarLabels = array_column($top5, 'name');
$chartBarData   = array_column($top5, 'yes_votes');

// ---- Chart 2: YES vs NO totals ----
$yesNoRaw = $pdo->query(
    "SELECT vote, COUNT(*) AS count FROM votes GROUP BY vote"
)->fetchAll();
$yesNoMap = ['yes' => 0, 'no' => 0];
foreach ($yesNoRaw as $row) {
    $yesNoMap[$row['vote']] = (int)$row['count'];
}

// ---- Recent products ----
$recentProducts = $pdo->query(
    "SELECT p.name, c.name AS category, p.created_at
       FROM products p
       LEFT JOIN categories c ON c.id = p.category_id
      ORDER BY p.created_at DESC LIMIT 5"
)->fetchAll();

include '../includes/header.php';
?>

<div class="admin-layout">
  <?php include 'admin_sidebar.php'; ?>

  <div class="admin-content">
    <h1 class="admin-page-title">&#127968; Dashboard</h1>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <span class="stat-number"><?= $totalProducts ?></span>
        <span class="stat-label">&#128218; Total Products</span>
      </div>
      <div class="stat-card">
        <span class="stat-number"><?= $totalUsers ?></span>
        <span class="stat-label">&#128100; Registered Users</span>
      </div>
      <div class="stat-card">
        <span class="stat-number"><?= $totalVotes ?></span>
        <span class="stat-label">&#128203; Total Votes</span>
      </div>
      <div class="stat-card">
        <span class="stat-number"><?= $totalAreas ?></span>
        <span class="stat-label">&#128205; Areas</span>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
      <a href="/civicChoice/admin/manage_products.php" class="btn-primary">
        &#128218; Manage Products
      </a>
      <a href="/civicChoice/admin/manage_users.php" class="btn-secondary">
        &#128100; Manage Users
      </a>
      <a href="/civicChoice/admin/manage_areas.php" class="btn-secondary">
        &#128205; Manage Areas
      </a>
      <a href="/civicChoice/admin/reports.php" class="btn-secondary">
        &#128202; Reports
      </a>
      <a href="/civicChoice/add_product.php" class="btn-primary">
        &#43; Add Product
      </a>
    </div>

    <!-- Charts -->
    <div class="charts-grid">
      <!-- Bar Chart: Top 5 Products by YES Votes -->
      <div class="chart-card">
        <h3>&#127942; Top 5 Products by YES Votes</h3>
        <?php if (empty($top5)): ?>
          <p style="color:#9ca3af; text-align:center; padding:2rem 0;">No votes recorded yet.</p>
        <?php else: ?>
          <div class="chart-canvas-wrap">
            <canvas id="barChart"></canvas>
          </div>
        <?php endif; ?>
      </div>

      <!-- Doughnut Chart: YES vs NO -->
      <div class="chart-card">
        <h3>&#128202; YES vs NO Breakdown</h3>
        <?php if ($totalVotes === 0): ?>
          <p style="color:#9ca3af; text-align:center; padding:2rem 0;">No votes recorded yet.</p>
        <?php else: ?>
          <div class="chart-canvas-wrap">
            <canvas id="doughnutChart"></canvas>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Recent Products -->
    <div class="admin-table-wrap" style="margin-top:2rem;">
      <div class="admin-table-header">
        <h2>Recently Added Products</h2>
        <a href="/civicChoice/admin/manage_products.php" class="btn-primary"
           style="padding:0.3rem 0.8rem; font-size:0.85rem;">View All</a>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Added</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentProducts as $rp): ?>
            <tr>
              <td><?= htmlspecialchars($rp['name']) ?></td>
              <td><?= htmlspecialchars($rp['category'] ?? '—') ?></td>
              <td><?= date('M j, Y', strtotime($rp['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($recentProducts)): ?>
            <tr><td colspan="3" style="text-align:center; color:#9ca3af;">No products yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div><!-- /admin-content -->
</div><!-- /admin-layout -->

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  // Data injected from PHP
  const barLabels  = <?= json_encode(array_values($chartBarLabels)) ?>;
  const barData    = <?= json_encode(array_values(array_map('intval', $chartBarData))) ?>;
  const yesCount   = <?= (int)$yesNoMap['yes'] ?>;
  const noCount    = <?= (int)$yesNoMap['no'] ?>;
</script>
<script src="/civicChoice/js/admin_charts.js"></script>

<?php include '../includes/footer.php'; ?>
