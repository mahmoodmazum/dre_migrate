<?php
session_start();
require __DIR__ . '../../config.php';
require __DIR__ . '../../lib/Auth.php';

$client = Auth::googleClient();
$authUrl = $client->createAuthUrl();

// Extract the state from auth URL
$parsed = parse_url($authUrl, PHP_URL_QUERY);
parse_str($parsed, $queryParams);
if (isset($queryParams['state'])) {
    $_SESSION['oauth2state'] = $queryParams['state'];
} else {
    die("Failed to generate OAuth state.");
}

// Redirect to Google login
header('Location: ' . $authUrl);
exit;
