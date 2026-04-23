<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
// POST handler: Login
session_start();
require_once '../config/db.php';

$email    = trim($_POST['email']    ?? '');
$password = $_POST['password']      ?? '';

// ---- Basic validation ----
if (!$email || !$password) {
    header('Location: ../login.php?error=missing');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../login.php?error=invalid');
    exit;
}

// ---- Fetch user ----
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

// ---- Verify password ----
if ($user && password_verify($password, $user['password'])) {
    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);

    $_SESSION['user_id']      = (int)$user['id'];
    $_SESSION['user_name']    = $user['name'];
    $_SESSION['role']         = $user['role'];
    $_SESSION['profile_photo'] = $user['profile_photo'];

    // Redirect by role
    if ($user['role'] === 'admin') {
        header('Location: /civicChoice/admin/dashboard.php');
    } else {
        // Honour the 'next' redirect if present
        $next = $_GET['next'] ?? '';
        if ($next && strpos($next, '/civicChoice/') === 0) {
            header('Location: ' . $next);
        } else {
            header('Location: /civicChoice/index.php');
        }
    }
} else {
    header('Location: ../login.php?error=invalid');
}
exit;
