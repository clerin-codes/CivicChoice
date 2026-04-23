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
<section class="hero hero--animated">
  <!-- MagicRings WebGL canvas — fills the hero background -->
  <canvas id="heroRings" aria-hidden="true"></canvas>

  <div class="hero-content">
    <!-- Emoji bounces in -->
    <span class="hero-icon" aria-hidden="true">🎨</span>

    <!-- Clip-reveal title — each word slides up from behind a mask -->
    <h1 class="hero-title" id="heroTitle" aria-label="Discover Local Culture">
      <span class="vp-word" data-accent="false">Discover</span>
      <span class="vp-word" data-accent="false">Local </span>
      <span class="vp-word" data-accent="true">Culture </span>
    </h1>

    <!-- Subtitle fades in after title -->
    <p class="hero-sub">Browse and vote on the best cultural products, events, and services in your community.</p>

    <!-- CTA buttons slide up last -->
    <div class="hero-cta">
      <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="/civicChoice/register.php" class="btn-primary hero-btn"
           style="background: white; color: #2d5da1; margin-right: 0.75rem;">Join Now</a>
        <a href="/civicChoice/top_rated.php" class="btn-secondary hero-btn hero-btn--sec"
           style="background: rgba(255,255,255,0.15); color: white; border-color: rgba(255,255,255,0.5);">
          Top Rated 🏆
        </a>
      <?php else: ?>
        <a href="/civicChoice/vote.php" class="btn-primary hero-btn"
           style="background: white; color: #2d5da1; margin-right: 0.75rem;">Vote Now</a>
        <a href="/civicChoice/top_rated.php" class="btn-secondary hero-btn hero-btn--sec"
           style="background: rgba(255,255,255,0.15); color: white; border-color: rgba(255,255,255,0.5);">
          Leaderboard 🏆
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ── Marquee Strip ──────────────────────────────────────── -->
<?php
$marqueeItemsA = ['Vote Now 🗳️', 'Community Choice', 'Top Rated ⭐', 'Discover Local Culture', 'Be Heard', 'Your Vote Counts', 'CivicChoice'];
$marqueeItemsB = ['Cultural Products', 'Support Local', 'Rate & Review', 'Community Driven', 'Make an Impact', 'Join the Vote', 'Browse Events'];
$sepA = '<span class="marquee-star">✦</span>';
$sepB = '<span class="marquee-star">◆</span>';

// Build inner content (doubled for seamless loop)
function buildMarqueeRow(array $items, string $sep): string {
    $html = '';
    foreach ($items as $item) {
        $html .= '<span class="marquee-item">' . htmlspecialchars($item) . '</span>' . $sep;
    }
    return $html . $html; // duplicate for seamless loop
}
?>

<div class="marquee-strip" aria-hidden="true">
  <div class="marquee-inner">
    <?= buildMarqueeRow($marqueeItemsA, $sepA) ?>
  </div>
</div>
<div class="marquee-strip" aria-hidden="true">
  <div class="marquee-inner going-right">
    <?= buildMarqueeRow($marqueeItemsB, $sepB) ?>
  </div>
</div>

<!-- ── Orbit Showcase ─────────────────────────────────────── -->
<?php
$orbitImages = [
    'civicChoice1.jpg', 'civicChoice2.jpg', 'civicChoice3.jpg',
    'civicChoice4.jpg', 'civicChoice5.jpg', 'civicChoice6.jpg',
];
?>
<div class="orbit-section">
  <!-- Animated centre text -->
  <div class="orbit-heading-wrap">
    <p class="orbit-eyebrow">✦ Explore ✦</p>
    <h2 class="orbit-headline">
      <span class="oh-word" style="--i:0"><span class="oh-inner">Community</span></span>
      <span
        class="orbit-rotating"
        id="orbitRotatingText"
        data-texts="Showcase|Stories|Culture|Voices"
        data-rotation-interval="2200"
      >
        <span class="orbit-rotating-sr">Community Showcase</span>
        <span class="orbit-rotating-stage" aria-hidden="true"></span>
      </span>
    </h2>
    <p class="orbit-sub">Real people. Real culture. Real votes.</p>
  </div>
  <div class="orbit-outer">
    <div class="orbit-wrap" id="orbitWrap">
      <?php foreach ($orbitImages as $i => $imgFile): ?>
        <div class="orbit-item" data-index="<?= $i ?>">
          <img src="/civicChoice/assets/<?= htmlspecialchars($imgFile) ?>"
               alt="Community image <?= $i + 1 ?>"
               draggable="false">
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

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
<script src="/civicChoice/js/magic_rings.js"></script>
<script src="/civicChoice/js/home_animations.js"></script>
<script>
  // Boot MagicRings on the hero canvas
  (function () {
    var canvas = document.getElementById('heroRings');
    if (!canvas) return;
    new MagicRings(canvas, {
      color:         '#4a7fd4',
      colorTwo:      '#ff6b6b',
      ringCount:     7,
      speed:         0.7,
      attenuation:   9,
      lineThickness: 2.2,
      baseRadius:    0.28,
      radiusStep:    0.11,
      scaleRate:     0.12,
      opacity:       0.75,
      noiseAmount:   0.05,
      ringGap:       1.6,
      fadeIn:        0.6,
      fadeOut:       0.55,
      followMouse:   true,
      mouseInfluence:0.12,
      hoverScale:    1.1,
      parallax:      0.03,
      clickBurst:    true,
    });
  }());
</script>
