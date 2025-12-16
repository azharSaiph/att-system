<?php
require_once 'includes/auth.php';
require_once 'config.php';
$mysqli = db_connect();
// counts
$total = $mysqli->query('SELECT COUNT(*) as c FROM students')->fetch_object()->c;
$today = date('Y-m-d');
// Get all attendance counts in a single query to avoid "commands out of sync" errors
$stmt = $mysqli->prepare("SELECT 
    SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) AS present,
    SUM(CASE WHEN status='Late' THEN 1 ELSE 0 END) AS late,
    SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) AS absent
  FROM attendance WHERE `attendance_date` = ?");
$stmt->bind_param('s', $today);
$stmt->execute();
$stmt->bind_result($pc, $lc, $ac);
$stmt->fetch();
$stmt->close();
?>
<?php include 'includes/header.php'; ?>
<div class="row g-3">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0">Dashboard</h4>
      <div>
        <a href="attendance.php" class="btn btn-sm btn-secondary me-2">Take Attendance</a>
        <a href="add_student.php" class="btn btn-sm btn-primary">Add Student</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card metric-card p-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="value"><?= $total ?></div>
          <div class="muted small">Total Students</div>
        </div>
        <div class="text-end text-muted"><i class="bi bi-people fs-2"></i></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card metric-card p-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="value text-success"><?= $pc ?></div>
          <div class="muted small">Present Today</div>
        </div>
        <div class="text-end text-muted"><i class="bi bi-check-circle fs-2 text-success"></i></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card metric-card p-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="value text-warning"><?= $lc ?></div>
          <div class="muted small">Late Today</div>
        </div>
        <div class="text-end text-muted"><i class="bi bi-clock fs-2 text-warning"></i></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card metric-card p-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="value text-danger"><?= $ac ?></div>
          <div class="muted small">Absent Today</div>
        </div>
        <div class="text-end text-muted"><i class="bi bi-x-circle fs-2 text-danger"></i></div>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-header">Attendance Overview (<?= $today ?>)</div>
      <div class="card-body">
        <canvas id="attendanceChart" height="140"></canvas>
      </div>
    </div>
    <div class="card mb-3">
      <div class="card-header">Recent Attendance Records</div>
      <div class="card-body">
        <table class="table table-sm">
          <thead><tr><th>#</th><th>Student</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
            <?php
            $records = $mysqli->query("SELECT a.id, s.full_name, a.attendance_date as date, a.status FROM attendance a JOIN students s ON s.id=a.student_id ORDER BY a.attendance_date DESC LIMIT 8");
            while($rec=$records->fetch_assoc()): ?>
            <tr><td><?= $rec['id'] ?></td><td><?= htmlspecialchars($rec['full_name']) ?></td><td><?= $rec['date'] ?></td><td><?= $rec['status'] ?></td></tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-header">Recently Registered Students</div>
      <div class="card-body">
        <ul class="list-unstyled mb-0">
          <?php
          $res = $mysqli->query('SELECT id, full_name, registration_date FROM students ORDER BY id DESC LIMIT 6');
          while($r=$res->fetch_assoc()): ?>
          <li class="py-2 border-bottom"><strong><?= htmlspecialchars($r['full_name']) ?></strong><br><small class="text-muted">Registered: <?= $r['registration_date'] ?></small></li>
          <?php endwhile;?>
        </ul>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">Quick Actions</div>
      <div class="card-body">
        <a href="add_student.php" class="btn btn-sm btn-primary mb-2 w-100">Add Student</a>
        <a href="attendance.php" class="btn btn-sm btn-secondary w-100">Take Attendance</a>
      </div>
    </div>
  </div>
</div>
</div>
<script>
const ctx = document.getElementById('attendanceChart');
fetch('attendance_stats.php?type=daily&date=<?= $today ?>')
.then(r=>r.json()).then(data=>{
  new Chart(ctx, {type:'doughnut', data:{labels:['Present','Late','Absent'], datasets:[{data:[data.present, data.late, data.absent], backgroundColor:['#2ecc71','#f1c40f','#e74c3c']}]}, options:{plugins:{legend:{position:'bottom'}}}})
});

// Sidebar toggle for small screens
document.getElementById('sidebarToggle').addEventListener('click', function(){
  const sb = document.getElementById('sidebar');
  if(sb) sb.classList.toggle('show');
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>