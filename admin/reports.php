<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Reports';
$pageCSS   = 'admin';
session_start();

// Admin guard
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /civicChoice/login.php');
    exit;
}

require_once '../config/db.php';

// ---- YES vs NO per category ----
$catVotes = $pdo->query(
    "SELECT c.name AS category,
            SUM(CASE WHEN v.vote='yes' THEN 1 ELSE 0 END) AS yes_votes,
            SUM(CASE WHEN v.vote='no'  THEN 1 ELSE 0 END) AS no_votes
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.id
     LEFT JOIN votes    v ON v.product_id  = p.id
     GROUP BY c.id
     ORDER BY c.name ASC"
)->fetchAll();

$catLabels  = array_column($catVotes, 'category');
$catYesData = array_column($catVotes, 'yes_votes');
$catNoData  = array_column($catVotes, 'no_votes');

// ---- Top 10 products by YES ----
$top10 = $pdo->query(
    "SELECT p.name,
            SUM(CASE WHEN v.vote='yes' THEN 1 ELSE 0 END) AS yes_votes,
            SUM(CASE WHEN v.vote='no'  THEN 1 ELSE 0 END) AS no_votes,
            c.name AS category
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     LEFT JOIN votes v ON v.product_id = p.id
     GROUP BY p.id
     ORDER BY yes_votes DESC LIMIT 10"
)->fetchAll();

// ---- Overall summary ----
$totalYes  = (int)$pdo->query("SELECT COUNT(*) FROM votes WHERE vote='yes'")->fetchColumn();
$totalNo   = (int)$pdo->query("SELECT COUNT(*) FROM votes WHERE vote='no'")->fetchColumn();
$totalVotes = $totalYes + $totalNo;

include '../includes/header.php';
?>

<div class="admin-layout">
  <?php include 'admin_sidebar.php'; ?>

  <div class="admin-content">
    <h1 class="admin-page-title">&#128202; Reports &amp; Analytics</h1>

    <!-- Summary cards -->
    <div class="stats-grid" style="margin-bottom:2rem;">
      <div class="stat-card">
        <span class="stat-number"><?= $totalVotes ?></span>
        <span class="stat-label">Total Votes</span>
      </div>
      <div class="stat-card">
        <span class="stat-number" style="color:#15803d;"><?= $totalYes ?></span>
        <span class="stat-label">&#128077; YES Votes</span>
      </div>
      <div class="stat-card">
        <span class="stat-number" style="color:#b91c1c;"><?= $totalNo ?></span>
        <span class="stat-label">&#128078; NO Votes</span>
      </div>
      <div class="stat-card">
        <span class="stat-number">
          <?= $totalVotes > 0 ? round($totalYes / $totalVotes * 100) : 0 ?>%
        </span>
        <span class="stat-label">Approval Rate</span>
      </div>
    </div>

    <!-- Category chart -->
    <div class="chart-card" style="margin-bottom:2rem;">
      <h3>&#127912; Votes by Category</h3>
      <?php if ($totalVotes === 0): ?>
        <p style="color:#9ca3af; text-align:center; padding:2rem 0;">No votes recorded yet.</p>
      <?php else: ?>
        <div class="chart-canvas-wrap" style="height:320px;">
          <canvas id="categoryChart"></canvas>
        </div>
      <?php endif; ?>
    </div>

    <!-- Top 10 products table -->
    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h2>&#127942; Top 10 Products by YES Votes</h2>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>Rank</th>
            <th>Product</th>
            <th>Category</th>
            <th style="text-align:center;">&#128077; YES</th>
            <th style="text-align:center;">&#128078; NO</th>
            <th style="text-align:center;">Approval</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($top10 as $i => $p): ?>
            <?php
              $yv    = (int)$p['yes_votes'];
              $nv    = (int)$p['no_votes'];
              $tot   = $yv + $nv;
              $appr  = $tot > 0 ? round($yv / $tot * 100) : 0;
            ?>
            <tr>
              <td style="text-align:center; font-family:'Kalam',cursive; font-size:1.2rem;">
                <?= $i + 1 ?>
              </td>
              <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
              <td>
                <?php if ($p['category']): ?>
                  <span class="badge badge-blue"><?= htmlspecialchars($p['category']) ?></span>
                <?php else: ?><span style="color:#9ca3af;">—</span><?php endif; ?>
              </td>
              <td style="text-align:center; color:#15803d; font-weight:700;"><?= $yv ?></td>
              <td style="text-align:center; color:#b91c1c; font-weight:700;"><?= $nv ?></td>
              <td style="text-align:center;">
                <span style="font-family:'Kalam',cursive; color:<?= $appr >= 50 ? '#15803d' : '#b91c1c' ?>;">
                  <?= $appr ?>%
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($top10)): ?>
            <tr>
              <td colspan="6" style="text-align:center; color:#9ca3af; padding:2rem;">
                No votes yet.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div><!-- /admin-content -->
</div><!-- /admin-layout -->

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  const catLabels  = <?= json_encode(array_values($catLabels)) ?>;
  const catYesData = <?= json_encode(array_values(array_map('intval', $catYesData))) ?>;
  const catNoData  = <?= json_encode(array_values(array_map('intval', $catNoData))) ?>;
</script>
<script src="/civicChoice/js/admin_charts.js"></script>

<?php include '../includes/footer.php'; ?>
