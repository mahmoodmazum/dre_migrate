<?php
require __DIR__ . '/../../lib/Auth.php';
require __DIR__ . '/../../db.php';

session_start();
Auth::requireLogin();
$user = $_SESSION['user'];
if($user['role']!=='admin'){
    http_response_code(403);
    exit('Admin access only.');
}

// Get POST data
$module_id = (int)($_POST['module_id'] ?? 0);
$assign_type = $_POST['assign_type'] ?? '';

if(!$module_id || !$assign_type){
    exit('Module and assignment type required.');
}

// Assignment logic
if($assign_type==='specific'){
    $user_id = (int)($_POST['user_id'] ?? 0);
    if($user_id){
        $stmt = $pdo->prepare("INSERT IGNORE INTO user_modules (user_id,module_id) VALUES (:uid,:mid)");
        $stmt->execute([':uid'=>$user_id, ':mid'=>$module_id]);
    }
}
elseif($assign_type==='role'){
    $role_name = $_POST['role_name'] ?? '';
    if($role_name){
        $stmt = $pdo->prepare("SELECT id FROM users WHERE role=:role");
        $stmt->execute([':role'=>$role_name]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach($users as $u){
            $stmt2 = $pdo->prepare("INSERT IGNORE INTO user_modules (user_id,module_id) VALUES (:uid,:mid)");
            $stmt2->execute([':uid'=>$u['id'], ':mid'=>$module_id]);
        }
    }
}
elseif($assign_type==='all'){
    $stmt = $pdo->query("SELECT id FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($users as $u){
        $stmt2 = $pdo->prepare("INSERT IGNORE INTO user_modules (user_id,module_id) VALUES (:uid,:mid)");
        $stmt2->execute([':uid'=>$u['id'], ':mid'=>$module_id]);
    }
}

header('Location: index.php?success=1');
exit;
