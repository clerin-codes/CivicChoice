<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Top Rated — CivicChoice';
$pageCSS   = 'home';
session_start();
require_once 'config/db.php';

$search = trim($_GET['search'] ?? '');

// Build query — rank by YES votes descending
$params = [];
$sql = '
    SELECT p.id, p.name, p.description, p.price_tier, p.image,
           c.name AS category,
           SUM(CASE WHEN v.vote=\'yes\' THEN 1 ELSE 0 END) AS yes_votes,
           SUM(CASE WHEN v.vote=\'no\'  THEN 1 ELSE 0 END) AS no_votes
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    LEFT JOIN votes      v ON v.product_id = p.id
    WHERE 1=1
';

if ($search) {
    $sql      .= ' AND p.name LIKE ?';
    $params[]  = '%' . $search . '%';
}

$sql .= ' GROUP BY p.id ORDER BY yes_votes DESC, p.name ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Page heading -->
<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
  <div>
    <h1 style="margin:0; color: var(--blue);">&#127942; Top Rated</h1>
    <p style="margin:0; color:#6b7280;">Community-ranked cultural products by YES votes</p>
  </div>
  <a href="/civicChoice/index.php" class="btn-secondary"
     style="padding:0.4rem 1rem; font-size:0.9rem;">&larr; All Products</a>
</div>

<!-- Search bar -->
<form method="GET" action="/civicChoice/top_rated.php" class="search-bar">
  <input type="text" name="search" placeholder="Search products..."
         value="<?= htmlspecialchars($search) ?>">
  <button type="submit" class="btn-primary" style="padding:0.6rem 1.25rem; white-space:nowrap;">
    Search
  </button>
  <?php if ($search): ?>
    <a href="/civicChoice/top_rated.php" class="btn-secondary"
       style="padding:0.6rem 1rem; white-space:nowrap;">Clear</a>
  <?php endif; ?>
</form>

<?php if (empty($products)): ?>
  <div class="card card-yellow" style="text-align:center; padding:3rem;">
    <p style="font-size:1.2rem; margin:0;">
      <?= $search ? 'No products match "' . htmlspecialchars($search) . '".' : 'No products yet!' ?>
    </p>
  </div>
<?php else: ?>
  <div class="admin-table-wrap">
    <table class="leaderboard-table">
      <thead>
        <tr>
          <th style="width:60px;">Rank</th>
          <th>Product</th>
          <th class="hide-mobile">Category</th>
          <th class="hide-mobile">Price Tier</th>
          <th style="text-align:center;">&#128077; Yes</th>
          <th style="text-align:center;">&#128078; No</th>
          <?php if (isset($_SESSION['user_id'])): ?>
            <th style="text-align:center;">Action</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $i => $p): ?>
          <?php
            $rank = $i + 1;
            if      ($rank === 1) $rankBadge = '&#127947;'; // 🥇
            elseif  ($rank === 2) $rankBadge = '&#129352;'; // 🥈
            elseif  ($rank === 3) $rankBadge = '&#129353;'; // 🥉
            else                  $rankBadge = "#$rank";
          ?>
          <tr>
            <td style="text-align:center; font-size:1.4rem;">
              <?= $rankBadge ?>
            </td>
            <td>
              <strong style="font-family:'Kalam',cursive;">
                <?= htmlspecialchars($p['name']) ?>
              </strong>
            </td>
            <td class="hide-mobile">
              <?php if ($p['category']): ?>
                <span class="badge badge-blue"><?= htmlspecialchars($p['category']) ?></span>
              <?php else: ?>
                <span style="color:#9ca3af;">—</span>
              <?php endif; ?>
            </td>
            <td class="hide-mobile">
              <span class="badge"><?= htmlspecialchars($p['price_tier'] ?? '—') ?></span>
            </td>
            <td style="text-align:center; color:#15803d; font-weight:700; font-size:1.1rem;">
              <?= (int)$p['yes_votes'] ?>
            </td>
            <td style="text-align:center; color:#b91c1c; font-weight:700; font-size:1.1rem;">
              <?= (int)$p['no_votes'] ?>
            </td>
            <?php if (isset($_SESSION['user_id'])): ?>
              <td style="text-align:center;">
                <a href="/civicChoice/vote.php?id=<?= (int)$p['id'] ?>"
                   class="btn-primary" style="padding:0.3rem 0.8rem; font-size:0.85rem;">
                  Vote
                </a>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
