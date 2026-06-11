<?php
require __DIR__ . '/../../lib/Auth.php';
require __DIR__ . '/../../db.php';

Auth::requireLogin();
$user = $_SESSION['user'];

// Only admin allowed
if ($user['role'] !== 'admin') {
    http_response_code(403);
    exit('Access restricted: Admins only.');
}

// Fetch users with module names
$sql = "
    SELECT u.id, u.name, u.email, u.role, u.status,
           GROUP_CONCAT(m.name ORDER BY m.name SEPARATOR ', ') AS modules
    FROM users u
    LEFT JOIN user_modules um ON u.id = um.user_id
    LEFT JOIN modules m ON um.module_id = m.id
    GROUP BY u.id, u.name, u.email, u.role, u.status
    ORDER BY u.name ASC
";
$users = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Users Management</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
  <!-- AdminLTE -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Sidebar -->
  <?php include 'sidebar.php'; ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid d-flex justify-content-between align-items-center">
        <h1>Users Management</h1>
        <button class="btn btn-success" data-toggle="modal" data-target="#addUserModal">
          <i class="fas fa-user-plus"></i> Add User
        </button>
      </div>
    </section>

    <section class="content">
      <div class="card">
        <div class="card-body">
          <table id="usersTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Modules</th>
                <th style="width:120px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
              <tr>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
                <td>
                  <?php if ($u['status'] === 'active'): ?>
                    <span class="badge badge-success">Active</span>
                  <?php else: ?>
                    <span class="badge badge-danger">Inactive</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?= $u['modules'] ? htmlspecialchars($u['modules']) : '<span class="text-muted">No Modules</span>' ?>
                </td>
                <td>
                  <button class="btn btn-sm btn-primary editBtn"
                          data-id="<?= $u['id'] ?>"
                          data-name="<?= htmlspecialchars($u['name']) ?>"
                          data-role="<?= $u['role'] ?>"
                          data-status="<?= $u['status'] ?>">
                    <i class="fas fa-edit"></i> Modify
                  </button>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal">
  <div class="modal-dialog">
    <form method="post" action="update_user.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modify User</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="userId">

        <div class="form-group">
          <label for="userName">Name</label>
          <input type="text" class="form-control" id="userName" disabled>
        </div>

        <div class="form-group">
          <label for="userRole">Role</label>
          <select name="role" id="userRole" class="form-control">
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="officer">Officer</option>
            <option value="dre_admin">DRE Admin</option>
            <option value="admin">Admin</option>
          </select>
        </div>

        <div class="form-group">
          <label for="userStatus">Status</label>
          <select name="status" id="userStatus" class="form-control">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal">
  <div class="modal-dialog">
    <form method="post" action="add_user.php" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New User</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="newUserName">Name</label>
          <input type="text" name="name" id="newUserName" class="form-control" required>
        </div>

        <div class="form-group">
          <label for="newUserEmail">Email</label>
          <input type="email" name="email" id="newUserEmail" class="form-control" required>
        </div>

        <div class="form-group">
          <label for="newUserRole">Role</label>
          <select name="role" id="newUserRole" class="form-control" required>
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="officer">Officer</option>
            <option value="admin">Admin</option>
            <option value="dre_admin">DRE Admin</option>
            <option value="none">None</option>
          </select>
        </div>

        <div class="form-group">
          <label for="newUserStatus">Status</label>
          <select name="status" id="newUserStatus" class="form-control" required>
            <option value="active" selected>Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>

        <div class="form-group">
          <label for="newUserPicture">Picture (optional)</label>
          <input type="file" name="picture" id="newUserPicture" class="form-control-file">
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Add User</button>
      </div>
    </form>
  </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(function () {
  $('#usersTable').DataTable({
    responsive: true
  });

  // Open edit modal and fill data
  $('.editBtn').click(function () {
    $('#userId').val($(this).data('id'));
    $('#userName').val($(this).data('name'));
    $('#userRole').val($(this).data('role'));
    $('#userStatus').val($(this).data('status'));
    $('#editUserModal').modal('show');
  });
});
</script>
</body>
</html>
