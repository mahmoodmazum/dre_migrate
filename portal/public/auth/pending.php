<?php
require __DIR__ . '/../../config.php';
session_start();
$u = $_SESSION['user_pending'] ?? null;
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Awaiting Access</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
  <div class="content-wrapper">
    <div class="content-header"><div class="container"><h1 class="m-0">Awaiting Access</h1></div></div>
    <section class="content"><div class="container">
      <div class="alert alert-info">
        Hi <?=htmlspecialchars($u['name'] ?? 'there')?>, your account (<?=htmlspecialchars($u['email'] ?? '')?>) is created but doesn’t have a role yet.
        Please contact admin to assign <b>Teacher</b> or <b>Officer</b>.
      </div>
      <a class="btn btn-secondary" href="<?=BASE_URL?>/public/auth/logout.php">Logout</a>
    </div></section>
  </div>
</div>
</body></html>
