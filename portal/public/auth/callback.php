<?php
require __DIR__ . '/../../lib/Auth.php';
session_start();

$client = Auth::googleClient();

if (!isset($_GET['code'])) {
    http_response_code(400);
    exit('Missing code');
}

try {
    // Fetch access token
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (isset($token['error'])) throw new Exception($token['error_description'] ?? 'OAuth error');

    // Verify ID token
    $payload = $client->verifyIdToken($token['id_token']);
    if (!$payload) throw new Exception('Invalid ID token');

    // Extract user info
    $email = strtolower($payload['email'] ?? '');
    $hd    = strtolower($payload['hd'] ?? '');
    $name  = $payload['name'] ?? ($payload['given_name'] ?? 'CUET User');
    $picture = $payload['picture'] ?? null;

    // // Domain restriction
    // if ($hd !== strtolower(ALLOWED_DOMAIN)) {
    //     throw new Exception('Only ' . ALLOWED_DOMAIN . ' accounts allowed');
    // }
    if (!($payload['email_verified'] ?? false)) {
        throw new Exception('Email not verified');
    }

    // Save or get user
    $profile = ['email'=>$email,'name'=>$name,'picture'=>$picture];
    $user = Auth::findOrCreateUser($profile);

    // Account status check
    if (($user['status'] ?? '') !== 'active') {
        throw new Exception('Account disabled');
    }

    // If role is none → pending
    if (!in_array($user['role'], ['teacher','officer','admin','dre_admin'], true)) {
        $_SESSION['user_pending'] = $user;
        header('Location: ' . BASE_URL . '/public/auth/pending.php');
        exit;
    }

    // Store session
    $_SESSION['user'] = $user;

    // Redirect based on role
    if ($user['role'] === 'admin') {
        header('Location: ' . BASE_URL . '/public/admin/index.php');
    } else {
        header('Location: ' . BASE_URL . '/public/dashboard.php');
    }
    exit;

} catch (Exception $e) {
    http_response_code(403);
    echo 'Login failed: ' . htmlspecialchars($e->getMessage());
}
