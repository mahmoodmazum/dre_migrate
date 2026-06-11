<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class SSO {
  public static function issueToken(array $user, array $module): string {
    $now = time();
    $payload = [
      'iss' => JWT_ISSUER,
      'aud' => $module['slug'],      // audience = module slug
      'iat' => $now,
      'nbf' => $now,
      'exp' => $now + JWT_TTL_SECONDS,
      'sub' => (string)$user['id'],
      'email' => $user['email'],
      'name'  => $user['name'],
      'role'  => $user['role'],
      'status'  => $user['status'],
      'module'=> $module['slug'],
    ];
    return JWT::encode($payload, JWT_SECRET, 'HS256');
  }

  public static function verifyToken(string $jwt, string $expectedAud = null) {
    $decoded = JWT::decode($jwt, new Key(JWT_SECRET, 'HS256'));
    $arr = (array)$decoded;
    if ($expectedAud && ($arr['aud'] ?? null) !== $expectedAud) {
      throw new Exception('Invalid audience');
    }
    return $arr;
  }
}
