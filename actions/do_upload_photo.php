<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
// POST handler: Upload profile photo
session_start();
require_once '../config/db.php';

// Auth guard
if (!isset($_SESSION['user_id'])) {
    header('Location: /civicChoice/login.php');
    exit;
}

$userId   = (int)$_SESSION['user_id'];
$redirect = '/civicChoice/profile.php';

if (empty($_FILES['photo']['name'])) {
    header("Location: $redirect?error=" . urlencode('No file selected.'));
    exit;
}

$file    = $_FILES['photo'];
$allowed = ['image/jpeg', 'image/png', 'image/webp'];
$maxSize = 2 * 1024 * 1024; // 2 MB

if ($file['error'] !== UPLOAD_ERR_OK) {
    header("Location: $redirect?error=" . urlencode('Upload failed. Please try again.'));
    exit;
}

// Validate MIME via file content (not extension alone)
$mime = mime_content_type($file['tmp_name']);
if (!in_array($mime, $allowed, true)) {
    header("Location: $redirect?error=" . urlencode('Invalid file type. Only JPG, PNG, WebP allowed.'));
    exit;
}

if ($file['size'] > $maxSize) {
    header("Location: $redirect?error=" . urlencode('File too large. Maximum size is 2 MB.'));
    exit;
}

$ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'profile_' . $userId . '_' . time() . '.' . strtolower($ext);
$uploadDir = __DIR__ . '/../uploads/profiles/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
    header("Location: $redirect?error=" . urlencode('Could not save the file. Check folder permissions.'));
    exit;
}

// Update DB and session
$stmt = $pdo->prepare('UPDATE users SET profile_photo = ? WHERE id = ?');
$stmt->execute([$filename, $userId]);
$_SESSION['profile_photo'] = $filename;

header("Location: $redirect?success=" . urlencode('Profile photo updated!'));
exit;
