<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection
// POST handler: Add product (admin only)
session_start();
require_once '../config/db.php';

// Auth: must be logged in and admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /civicChoice/login.php');
    exit;
}

$redirect = '/civicChoice/add_product.php';

$name        = trim($_POST['name']        ?? '');
$description = trim($_POST['description'] ?? '');
$categoryId  = (int)($_POST['category_id']  ?? 0);
$priceTier   = $_POST['price_tier'] ?? 'Affordable';

// Validate
if (!$name || !$categoryId) {
    header("Location: $redirect?error=" . urlencode('Product name and category are required.'));
    exit;
}
if (strlen($name) > 200) {
    header("Location: $redirect?error=" . urlencode('Product name is too long.'));
    exit;
}
if (!in_array($priceTier, ['Affordable', 'Moderate', 'Premium'], true)) {
    $priceTier = 'Affordable';
}

// Validate category exists
$catCheck = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
$catCheck->execute([$categoryId]);
if (!$catCheck->fetch()) {
    header("Location: $redirect?error=" . urlencode('Invalid category.'));
    exit;
}

// Handle image upload
$imageFilename = null;
if (!empty($_FILES['image']['name'])) {
    $file    = $_FILES['image'];
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    $maxSize = 2 * 1024 * 1024; // 2 MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        header("Location: $redirect?error=" . urlencode('File upload failed. Please try again.'));
        exit;
    }

    // Validate MIME from file content, not extension
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowed, true)) {
        header("Location: $redirect?error=" . urlencode('Invalid file type. Only JPG, PNG, WebP allowed.'));
        exit;
    }
    if ($file['size'] > $maxSize) {
        header("Location: $redirect?error=" . urlencode('Image too large. Maximum size is 2 MB.'));
        exit;
    }

    $ext           = pathinfo($file['name'], PATHINFO_EXTENSION);
    $imageFilename = 'product_' . bin2hex(random_bytes(8)) . '_' . time() . '.' . strtolower($ext);
    $uploadDir     = __DIR__ . '/../uploads/products/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $imageFilename)) {
        header("Location: $redirect?error=" . urlencode('Could not save the uploaded image.'));
        exit;
    }
}

// Insert product
$stmt = $pdo->prepare(
    'INSERT INTO products (name, description, category_id, price_tier, image, created_by)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $name,
    $description ?: null,
    $categoryId,
    $priceTier,
    $imageFilename,
    (int)$_SESSION['user_id'],
]);

header('Location: /civicChoice/add_product.php?success=' . urlencode('Product added successfully!'));
exit;
