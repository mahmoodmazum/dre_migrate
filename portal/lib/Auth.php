<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config.php';
require __DIR__ . '/../db.php';

use Google\Client as GoogleClient;

class Auth {

    /** Create Google OAuth client */
    public static function googleClient(): GoogleClient {
        $client = new GoogleClient();
        $client->setClientId(GOOGLE_CLIENT_ID);
        $client->setClientSecret(GOOGLE_CLIENT_SECRET);
        $client->setRedirectUri(GOOGLE_REDIRECT_URI);
        $client->setAccessType('online');
        $client->setIncludeGrantedScopes(true);
        $client->setPrompt('select_account');  
        $client->setScopes(['openid','email','profile']);
        return $client;
    }

    /** Require login and proper role */
    public static function requireLogin() {
        
        if (session_status() === PHP_SESSION_NONE) session_start();

        $user = $_SESSION['user'] ?? null;

        //print_r($user);

        if (!$user || !is_array($user)) {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $status = $user['status'] ?? null;
        $role   = $user['role'] ?? null;

        if ($status !== 'active') {
            session_destroy();
            http_response_code(403);
            exit('Account disabled. Contact admin.');
        }

        if (!in_array($role, ['teacher','officer','admin','dre_admin'], true)) {
            $_SESSION['user_pending'] = $user;
            //header('Location: ' . BASE_URL . '/pending.php');
            //exit;
        }
    }

    /** Find user by email or create */
    public static function findOrCreateUser(array $profile): array {
        global $pdo;

        // Domain restriction
        if (substr(strrchr($profile['email'], "@"), 1) !== ALLOWED_DOMAIN) {
            http_response_code(403);
            exit("Unauthorized domain. Use your " . ALLOWED_DOMAIN . " email.");
        }

        $stmt = $pdo->prepare('SELECT * FROM users WHERE email=:email LIMIT 1');
        $stmt->execute([':email'=>$profile['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Update name/picture
            $stmt = $pdo->prepare('UPDATE users SET name=:name, picture=:pic WHERE id=:id');
            $stmt->execute([
                ':name'=>$profile['name'],
                ':pic'=>$profile['picture'] ?? null,
                ':id'=>$user['id']
            ]);
            $stmt = $pdo->prepare('SELECT * FROM users WHERE id=:id');
            $stmt->execute([':id'=>$user['id']]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // Create new user (role assigned by admin later)
        $stmt = $pdo->prepare(
            'INSERT INTO users (email,name,picture,role,status) VALUES (:email,:name,:pic,:role,:status)'
        );
        $stmt->execute([
            ':email'=>$profile['email'],
            ':name'=>$profile['name'],
            ':pic'=>$profile['picture'] ?? null,
            ':role'=>'none',
            ':status'=>'active'
        ]);
        $id = (int)$pdo->lastInsertId();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id=:id');
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Get modules assigned to a user */
    public static function modulesForUser(int $userId): array {
        global $pdo;
        $stmt = $pdo->prepare("
            SELECT m.* 
            FROM modules m
            JOIN user_modules um ON um.module_id = m.id
            WHERE um.user_id = :uid AND m.is_active=1
            ORDER BY m.name ASC
        ");
        $stmt->execute([':uid'=>$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
