<?php session_start(); if (!empty($_SESSION['user'])) { header('Location: /dashboard.php'); exit; } ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>CUET Portal | Sign In</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- AdminLTE + deps (CDNs) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="#" class="h1"><b>Aqua</b> Portal</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Sign in using your <b>@<?=htmlspecialchars(ALLOWED_DOMAIN)?></b> account</p>
      <a href="/login.php" class="btn btn-danger btn-block">
        <i class="fab fa-google"></i> Sign in with Google
      </a>
      <p class="mt-3 small text-muted">
        Only Teachers & Officers have access. If you just registered, wait for admin approval.
      </p>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
