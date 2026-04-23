<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Add Product';
$pageCSS   = 'home';
session_start();
require_once 'config/db.php';
require_once 'includes/auth_check.php';

// Only admin can add products
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /civicChoice/index.php');
    exit;
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
$error      = htmlspecialchars($_GET['error']   ?? '');
$success    = htmlspecialchars($_GET['success'] ?? '');

include 'includes/header.php';
?>

<div style="max-width:640px; margin:0 auto;">
  <h1 style="color:var(--blue);">&#43; Add New Product</h1>
  <p style="color:#6b7280;">Submit a cultural product or service for the community to vote on.</p>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= $error ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php endif; ?>

  <div class="card" style="margin-top:1.5rem;">
    <form method="POST" action="/civicChoice/actions/do_add_product.php"
          enctype="multipart/form-data" novalidate>

      <div class="form-group">
        <label for="name">Product / Service Name</label>
        <input type="text" id="name" name="name" placeholder="e.g. Batik Art Workshop"
               maxlength="200" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"
                  placeholder="Describe what makes this special..." maxlength="2000"></textarea>
      </div>

      <div class="form-group">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
          <option value="">— Select a category —</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>">
              <?= htmlspecialchars($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="price_tier">Price Tier</label>
        <select id="price_tier" name="price_tier" required>
          <option value="Affordable">Affordable</option>
          <option value="Moderate">Moderate</option>
          <option value="Premium">Premium</option>
        </select>
      </div>

      <div class="form-group">
        <label for="image">Product Image
          <span style="color:#9ca3af;">(optional — JPG / PNG / WebP, max 2 MB)</span>
        </label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
      </div>

      <div style="display:flex; gap:1rem; flex-wrap:wrap;">
        <button type="submit" class="btn-primary">Add Product &#128640;</button>
        <a href="/civicChoice/index.php" class="btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
