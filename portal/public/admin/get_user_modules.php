<?php
require __DIR__ . '/../../lib/Auth.php';
require __DIR__ . '/../../db.php';

Auth::requireLogin();
if ($_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    exit;
}

$user_id = (int)($_GET['user_id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT m.id, m.name
    FROM user_modules um
    JOIN modules m ON um.module_id = m.id
    WHERE um.user_id = ?
    ORDER BY m.name
");
$stmt->execute([$user_id]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
