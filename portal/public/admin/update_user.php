<?php
require __DIR__ . '/../../lib/Auth.php';
require __DIR__ . '/../../db.php';

Auth::requireLogin();
$user = $_SESSION['user'];

if ($user['role'] !== 'admin') {
    http_response_code(403);
    exit('Access restricted');
}

$id = (int)($_POST['id'] ?? 0);
$role = $_POST['role'] ?? '';
$status = $_POST['status'] ?? '';

if ($id > 0 && in_array($role, ['student','teacher','officer','dre_admin','admin'], true) && in_array($status, ['active','inactive'], true)) {
    $stmt = $pdo->prepare("UPDATE users SET role=?, status=? WHERE id=?");
    $stmt->execute([$role, $status, $id]);
}

header('Location: users.php');
exit;
