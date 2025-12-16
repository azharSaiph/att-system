<?php
require_once 'includes/auth.php';
require_once 'config.php';
$mysqli = db_connect();
if ($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['username'])){
    $username = $_POST['username']; $password = $_POST['password']; $role = $_POST['role'];
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)'); $stmt->bind_param('sss',$username,$hash,$role); $stmt->execute();
    header('Location: users.php'); exit;
}
$users = $mysqli->query('SELECT id, username, role, created_at FROM users ORDER BY id DESC');
?>
<?php include 'includes/header.php'; ?>
<div class="d-flex justify-content-between mb-3">
  <h4>Users</h4>
  <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#addUser">Add User</button>
</div>
<table class="table table-striped"><thead><tr><th>#</th><th>Username</th><th>Role</th><th>Created</th></tr></thead><tbody>
<?php while($u=$users->fetch_assoc()): ?>
<tr><td><?= $u['id'] ?></td><td><?= htmlspecialchars($u['username']) ?></td><td><?= $u['role'] ?></td><td><?= $u['created_at'] ?></td></tr>
<?php endwhile; ?>
</tbody></table>

<!-- Modal -->
<div class="modal fade" id="addUser" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post"><div class="modal-header"><h5 class="modal-title">Add User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div><div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div><div class="mb-3"><label>Role</label><select name="role" class="form-control"><option value="staff">Staff</option><option value="admin">Admin</option></select></div></div><div class="modal-footer"><button class="btn btn-secondary">Create</button></div></form></div></div></div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>