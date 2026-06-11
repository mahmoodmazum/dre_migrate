<?php
require __DIR__ . '/../../lib/Auth.php';
require __DIR__ . '/../../db.php';

session_start();
Auth::requireLogin();
$user = $_SESSION['user'];

// Only admin allowed
if ($user['role'] !== 'admin') {
    http_response_code(403);
    exit('Access restricted: Admins only.');
}

// Fetch users and modules
$users = $pdo->query("SELECT id, name, email, role FROM users ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$modules = $pdo->query("SELECT id, name FROM modules WHERE is_active=1 ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>CUET Portal | Admin Panel</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="<?= BASE_URL ?>/public/auth/logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <?php include __DIR__ . "/sidebar.php"; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Page Header -->
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0">Admin Panel</h1>
                <p>Assign modules to users, roles, or all users</p>
            </div>
        </div>

        <!-- Main Content -->
        <section class="content">
            <div class="container-fluid">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Assign Module</h3>
                    </div>
                    <div class="card-body">
                        <form action="assign_module.php" method="POST">
                            <div class="form-group">
                                <label>Select Module</label>
                                <select name="module_id" class="form-control" required>
                                    <option value="">-- Choose Module --</option>
                                    <?php foreach ($modules as $m): ?>
                                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Assign To</label>
                                <select name="assign_type" class="form-control" required>
                                    <option value="">-- Choose --</option>
                                    <option value="specific">Specific User</option>
                                    <option value="role">By Role</option>
                                    <option value="all">All Users</option>
                                </select>
                            </div>

                            <div class="form-group" id="specific_user_div" style="display:none;">
                                <label>Select User</label>
                                <select name="user_id" class="form-control">
                                    <option value="">-- Choose User --</option>
                                    <?php foreach ($users as $u): ?>
                                    <option value="<?= $u['id'] ?>">
                                        <?= htmlspecialchars($u['name'] . ' (' . $u['role'] . ')') ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group" id="role_div" style="display:none;">
                                <label>Select Role</label>
                                <select name="role_name" class="form-control">
                                    <option value="">-- Choose Role --</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="officer">Officer</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Assign Module
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </section>
    </div>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
$(function(){
    $('select[name=assign_type]').on('change', function(){
        var val = $(this).val();
        $('#specific_user_div,#role_div').hide();
        if(val==='specific'){ $('#specific_user_div').show(); }
        else if(val==='role'){ $('#role_div').show(); }
    });
});
</script>
</body>
</html>
