<?php
require __DIR__ . '/../lib/Auth.php';
require __DIR__ . '/../db.php';

Auth::requireLogin();
session_start();
if (($_SESSION['user']['role'] ?? '') !== 'admin') { http_response_code(403); exit('Admins only'); }

// Handle updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $userId   = (int)$_POST['user_id'];
  $role     = $_POST['role'] ?? 'none';
  $mods     = array_map('intval', $_POST['modules'] ?? []);

  $pdo->beginTransaction();
  try {
    $stmt = $pdo->prepare('UPDATE users SET role=:r WHERE id=:id');
    $stmt->execute([':r'=>$role, ':id'=>$userId]);

    $stmt = $pdo->prepare('DELETE FROM user_modules WHERE user_id=:id');
    $stmt->execute([':id'=>$userId]);

    if ($mods) {
      $ins = $pdo->prepare('INSERT INTO user_modules (user_id, module_id) VALUES (:uid, :mid)');
      foreach ($mods as $mid) {
        $ins->execute([':uid'=>$userId, ':mid'=>$mid]);
      }
    }

    $pdo->commit();
    $msg = 'Updated successfully';
  } catch (Exception $e) {
    $pdo->rollBack();
    $msg = 'Update failed';
  }
}

// Load lists
$users   = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
$modules = $pdo->query("SELECT * FROM modules WHERE is_active=1 ORDER BY name")->fetchAll();

// Preload user->modules map
$map = [];
$rows = $pdo->query("SELECT user_id, module_id FROM user_modules")->fetchAll();
foreach ($rows as $r) { $map[$r['user_id']][] = (int)$r['module_id']; }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><title>Admin | Permissions</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
  <div class="content-wrapper">
    <section class="content-header"><div class="container"><h1>Permissions</h1></div></section>
    <section class="content"><div class="container">
      <?php if (!empty($msg)): ?><div class="alert alert-info"><?=$msg?></div><?php endif; ?>
      <div class="card">
        <div class="card-body">
          <form method="post">
            <div class="form-group">
              <label>User</label>
              <select name="user_id" class="form-control" required>
                <option value="">Select user</option>
                <?php foreach ($users as $u): ?>
                <option value="<?=$u['id']?>"><?=htmlspecialchars($u['name'])?> (<?=htmlspecialchars($u['email'])?>)</option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label>Role</label>
              <select name="role" class="form-control">
                <option value="teacher">teacher</option>
                <option value="officer">officer</option>
                <option value="admin">admin</option>
                <option value="none">none</option>
              </select>
            </div>

            <div class="form-group">
              <label>Modules</label>
              <div class="row">
                <?php foreach ($modules as $m): ?>
                <div class="col-md-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="modules[]" value="<?=$m['id']?>" id="m<?=$m['id']?>">
                    <label class="form-check-label" for="m<?=$m['id']?>"><?=htmlspecialchars($m['name'])?></label>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>

            <button class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
          </form>
        </div>
      </div>
    </div></section>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
