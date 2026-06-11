<?php
require __DIR__ . '/../../lib/Auth.php';
require __DIR__ . '/../../db.php';

Auth::requireLogin();
$user = $_SESSION['user'];

// Only admin allowed
if ($user['role'] !== 'admin') {
    http_response_code(403);
    exit('Access restricted: Admins only.');
}

// Validate input
$name   = trim($_POST['name'] ?? '');
$email  = trim($_POST['email'] ?? '');
$role   = $_POST['role'] ?? 'none';
$status = $_POST['status'] ?? 'inactive';
$picturePath = null;

if (!$name || !$email) {
    exit('Error: Name and Email are required.');
}

// Check duplicate email
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    exit('Error: Email already exists.');
}

// Handle picture upload (optional)
if (!empty($_FILES['picture']['name'])) {
    $allowedExts = ['jpg','jpeg','png','gif'];
    $fileName = $_FILES['picture']['name'];
    $fileTmp  = $_FILES['picture']['tmp_name'];
    $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowedExts)) {
        exit('Error: Only JPG, JPEG, PNG, and GIF files are allowed.');
    }

    // Create uploads directory if not exists
    $uploadDir = __DIR__ . '/../../uploads/users/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newFileName = uniqid('user_', true) . '.' . $fileExt;
    $destination = $uploadDir . $newFileName;

    if (move_uploaded_file($fileTmp, $destination)) {
        $picturePath = 'uploads/users/' . $newFileName; // relative path
    } else {
        exit('Error: Failed to upload picture.');
    }
}

// Insert user
$sql = "INSERT INTO users (email, name, picture, role, status, created_at, updated_at) 
        VALUES (:email, :name, :picture, :role, :status, NOW(), NOW())";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':email'   => $email,
    ':name'    => $name,
    ':picture' => $picturePath,
    ':role'    => $role,
    ':status'  => $status
]);

// Redirect back to management page
header("Location: users.php?success=1");
exit;
