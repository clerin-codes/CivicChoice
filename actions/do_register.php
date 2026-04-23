<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
// POST handler: User registration
session_start();
require_once '../config/db.php';

// ---- Input collection ----
$name             = trim($_POST['name']             ?? '');
$email            = trim($_POST['email']            ?? '');
$password         = $_POST['password']              ?? '';
$confirm_password = $_POST['confirm_password']      ?? '';
$area_id          = (int)($_POST['area_id']         ?? 0);
$interests        = trim($_POST['interests']        ?? '');

$redirect = '/civicChoice/register.php';

// ---- Validation ----
if (!$name || !$email || !$password || !$confirm_password || !$area_id) {
    header("Location: $redirect?error=" . urlencode('All fields are required.'));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: $redirect?error=" . urlencode('Please enter a valid email address.'));
    exit;
}

// Sanitise lengths to match DB column limits
if (strlen($name) > 150) {
    header("Location: $redirect?error=" . urlencode('Name is too long.'));
    exit;
}
if (strlen($email) > 200) {
    header("Location: $redirect?error=" . urlencode('Email is too long.'));
    exit;
}

if (strlen($password) < 8) {
    header("Location: $redirect?error=" . urlencode('Password must be at least 8 characters.'));
    exit;
}

if ($password !== $confirm_password) {
    header("Location: $redirect?error=" . urlencode('Passwords do not match.'));
    exit;
}

// ---- Verify area_id exists ----
$stmt = $pdo->prepare('SELECT id FROM areas WHERE id = ?');
$stmt->execute([$area_id]);
if (!$stmt->fetch()) {
    header("Location: $redirect?error=" . urlencode('Selected area is invalid.'));
    exit;
}

// ---- Check email uniqueness ----
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    header("Location: $redirect?error=" . urlencode('An account with that email already exists. Try logging in.'));
    exit;
}

// ---- Hash password & insert ----
$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $pdo->prepare(
    'INSERT INTO users (name, email, password, role, area_id, interests, is_verified)
     VALUES (?, ?, ?, \'user\', ?, ?, 1)'
);
$stmt->execute([$name, $email, $hash, $area_id, $interests]);
$newId = (int)$pdo->lastInsertId();

// ---- Set session ----
$_SESSION['user_id']      = $newId;
$_SESSION['user_name']    = $name;
$_SESSION['role']         = 'user';
$_SESSION['profile_photo'] = null;

header('Location: /civicChoice/index.php');
exit;
