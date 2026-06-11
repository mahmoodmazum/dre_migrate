<?php
require __DIR__ . '/../lib/Auth.php';
require __DIR__ . '/../db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
Auth::requireLogin();
$user = $_SESSION['user'];
// Fetch modules for user
$modules = Auth::modulesForUser($user['id']);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>CUET Portal | Dashboard</title>
<!-- MUI CDN -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" />
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons" />
<script src="https://unpkg.com/@mui/material@5.15.14/umd/material-ui.development.js"></script>
<style>
  body {
    font-family: 'Roboto', sans-serif;
    margin: 0;
    background: #f5f5f5;
  }
  .navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 24px;
    background: #1976d2;
    color: white;
  }
  .navbar a {
    color: white;
    text-decoration: none;
    margin-left: 16px;
  }
  .container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 0 16px;
  }
  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
  }
</style>
</head>
<body>
  <nav class="navbar">
    <span class="navbar-brand">CUET Portal</span>
    <a href="<?= BASE_URL ?>/public/auth/logout.php">Logout</a>
  </nav>

  <div class="container">
    <div class="grid">
      <?php if (empty($modules)): ?>
        <div style="grid-column: span 3;">
          <div style="padding:16px; background:#fff3cd; border:1px solid #ffeeba; border-radius:8px; color:#856404;">
            No modules assigned. Contact admin.
          </div>
        </div>
      <?php else: ?>
        <?php 
          $colors = [
            "#1976d2", "#2e7d32", "#d32f2f", "#f57c00", 
            "#7b1fa2", "#0288d1", "#c2185b", "#388e3c"
          ];
          $i = 0;
        ?>
        <?php foreach ($modules as $m): ?>
          <?php $color = $colors[$i % count($colors)]; $i++; ?>
          <div>
            <div style="background: <?= $color ?>; color:white; border-radius:12px; padding:20px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
              <h3 style="margin:0 0 8px 0;"><?= htmlspecialchars($m['name']) ?></h3>
              <p style="margin:0 0 16px 0;"><?= htmlspecialchars($m['description'] ?? '') ?></p>
              <a href="<?= BASE_URL ?>/public/open_module.php?id=<?= (int)$m['id'] ?>" 
                 style="color:white; text-decoration:none; font-weight:500;">
                 Open <span class="material-icons" style="vertical-align:middle;">arrow_forward</span>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
