<?php
require_once 'includes/auth.php';
require_once 'config.php';
$mysqli = db_connect();
$q = '%';
if (!empty($_GET['q'])) { $q = '%' . $_GET['q'] . '%'; }
$stmt = $mysqli->prepare("SELECT id, full_name, telephone, registration_date FROM students WHERE full_name LIKE ? ORDER BY id DESC");
$stmt->bind_param('s', $q); $stmt->execute(); $rs = $stmt->get_result();
?>
<?php include 'includes/header.php'; ?>
<div class="d-flex justify-content-between mb-3">
  <h4>Students</h4>
  <div>
    <a href="add_student.php" class="btn btn-secondary">Add Student</a>
  </div>
</div>
<form class="mb-3">
  <div class="input-group">
    <input name="q" value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>" class="form-control" placeholder="Search by name">
    <button class="btn btn-primary">Search</button>
  </div>
</form>
<table class="table table-striped">
  <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Reg Date</th><th>Actions</th></tr></thead>
  <tbody>
    <?php while($r=$rs->fetch_assoc()): ?>
    <tr>
      <td><?= $r['id'] ?></td>
      <td><?= htmlspecialchars($r['full_name']) ?></td>
      <td><?= htmlspecialchars($r['telephone']) ?></td>
      <td><?= $r['registration_date'] ?></td>
      <td>
        <a href="add_student.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
        <a href="delete_student.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete student?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>