<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
$pageTitle = 'My Profile';
$pageCSS   = 'auth';
session_start();
require_once 'config/db.php';
require_once 'includes/auth_check.php';

$userId  = (int)$_SESSION['user_id'];
$success = htmlspecialchars($_GET['success'] ?? '');
$error   = htmlspecialchars($_GET['error']   ?? '');

// Fetch full user record
$stmt = $pdo->prepare(
    'SELECT u.*, a.name AS area_name
       FROM users u
       LEFT JOIN areas a ON a.id = u.area_id
      WHERE u.id = ?'
);
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: /civicChoice/login.php');
    exit;
}

// Fetch voting stats
$statsStmt = $pdo->prepare(
    'SELECT COUNT(*) AS total,
            SUM(CASE WHEN vote=\'yes\' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN vote=\'no\'  THEN 1 ELSE 0 END) AS no_count
     FROM votes WHERE user_id = ?'
);
$statsStmt->execute([$userId]);
$stats = $statsStmt->fetch();

// Profile photo src
$photo = $user['profile_photo'];
$photoSrc = $photo
    ? '/civicChoice/uploads/profiles/' . htmlspecialchars($photo)
    : null;

include 'includes/header.php';
?>

<div style="max-width:700px; margin:0 auto;">
  <h1 style="color:var(--blue);">&#128100; My Profile</h1>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error"><?= $error ?></div>
  <?php endif; ?>

  <!-- Profile card -->
  <div class="card" style="display:flex; gap:2rem; align-items:flex-start; flex-wrap:wrap; margin-bottom:2rem;">

    <!-- Avatar -->
    <div style="text-align:center; min-width:120px;">
      <?php if ($photoSrc): ?>
        <img src="<?= $photoSrc ?>" alt="Profile Photo"
             style="width:100px; height:100px; border-radius:50%; border:3px solid #2d2d2d;
                    object-fit:cover; display:block; margin:0 auto 0.75rem;">
      <?php else: ?>
        <div style="width:100px; height:100px; border-radius:50%; background:var(--muted);
                    border:3px solid #2d2d2d; display:flex; align-items:center;
                    justify-content:center; font-size:2.5rem; margin:0 auto 0.75rem;">
          &#128100;
        </div>
      <?php endif; ?>

      <!-- Upload form -->
      <form method="POST" action="/civicChoice/actions/do_upload_photo.php"
            enctype="multipart/form-data" style="display:inline-block;">
        <label for="photo-upload"
               style="cursor:pointer; font-size:0.8rem; color:var(--blue); text-decoration:underline;">
          Change photo
        </label>
        <input type="file" id="photo-upload" name="photo"
               accept="image/jpeg,image/png,image/webp"
               style="display:none;"
               onchange="this.form.submit()">
      </form>
    </div>

    <!-- User info -->
    <div style="flex:1;">
      <h2 style="margin:0 0 0.25rem;"><?= htmlspecialchars($user['name']) ?></h2>
      <p style="margin:0 0 0.5rem; color:#6b7280; font-size:0.95rem;">
        <?= htmlspecialchars($user['email']) ?>
      </p>

      <div style="display:flex; gap:0.6rem; flex-wrap:wrap; margin-bottom:1rem;">
        <span class="badge badge-blue"><?= ucfirst(htmlspecialchars($user['role'])) ?></span>
        <?php if ($user['area_name']): ?>
          <span class="badge">&#128205; <?= htmlspecialchars($user['area_name']) ?></span>
        <?php endif; ?>
        <span style="font-size:0.85rem; color:#9ca3af;">
          Joined <?= date('M Y', strtotime($user['created_at'])) ?>
        </span>
      </div>

      <?php if ($user['interests']): ?>
        <p style="font-size:0.95rem; color:#4b5563; margin:0;">
          <strong>Interests:</strong> <?= htmlspecialchars($user['interests']) ?>
        </p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Voting stats -->
  <div class="card card-yellow" style="margin-bottom:2rem;">
    <h3 style="margin:0 0 1rem;">&#127942; Your Voting Activity</h3>
    <div style="display:flex; gap:2rem; flex-wrap:wrap;">
      <div style="text-align:center;">
        <span style="font-family:'Kalam',cursive; font-size:2.5rem; color:var(--blue); display:block; line-height:1;">
          <?= (int)($stats['total'] ?? 0) ?>
        </span>
        <span style="font-size:0.9rem; color:#6b7280;">Total Votes</span>
      </div>
      <div style="text-align:center;">
        <span style="font-family:'Kalam',cursive; font-size:2.5rem; color:#15803d; display:block; line-height:1;">
          <?= (int)($stats['yes_count'] ?? 0) ?>
        </span>
        <span style="font-size:0.9rem; color:#6b7280;">&#128077; Yes Votes</span>
      </div>
      <div style="text-align:center;">
        <span style="font-family:'Kalam',cursive; font-size:2.5rem; color:#b91c1c; display:block; line-height:1;">
          <?= (int)($stats['no_count'] ?? 0) ?>
        </span>
        <span style="font-size:0.9rem; color:#6b7280;">&#128078; No Votes</span>
      </div>
    </div>
  </div>

  <!-- Actions -->
  <div style="display:flex; gap:1rem; flex-wrap:wrap;">
    <a href="/civicChoice/vote.php" class="btn-primary">Go Vote &#128203;</a>
    <a href="/civicChoice/top_rated.php" class="btn-secondary">Leaderboard &#127942;</a>
    <a href="/civicChoice/logout.php" class="btn-danger">Log Out</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
