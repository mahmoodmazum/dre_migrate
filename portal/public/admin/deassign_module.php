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

// Fetch users
$users = $pdo->query("SELECT id, name, email, role FROM users ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>CUET Portal | Deassign Module</title>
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
                <p>Remove module access from users</p>
            </div>
        </div>

        <!-- Main Content -->
        <section class="content">
            <div class="container-fluid">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Deassign Module</h3>
                    </div>
                    <div class="card-body">
                        <form action="process_deassign.php" method="POST">
                            <div class="form-group">
                                <label>Select User</label>
                                <select name="user_id" id="userSelect" class="form-control" required>
                                    <option value="">-- Choose User --</option>
                                    <?php foreach ($users as $u): ?>
                                    <option value="<?= $u['id'] ?>">
                                        <?= htmlspecialchars($u['name'] . ' (' . $u['role'] . ')') ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Assigned Modules</label>
                                <select name="module_id" id="moduleSelect" class="form-control" required>
                                    <option value="">-- Select a user first --</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Remove Access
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
    // Fetch assigned modules dynamically
    $('#userSelect').on('change', function(){
        var userId = $(this).val();
        if(userId){
            $.getJSON('get_user_modules.php', {user_id: userId}, function(data){
                var $mod = $('#moduleSelect');
                $mod.empty();
                if(data.length > 0){
                    $.each(data, function(i, m){
                        $mod.append($('<option>', {value:m.id, text:m.name}));
                    });
                } else {
                    $mod.append('<option value="">No modules assigned</option>');
                }
            });
        }
    });
});
</script>
</body>
</html>
