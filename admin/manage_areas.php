<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Manage Areas';
$pageCSS   = 'admin';
session_start();

// Admin guard
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /civicChoice/login.php');
    exit;
}

require_once '../config/db.php';

$msg   = '';
$error = '';

// ---- Handle add ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $areaName = trim($_POST['area_name'] ?? '');
    if (!$areaName || strlen($areaName) > 100) {
        $error = 'Area name is required (max 100 characters).';
    } else {
        try {
            $pdo->prepare('INSERT INTO areas (name) VALUES (?)')->execute([$areaName]);
            $msg = 'Area "' . htmlspecialchars($areaName) . '" added.';
        } catch (PDOException $e) {
            $error = 'That area already exists.';
        }
    }
}

// ---- Handle delete ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $delId = (int)($_POST['area_id'] ?? 0);
    if ($delId > 0) {
        $pdo->prepare('DELETE FROM areas WHERE id = ?')->execute([$delId]);
        $msg = 'Area deleted.';
    }
}

// ---- Fetch areas with user counts ----
$areas = $pdo->query(
    "SELECT a.id, a.name, a.created_at, COUNT(u.id) AS user_count
     FROM areas a
     LEFT JOIN users u ON u.area_id = a.id
     GROUP BY a.id
     ORDER BY a.name ASC"
)->fetchAll();

include '../includes/header.php';
?>

<div class="admin-layout">
  <?php include 'admin_sidebar.php'; ?>

  <div class="admin-content">
    <h1 class="admin-page-title">&#128205; Manage Areas</h1>

    <?php if ($msg): ?>
      <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Add Area form -->
    <div class="admin-form-panel">
      <h2>&#43; Add New Area</h2>
      <form method="POST" novalidate style="display:flex; gap:1rem; align-items:flex-end; flex-wrap:wrap;">
        <input type="hidden" name="action" value="add">
        <div class="form-group" style="flex:1; min-width:200px; margin-bottom:0;">
          <label for="area_name">Area Name</label>
          <input type="text" id="area_name" name="area_name"
                 placeholder="e.g. Matara" maxlength="100" required>
        </div>
        <button type="submit" class="btn-primary" style="margin-bottom:0;">Add Area</button>
      </form>
    </div>

    <!-- Areas table -->
    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h2>All Areas (<?= count($areas) ?>)</h2>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th style="text-align:center;">Users</th>
            <th>Created</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($areas as $a): ?>
            <tr>
              <td style="color:#9ca3af; font-size:0.85rem;">#<?= (int)$a['id'] ?></td>
              <td><strong><?= htmlspecialchars($a['name']) ?></strong></td>
              <td style="text-align:center; font-weight:700; color:var(--blue);">
                <?= (int)$a['user_count'] ?>
              </td>
              <td style="font-size:0.85rem; color:#6b7280;">
                <?= date('M j, Y', strtotime($a['created_at'])) ?>
              </td>
              <td>
                <?php if ((int)$a['user_count'] === 0): ?>
                  <form method="POST" style="display:inline;"
                        onsubmit="return confirm('Delete area \'<?= htmlspecialchars(addslashes($a['name'])) ?>\'?');">
                    <input type="hidden" name="action"  value="delete">
                    <input type="hidden" name="area_id" value="<?= (int)$a['id'] ?>">
                    <button type="submit" class="btn-danger">Delete</button>
                  </form>
                <?php else: ?>
                  <span style="color:#9ca3af; font-size:0.85rem;">In use</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($areas)): ?>
            <tr>
              <td colspan="5" style="text-align:center; color:#9ca3af; padding:2rem;">
                No areas found.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div><!-- /admin-content -->
</div><!-- /admin-layout -->

<?php include '../includes/footer.php'; ?>
