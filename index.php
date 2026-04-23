<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Home — CivicChoice';
$pageCSS   = 'home';
session_start();
require_once 'config/db.php';

// ---- Category filter ----
$categoryFilter = trim($_GET['category'] ?? '');
$search         = trim($_GET['search']   ?? '');

// ---- Fetch all categories for tabs ----
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();

// ---- Build products query ----
$params = [];
$sql = '
    SELECT p.id, p.name, p.description, p.price_tier, p.image,
           c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    WHERE 1=1
';

if ($categoryFilter && $categoryFilter !== 'All') {
    $sql    .= ' AND c.name = ?';
    $params[] = $categoryFilter;
}
if ($search) {
    $sql    .= ' AND p.name LIKE ?';
    $params[] = '%' . $search . '%';
}

$sql .= ' ORDER BY p.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// ---- Vote counts per product (only if logged in) ----
$userVotes = [];
if (isset($_SESSION['user_id'])) {
    $vstmt = $pdo->prepare('SELECT product_id, vote FROM votes WHERE user_id = ?');
    $vstmt->execute([$_SESSION['user_id']]);
    foreach ($vstmt->fetchAll() as $row) {
        $userVotes[(int)$row['product_id']] = $row['vote'];
    }
}

// Fetch total vote counts for all products
$countStmt = $pdo->query(
    'SELECT product_id,
            SUM(CASE WHEN vote=\'yes\' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN vote=\'no\'  THEN 1 ELSE 0 END) AS no_count
     FROM votes GROUP BY product_id'
);
$voteCounts = [];
foreach ($countStmt->fetchAll() as $row) {
    $voteCounts[(int)$row['product_id']] = $row;
}

include 'includes/header.php';
?>

<!-- Hero Banner -->
<section class="hero">
  <h1>&#127912; Discover Local Culture</h1>
  <p>Browse and vote on the best cultural products, events, and services in your community.</p>
  <?php if (!isset($_SESSION['user_id'])): ?>
    <a href="/civicChoice/register.php" class="btn-primary"
       style="background: white; color: #2d5da1; margin-right: 0.75rem;">Join Now</a>
    <a href="/civicChoice/top_rated.php" class="btn-secondary"
       style="background: rgba(255,255,255,0.15); color: white; border-color: rgba(255,255,255,0.5);">
      Top Rated &#127942;
    </a>
  <?php else: ?>
    <a href="/civicChoice/vote.php" class="btn-primary"
       style="background: white; color: #2d5da1; margin-right: 0.75rem;">Vote Now</a>
    <a href="/civicChoice/top_rated.php" class="btn-secondary"
       style="background: rgba(255,255,255,0.15); color: white; border-color: rgba(255,255,255,0.5);">
      Leaderboard &#127942;
    </a>
  <?php endif; ?>
</section>

<!-- Category Filter Tabs -->
<div class="category-tabs">
  <a href="/civicChoice/index.php"
     class="category-tab <?= $categoryFilter === '' || $categoryFilter === 'All' ? 'active' : '' ?>">
    All
  </a>
  <?php foreach ($categories as $cat): ?>
    <a href="/civicChoice/index.php?category=<?= urlencode($cat['name']) ?>"
       class="category-tab <?= $categoryFilter === $cat['name'] ? 'active' : '' ?>">
      <?= htmlspecialchars($cat['name']) ?>
    </a>
  <?php endforeach; ?>
</div>

<!-- Section heading + count -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
  <h2 style="margin:0;">
    <?php if ($categoryFilter && $categoryFilter !== 'All'): ?>
      <?= htmlspecialchars($categoryFilter) ?> Products
    <?php else: ?>
      All Products
    <?php endif; ?>
    <span style="font-family:'Patrick Hand',cursive; font-size:1rem; color:#6b7280; font-weight:400;">
      (<?= count($products) ?> found)
    </span>
  </h2>
  <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="/civicChoice/add_product.php" class="btn-primary" style="padding: 0.4rem 1rem; font-size:0.9rem;">
      + Add Product
    </a>
  <?php endif; ?>
</div>

<!-- Product Grid -->
<?php if (empty($products)): ?>
  <div class="card card-yellow" style="text-align:center; padding: 3rem;">
    <p style="font-size:1.2rem; margin:0;">No products found yet. Check back soon!</p>
  </div>
<?php else: ?>
  <div class="products-grid">
    <?php foreach ($products as $p): ?>
      <?php
        $pid  = (int)$p['id'];
        $yc   = (int)($voteCounts[$pid]['yes_count'] ?? 0);
        $nc   = (int)($voteCounts[$pid]['no_count']  ?? 0);
        $myVote = $userVotes[$pid] ?? null;
      ?>
      <div class="product-card">
        <!-- Image -->
        <?php if ($p['image']): ?>
          <div class="product-card-img">
            <img src="/civicChoice/uploads/products/<?= htmlspecialchars($p['image']) ?>"
                 alt="<?= htmlspecialchars($p['name']) ?>">
          </div>
        <?php else: ?>
          <div class="img-placeholder">&#127912;</div>
        <?php endif; ?>

        <div class="product-card-body">
          <h3 class="product-card-title"><?= htmlspecialchars($p['name']) ?></h3>

          <div class="product-card-meta">
            <?php if ($p['category_name']): ?>
              <span class="badge badge-blue"><?= htmlspecialchars($p['category_name']) ?></span>
            <?php endif; ?>
            <?php if ($p['price_tier']): ?>
              <span class="badge"><?= htmlspecialchars($p['price_tier']) ?></span>
            <?php endif; ?>
          </div>

          <?php if ($p['description']): ?>
            <p style="color:#4b5563; font-size:0.95rem; margin:0; overflow:hidden;
                      display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical;">
              <?= htmlspecialchars($p['description']) ?>
            </p>
          <?php endif; ?>
        </div>

        <div class="product-card-footer">
          <div class="vote-counts">
            <span style="color:#15803d; font-weight:600;">&#128077; <?= $yc ?></span>
            <span style="color:#6b7280;">|</span>
            <span style="color:#b91c1c; font-weight:600;">&#128078; <?= $nc ?></span>
          </div>
          <?php if ($myVote): ?>
            <span class="voted-badge voted-badge-<?= $myVote ?>">
              <?= $myVote === 'yes' ? '&#10003; Voted Yes' : '&#10007; Voted No' ?>
            </span>
          <?php else: ?>
            <a href="/civicChoice/vote.php?id=<?= $pid ?>" class="btn-primary"
               style="padding:0.35rem 0.9rem; font-size:0.9rem;">Vote Now &rarr;</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
