<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'Manage Users';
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
    $delId = (int)($_POST['user_id'] ?? 0);
    // Prevent deleting yourself
    if ($delId > 0 && $delId !== (int)$_SESSION['user_id']) {
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$delId]);
    }
    header('Location: /civicChoice/admin/manage_users.php?msg=deleted');
    exit;
}

$msg = htmlspecialchars($_GET['msg'] ?? '');

// ---- Fetch all users ----
$users = $pdo->query(
    "SELECT u.id, u.name, u.email, u.role, u.is_verified, u.created_at,
            a.name AS area_name,
            COUNT(v.id) AS vote_count
     FROM users u
     LEFT JOIN areas a ON a.id = u.area_id
     LEFT JOIN votes v ON v.user_id = u.id
     GROUP BY u.id
     ORDER BY u.created_at DESC"
)->fetchAll();

include '../includes/header.php';
?>

<div class="admin-layout">
  <?php include 'admin_sidebar.php'; ?>

  <div class="admin-content">
    <h1 class="admin-page-title">&#128100; Manage Users</h1>

    <?php if ($msg === 'deleted'): ?>
      <div class="alert alert-success">User deleted successfully.</div>
    <?php endif; ?>

    <div class="admin-table-wrap">
      <div class="admin-table-header">
        <h2>All Users (<?= count($users) ?>)</h2>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Area</th>
            <th style="text-align:center;">Votes</th>
            <th>Joined</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td style="color:#9ca3af; font-size:0.85rem;">#<?= (int)$u['id'] ?></td>
              <td>
                <strong><?= htmlspecialchars($u['name']) ?></strong>
                <?php if ((int)$u['id'] === (int)$_SESSION['user_id']): ?>
                  <span class="badge" style="font-size:0.7rem;">You</span>
                <?php endif; ?>
              </td>
              <td style="font-size:0.9rem;"><?= htmlspecialchars($u['email']) ?></td>
              <td>
                <?php if ($u['role'] === 'admin'): ?>
                  <span class="badge" style="background:#fef3c7; color:#92400e; border-color:#fcd34d;">
                    Admin
                  </span>
                <?php else: ?>
                  <span class="badge">User</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($u['area_name'] ?? '—') ?></td>
              <td style="text-align:center; font-weight:700; color:var(--blue);">
                <?= (int)$u['vote_count'] ?>
              </td>
              <td style="font-size:0.85rem; color:#6b7280;">
                <?= date('M j, Y', strtotime($u['created_at'])) ?>
              </td>
              <td>
                <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                  <form method="POST" style="display:inline;"
                        onsubmit="return confirm('Delete this user and all their votes?');">
                    <input type="hidden" name="action"  value="delete">
                    <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                    <button type="submit" class="btn-danger">Delete</button>
                  </form>
                <?php else: ?>
                  <span style="color:#9ca3af; font-size:0.85rem;">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($users)): ?>
            <tr>
              <td colspan="8" style="text-align:center; color:#9ca3af; padding:2rem;">
                No users found.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div><!-- /admin-content -->
</div><!-- /admin-layout -->

<?php include '../includes/footer.php'; ?>
