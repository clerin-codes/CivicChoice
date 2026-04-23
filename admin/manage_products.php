<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Manage Products';
$pageCSS   = 'admin';
session_start();

// Admin guard
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /civicChoice/login.php');
    exit;
}

require_once '../config/db.php';

// ---- Handle delete ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $delId = (int)($_POST['product_id'] ?? 0);
    if ($delId > 0) {
        // Delete product image if it exists
        $imgRow = $pdo->prepare('SELECT image FROM products WHERE id = ?');
        $imgRow->execute([$delId]);
        $img = $imgRow->fetchColumn();
        if ($img) {
            $imgPath = __DIR__ . '/../uploads/products/' . $img;
            if (file_exists($imgPath)) {
                @unlink($imgPath);
            }
        }
        $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$delId]);
    }
    header('Location: /civicChoice/admin/manage_products.php?msg=deleted');
    exit;
}

$msg = htmlspecialchars($_GET['msg'] ?? '');

// ---- Fetch all products with category and vote counts ----
$products = $pdo->query(
    "SELECT p.id, p.name, p.price_tier, p.image, p.created_at,
            c.name AS category,
            SUM(CASE WHEN v.vote='yes' THEN 1 ELSE 0 END) AS yes_votes,
            SUM(CASE WHEN v.vote='no'  THEN 1 ELSE 0 END) AS no_votes
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     LEFT JOIN votes      v ON v.product_id = p.id
     GROUP BY p.id
     ORDER BY p.created_at DESC"
)->fetchAll();

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();

include '../includes/header.php';
?>

<div class="admin-layout">
  <?php include 'admin_sidebar.php'; ?>

  <div class="admin-content">
    <h1 class="admin-page-title">&#128218; Manage Products</h1>

    <?php if ($msg === 'deleted'): ?>
      <div class="alert alert-success">Product deleted successfully.</div>
    <?php elseif ($msg === 'added'): ?>
      <div class="alert alert-success">Product added successfully.</div>
    <?php endif; ?>

    <!-- Quick add form -->
    <div class="admin-form-panel">
      <h2>&#43; Add New Product</h2>
      <form method="POST" action="/civicChoice/actions/do_add_product.php"
            enctype="multipart/form-data" novalidate>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="200" required>
          </div>
          <div class="form-group">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
              <option value="">— Select —</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>">
                  <?= htmlspecialchars($cat['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="price_tier">Price Tier</label>
            <select id="price_tier" name="price_tier">
              <option>Affordable</option>
              <option>Moderate</option>
              <option>Premium</option>
            </select>
          </div>
          <div class="form-group">
            <label for="image">Image (optional)</label>
            <input type="file" id="image" name="image"
                   accept="image/jpeg,image/png,image/webp">
          </div>
        </div>
        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description" rows="3" maxlength="2000"></textarea>
        </div>
        <input type="hidden" name="_from_admin" value="1">
        <button type="submit" class="btn-primary">Add Product &#128640;</button>
      </form>
    </div>

    <!-- Products table -->
    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h2>All Products (<?= count($products) ?>)</h2>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price Tier</th>
            <th style="text-align:center;">&#128077;</th>
            <th style="text-align:center;">&#128078;</th>
            <th>Added</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td style="color:#9ca3af; font-size:0.85rem;">#<?= (int)$p['id'] ?></td>
              <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
              <td>
                <?php if ($p['category']): ?>
                  <span class="badge badge-blue"><?= htmlspecialchars($p['category']) ?></span>
                <?php else: ?><span style="color:#9ca3af;">—</span><?php endif; ?>
              </td>
              <td><span class="badge"><?= htmlspecialchars($p['price_tier'] ?? '') ?></span></td>
              <td style="text-align:center; color:#15803d; font-weight:700;">
                <?= (int)$p['yes_votes'] ?>
              </td>
              <td style="text-align:center; color:#b91c1c; font-weight:700;">
                <?= (int)$p['no_votes'] ?>
              </td>
              <td style="font-size:0.85rem; color:#6b7280;">
                <?= date('M j, Y', strtotime($p['created_at'])) ?>
              </td>
              <td>
                <form method="POST" style="display:inline;"
                      onsubmit="return confirm('Delete this product? This cannot be undone.');">
                  <input type="hidden" name="action"     value="delete">
                  <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                  <button type="submit" class="btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($products)): ?>
            <tr>
              <td colspan="8" style="text-align:center; color:#9ca3af; padding:2rem;">
                No products yet.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div><!-- /admin-content -->
</div><!-- /admin-layout -->

<?php include '../includes/footer.php'; ?>
