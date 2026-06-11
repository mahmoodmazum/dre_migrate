<?php
require __DIR__ . '/../../lib/Auth.php';
require __DIR__ . '/../../db.php';

session_start();
Auth::requireLogin();
if ($_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    exit('Admins only');
}

$user_id = (int)($_POST['user_id'] ?? 0);
$module_id = (int)($_POST['module_id'] ?? 0);

if($user_id && $module_id){
    $stmt = $pdo->prepare("DELETE FROM user_modules WHERE user_id = ? AND module_id = ?");
    $stmt->execute([$user_id, $module_id]);
}

header("Location: deassign_module.php?success=1");
exit;
