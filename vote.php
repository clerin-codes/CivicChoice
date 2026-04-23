<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Vote';
$pageCSS   = 'vote';
session_start();
require_once 'config/db.php';
require_once 'includes/auth_check.php';

$userId     = (int)$_SESSION['user_id'];
$productId  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$voted      = isset($_GET['voted']) ? htmlspecialchars($_GET['voted']) : '';
$errorMsg   = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';

// ============================================================
// SINGLE PRODUCT VIEW
// ============================================================
if ($productId > 0) {
    $stmt = $pdo->prepare(
        'SELECT p.*, c.name AS category_name
           FROM products p
           LEFT JOIN categories c ON c.id = p.category_id
          WHERE p.id = ?'
    );
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        header('Location: /civicChoice/vote.php?error=' . urlencode('Product not found.'));
        exit;
    }

    // Get this user's existing vote
    $myVoteStmt = $pdo->prepare('SELECT vote FROM votes WHERE user_id = ? AND product_id = ?');
    $myVoteStmt->execute([$userId, $productId]);
    $myVote = $myVoteStmt->fetchColumn();

    // Get vote counts
    $countStmt = $pdo->prepare(
        'SELECT SUM(CASE WHEN vote=\'yes\' THEN 1 ELSE 0 END) AS yes_count,
                SUM(CASE WHEN vote=\'no\'  THEN 1 ELSE 0 END) AS no_count
           FROM votes WHERE product_id = ?'
    );
    $countStmt->execute([$productId]);
    $counts = $countStmt->fetch();
    $yesCount = (int)($counts['yes_count'] ?? 0);
    $noCount  = (int)($counts['no_count']  ?? 0);
    $total    = $yesCount + $noCount;
    $yesPct   = $total > 0 ? round($yesCount / $total * 100) : 0;
    $noPct    = $total > 0 ? round($noCount  / $total * 100) : 0;

    include 'includes/header.php';
    ?>

    <div class="vote-header">
      <h1>&#128203; Cast Your Vote</h1>
      <p style="color:#6b7280;">Your voice shapes the community leaderboard</p>
    </div>

    <?php if ($errorMsg): ?>
      <div class="alert alert-error" style="max-width:640px; margin:0 auto 1.5rem;">
        <?= $errorMsg ?>
      </div>
    <?php endif; ?>
    <?php if ($voted): ?>
      <div class="alert alert-success" style="max-width:640px; margin:0 auto 1.5rem;">
        Your vote has been recorded! You voted <strong><?= strtoupper($voted) ?></strong>.
      </div>
    <?php endif; ?>

    <div class="vote-product-card">
      <?php if ($product['image']): ?>
        <img src="/civicChoice/uploads/products/<?= htmlspecialchars($product['image']) ?>"
             alt="<?= htmlspecialchars($product['name']) ?>">
      <?php else: ?>
        <div style="width:100%; height:280px; background:var(--muted); display:flex;
                    align-items:center; justify-content:center; font-size:4rem; border-bottom:3px solid #2d2d2d;">
          &#127912;
        </div>
      <?php endif; ?>

      <div class="vote-product-body">
        <h2><?= htmlspecialchars($product['name']) ?></h2>

        <div style="display:flex; gap:0.6rem; margin-bottom:1rem; flex-wrap:wrap;">
          <?php if ($product['category_name']): ?>
            <span class="badge badge-blue"><?= htmlspecialchars($product['category_name']) ?></span>
          <?php endif; ?>
          <span class="badge"><?= htmlspecialchars($product['price_tier'] ?? 'Affordable') ?></span>
        </div>

        <?php if ($product['description']): ?>
          <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <?php endif; ?>

        <!-- Vote counts + progress bars -->
        <div class="vote-counts-detail">
          <div style="flex:1;">
            <div class="vote-bar-label">
              <span class="vote-count-yes">&#128077; Yes — <?= $yesCount ?></span>
              <span><?= $yesPct ?>%</span>
            </div>
            <div class="vote-bar-track">
              <div class="vote-bar-fill-yes" id="yes-bar" style="width:<?= $yesPct ?>%;"></div>
            </div>
          </div>
          <div style="flex:1;">
            <div class="vote-bar-label">
              <span class="vote-count-no">&#128078; No — <?= $noCount ?></span>
              <span><?= $noPct ?>%</span>
            </div>
            <div class="vote-bar-track">
              <div class="vote-bar-fill-no" id="no-bar" style="width:<?= $noPct ?>%;"></div>
            </div>
          </div>
        </div>

        <!-- Vote buttons or badge -->
        <div class="vote-action">
          <?php if ($myVote): ?>
            <span class="voted-badge voted-badge-<?= $myVote ?>" style="font-size:1.1rem; padding:0.6rem 1.5rem;">
              <?= $myVote === 'yes' ? '&#10003; You voted YES' : '&#10007; You voted NO' ?>
            </span>
            <span style="color:#6b7280; font-size:0.9rem;">
              (vote again to change)
            </span>
          <?php endif; ?>

          <!-- AJAX-powered vote buttons (always shown so user can change vote) -->
          <form id="vote-form" data-product="<?= $productId ?>" style="display:flex; gap:0.75rem;">
            <input type="hidden" name="product_id" value="<?= $productId ?>">
            <button type="button" class="btn-yes" data-vote="yes">
              &#128077; YES
            </button>
            <button type="button" class="btn-no" data-vote="no">
              &#128078; NO
            </button>
          </form>
        </div>

        <div style="margin-top:1.5rem;">
          <a href="/civicChoice/vote.php" class="btn-secondary"
             style="font-size:0.9rem; padding:0.4rem 1rem;">&larr; Back to all products</a>
        </div>
      </div><!-- /vote-product-body -->
    </div><!-- /vote-product-card -->

    <script src="/civicChoice/js/vote.js"></script>
    <?php include 'includes/footer.php'; ?>
    <?php exit; ?>
<?php } // end single product view ?>

<?php
// ============================================================
// ALL PRODUCTS LIST VIEW
// ============================================================

// Fetch all products
$allProducts = $pdo->query(
    'SELECT p.id, p.name, p.description, p.image, p.price_tier, c.name AS category_name
       FROM products p
       LEFT JOIN categories c ON c.id = p.category_id
      ORDER BY p.created_at DESC'
)->fetchAll();

// Fetch this user's votes
$userVotesStmt = $pdo->prepare('SELECT product_id, vote FROM votes WHERE user_id = ?');
$userVotesStmt->execute([$userId]);
$userVotes = [];
foreach ($userVotesStmt->fetchAll() as $r) {
    $userVotes[(int)$r['product_id']] = $r['vote'];
}

// Fetch all vote counts
$allCountsStmt = $pdo->query(
    'SELECT product_id,
            SUM(CASE WHEN vote=\'yes\' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN vote=\'no\'  THEN 1 ELSE 0 END) AS no_count
     FROM votes GROUP BY product_id'
);
$allCounts = [];
foreach ($allCountsStmt->fetchAll() as $r) {
    $allCounts[(int)$r['product_id']] = $r;
}

include 'includes/header.php';
?>

<div class="vote-header">
  <h1>&#128203; Vote on Products</h1>
  <p style="color:#6b7280;">Cast your YES or NO on local cultural products</p>
</div>

<?php if ($errorMsg): ?>
  <div class="alert alert-error"><?= $errorMsg ?></div>
<?php endif; ?>

<?php if (empty($allProducts)): ?>
  <div class="card card-yellow" style="text-align:center; padding:3rem;">
    <p style="font-size:1.2rem; margin:0;">No products available yet. Check back soon!</p>
  </div>
<?php else: ?>
  <div class="vote-list">
    <?php foreach ($allProducts as $p): ?>
      <?php
        $pid    = (int)$p['id'];
        $yc     = (int)($allCounts[$pid]['yes_count'] ?? 0);
        $nc     = (int)($allCounts[$pid]['no_count']  ?? 0);
        $myVote = $userVotes[$pid] ?? null;
      ?>
      <div class="vote-list-card" id="vote-card-<?= $pid ?>">
        <h3><?= htmlspecialchars($p['name']) ?></h3>

        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
          <?php if ($p['category_name']): ?>
            <span class="badge badge-blue"><?= htmlspecialchars($p['category_name']) ?></span>
          <?php endif; ?>
          <span class="badge"><?= htmlspecialchars($p['price_tier'] ?? '') ?></span>
        </div>

        <!-- Vote counts -->
        <div style="font-size:0.95rem; color:#6b7280; display:flex; gap:1rem;">
          <span style="color:#15803d;">&#128077; <span id="yes-count-<?= $pid ?>"><?= $yc ?></span></span>
          <span style="color:#b91c1c;">&#128078; <span id="no-count-<?= $pid ?>"><?= $nc ?></span></span>
        </div>

        <div class="vote-buttons">
          <?php if ($myVote): ?>
            <span class="voted-badge voted-badge-<?= $myVote ?>" id="voted-badge-<?= $pid ?>">
              <?= $myVote === 'yes' ? '&#10003; Voted Yes' : '&#10007; Voted No' ?>
            </span>
          <?php else: ?>
            <span id="voted-badge-<?= $pid ?>" style="display:none;"></span>
          <?php endif; ?>

          <button class="btn-yes" data-product="<?= $pid ?>" data-vote="yes"
                  <?= $myVote === 'yes' ? 'style="opacity:0.6;"' : '' ?>>
            &#128077; Yes
          </button>
          <button class="btn-no" data-product="<?= $pid ?>" data-vote="no"
                  <?= $myVote === 'no' ? 'style="opacity:0.6;"' : '' ?>>
            &#128078; No
          </button>
          <a href="/civicChoice/vote.php?id=<?= $pid ?>"
             style="font-size:0.85rem; color:#6b7280; align-self:center;">View &rarr;</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<script src="/civicChoice/js/vote.js"></script>
<?php include 'includes/footer.php'; ?>
