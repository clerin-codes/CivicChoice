<?php
// PROJECT: CivicChoice | Reusable header — include at top of every page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fetch nav avatar when a user is logged in and $pdo is available
$_navUser = null;
if (!empty($_SESSION['user_id']) && isset($pdo)) {
    $s = $pdo->prepare('SELECT name, profile_photo FROM users WHERE id = ? LIMIT 1');
    $s->execute([(int)$_SESSION['user_id']]);
    $_navUser = $s->fetch(PDO::FETCH_ASSOC);
}
$_navAvatarSrc = (!empty($_navUser['profile_photo']))
    ? '/civicChoice/uploads/profiles/' . htmlspecialchars($_navUser['profile_photo'])
    : null;
$_navInitial = (!empty($_navUser['name']))
    ? mb_strtoupper(mb_substr($_navUser['name'], 0, 1))
    : '?';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'CivicChoice') ?></title>

  <!-- Tailwind CSS CDN (no build step) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            hand:  ['Patrick Hand', 'cursive'],
            title: ['Kalam', 'cursive'],
          },
          colors: {
            accent: '#ff4d4d',
            civic:  '#2d5da1',
            paper:  '#fdfbf7',
          }
        }
      }
    }
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kalam:wght@700&family=Patrick+Hand&family=Caveat:wght@400..700&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="/civicChoice/assets/logo.png">

  <!-- Global CSS (always loaded) -->
  <link rel="stylesheet" href="/civicChoice/css/global.css">

  <!-- Page-specific CSS (set $pageCSS before including this header) -->
  <?php if (!empty($pageCSS)): ?>
    <link rel="stylesheet" href="/civicChoice/css/<?= htmlspecialchars($pageCSS) ?>.css">
  <?php endif; ?>
</head>
<body>

<!-- ============================================================ NAVIGATION -->
<nav style="border-bottom: 3px solid #2d2d2d; background: #fdfbf7; position: sticky; top: 0; z-index: 50;">
  <div class="container flex justify-between items-center" style="padding: 1rem 1.5rem;">

    <!-- Logo -->
    <a href="/civicChoice/index.php"
       style="display:flex; align-items:center; gap:0.65rem; text-decoration:none;">
      <img src="/civicChoice/assets/logo.png" alt="CivicChoice logo"
           style="height:42px; width:42px; min-width:42px; object-fit:contain; border-radius:6px; display:block; flex:0 0 42px;">
      <span style="display:inline-flex; align-items:center; font-family:'Kalam',cursive; color:#2d5da1; font-size:1.75rem; font-weight:700; line-height:1; padding-top:0.08rem;">
        Civic<span style="color:#ff4d4d;">Choice</span>
      </span>
    </a>

    <!-- Desktop Nav -->
    <div class="flex gap-5 items-center" style="font-family: 'Patrick Hand', cursive; font-size: 1.05rem;">
      <a href="/civicChoice/index.php" style="color: #2d2d2d;">Home</a>
      <a href="/civicChoice/top_rated.php" style="color: #2d2d2d;">Top Rated</a>

      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/civicChoice/vote.php" style="color: #2d2d2d;">Vote</a>

        <!-- ── Profile avatar ── -->
        <a href="/civicChoice/profile.php"
           title="My Profile"
           style="display:inline-flex; align-items:center; gap:0.45rem; text-decoration:none; color:#2d2d2d;">
          <?php if ($_navAvatarSrc): ?>
            <img src="<?= $_navAvatarSrc ?>"
                 alt="Profile photo"
                 style="width:34px; height:34px; border-radius:50%; object-fit:cover;
                        border:2px solid #2d2d2d; box-shadow:2px 2px 0 #2d2d2d;
                        transition:transform 0.18s, box-shadow 0.18s;
                        flex:0 0 34px; display:block;"
                 onmouseover="this.style.transform='scale(1.1) rotate(-4deg)';this.style.boxShadow='3px 3px 0 #2d5da1'"
                 onmouseout="this.style.transform='';this.style.boxShadow='2px 2px 0 #2d2d2d'">
          <?php else: ?>
            <span style="width:34px; height:34px; border-radius:50%;
                         background:#2d5da1; color:#fff;
                         display:inline-flex; align-items:center; justify-content:center;
                         font-family:'Kalam',cursive; font-size:1rem; font-weight:700;
                         border:2px solid #2d2d2d; box-shadow:2px 2px 0 #2d2d2d;
                         flex:0 0 34px; line-height:1;
                         transition:transform 0.18s, box-shadow 0.18s;"
                 onmouseover="this.style.transform='scale(1.1) rotate(-4deg)';this.style.boxShadow='3px 3px 0 #ff4d4d'"
                 onmouseout="this.style.transform='';this.style.boxShadow='2px 2px 0 #2d2d2d'">
              <?= htmlspecialchars($_navInitial) ?>
            </span>
          <?php endif; ?>
          <span style="font-family:'Patrick Hand',cursive; font-size:1rem; max-width:120px;
                       overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
            <?= htmlspecialchars($_navUser['name'] ?? 'Profile') ?>
          </span>
        </a>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
          <a href="/civicChoice/admin/dashboard.php"
             style="color: #ff4d4d; font-weight: 700;">&#9881; Admin</a>
        <?php endif; ?>
        <a href="/civicChoice/logout.php" class="btn-primary"
           style="padding: 0.4rem 1.1rem; font-size: 0.95rem;">Logout</a>
      <?php else: ?>
        <a href="/civicChoice/login.php" style="color: #2d2d2d;">Login</a>
        <a href="/civicChoice/register.php" class="btn-primary"
           style="padding: 0.4rem 1.1rem; font-size: 0.95rem;">Register</a>
      <?php endif; ?>
    </div>

  </div>
</nav>
<!-- ============================================================ / NAVIGATION -->

<main class="container" style="padding-top: 2.5rem; padding-bottom: 3rem;">
