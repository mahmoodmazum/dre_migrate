<!-- sidebar.php -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= BASE_URL ?>/public/admin/index.php" class="brand-link">
        <span class="brand-text font-weight-light">CUET Portal</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= $_SESSION['user']['picture'] ?? BASE_URL.'/assets/img/default-user.png' ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?= htmlspecialchars($_SESSION['user']['name'] ?? 'Admin') ?></a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/public/admin/index.php" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Assign Module -->

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/public/admin/index.php" class="nav-link">
                        <i class="nav-icon fas fa-tasks"></i>
                        <p>Assign Module</p>
                    </a>
                </li>

                

                <!-- User Management -->
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/public/admin/users.php" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>User Management</p>
                    </a>
                </li>

                <!-- Module Permissions -->
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/public/admin/deassign_module.php" class="nav-link">
                        <i class="nav-icon fas fa-key"></i>
                        <p>De-assign Module</p>
                    </a>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/public/auth/logout.php" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
