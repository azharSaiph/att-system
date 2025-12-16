<?php
require_once 'includes/auth.php';
require_once 'config.php';
$mysqli = db_connect();
$date = $_GET['date'] ?? date('Y-m-d');
// load students
$students = $mysqli->query('SELECT id, full_name FROM students ORDER BY full_name')->fetch_all(MYSQLI_ASSOC);
// existing attendance
$att = $mysqli->prepare('SELECT student_id, status FROM attendance WHERE `attendance_date`=?'); $att->bind_param('s',$date); $att->execute(); $res=$att->get_result(); $existing=[]; while($r=$res->fetch_assoc()) $existing[$r['student_id']]=$r['status'];

if ($_SERVER['REQUEST_METHOD']==='POST'){
    $date = $_POST['date'];
    $statuses = $_POST['status'] ?? [];
    $userId = $_SESSION['user']['id'];

    // Check if the recorded_by column exists in the DB (older installs may not have it)
    $has_recorded_by = false;
    $colres = $mysqli->query("SHOW COLUMNS FROM attendance LIKE 'recorded_by'");
    if ($colres && $colres->num_rows > 0) { $has_recorded_by = true; }

    foreach($statuses as $sid=>$sval){
        $sid = intval($sid);
        // upsert
        $stmt = $mysqli->prepare('SELECT id FROM attendance WHERE student_id=? AND `attendance_date`=?');
        $stmt->bind_param('is',$sid,$date);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows>0){
            $stmt->close();
            if ($has_recorded_by) {
                $u = $mysqli->prepare('UPDATE attendance SET status=?, recorded_by=? WHERE student_id=? AND `attendance_date`=?');
                $u->bind_param('siis',$sval,$userId,$sid,$date);
            } else {
                $u = $mysqli->prepare('UPDATE attendance SET status=? WHERE student_id=? AND `attendance_date`=?');
                $u->bind_param('sis',$sval,$sid,$date);
            }
            $u->execute();
            $u->close();
        } else {
            $stmt->close();
            if ($has_recorded_by) {
                $i = $mysqli->prepare('INSERT INTO attendance (student_id, `attendance_date`, status, recorded_by) VALUES (?, ?, ?, ?)');
                $i->bind_param('issi',$sid,$date,$sval,$userId);
            } else {
                $i = $mysqli->prepare('INSERT INTO attendance (student_id, `attendance_date`, status) VALUES (?, ?, ?)');
                $i->bind_param('iss',$sid,$date,$sval);
            }
            $i->execute();
            $i->close();
        }
    }
    // set a flash message and redirect back to the attendance page
    $_SESSION['flash'] = 'Attendance saved successfully.';
    header('Location: attendance.php?date='.urlencode($date)); exit;
}
?>
<?php include 'includes/header.php'; ?>
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_SESSION['flash']) ?></div>
  <?php unset($_SESSION['flash']); endif; ?>
<div class="d-flex justify-content-between mb-3"><h4>Attendance</h4>
  <form method="get" class="d-flex">
    <input type="date" name="date" value="<?= $date ?>" class="form-control me-2">
    <button class="btn btn-primary">Go</button>
  </form>
</div>
<form method="post">
  <input type="hidden" name="date" value="<?= $date ?>">
  <table class="table table-bordered">
    <thead><tr><th>#</th><th>Name</th><th>Present</th><th>Late</th><th>Absent</th></tr></thead>
    <tbody>
      <?php foreach($students as $s): $sid=$s['id']; ?>
      <tr>
        <td><?= $sid ?></td>
        <td><?= htmlspecialchars($s['full_name']) ?></td>
        <?php $cur = $existing[$sid] ?? '';?>
        <td class="text-center"><input type="radio" name="status[<?= $sid ?>]" value="Present" <?= $cur=='Present'?'checked':'' ?>></td>
        <td class="text-center"><input type="radio" name="status[<?= $sid ?>]" value="Late" <?= $cur=='Late'?'checked':'' ?>></td>
        <td class="text-center"><input type="radio" name="status[<?= $sid ?>]" value="Absent" <?= $cur=='Absent'?'checked':'' ?>></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <button class="btn btn-secondary">Save Attendance</button>
</form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>