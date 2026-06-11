<?php
require __DIR__ . '/../lib/Auth.php';
require __DIR__ . '/../lib/SSO.php';
require __DIR__ . '/../db.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require login
//Auth::requireLogin();
$user = $_SESSION['user'] ?? null;

$moduleId = (int)($_GET['id'] ?? 0);
if ($moduleId <= 0) {
    http_response_code(400);
    exit('Invalid module ID.');
}

// Check if user has access to this module
$stmt = $pdo->prepare("
    SELECT m.* 
    FROM modules m
    JOIN user_modules um ON um.module_id = m.id
    WHERE um.user_id = :uid AND m.id = :mid AND m.is_active = 1
    LIMIT 1
");
$stmt->execute([
    ':uid' => $user['id'],
    ':mid' => $moduleId
]);
$module = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$module) {
    http_response_code(403);
    exit('No access to this module.');
}

// Issue a short-lived JWT for SSO
$jwt = SSO::issueToken($user, $module);

// Redirect to module URL with JWT
$redirect = $module['url'] . (strpos($module['url'], '?') === false ? '?' : '&') . 'sso=' . urlencode($jwt);
header("Location: $redirect");
exit;
