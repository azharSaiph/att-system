<?php
require_once 'includes/auth.php';
require_once 'config.php';
$mysqli = db_connect();
$type = isset($_GET['type']) ? $_GET['type'] : 'daily';
$selected = [];
// Use isset to avoid PHP 8.1+ "Undefined array key" warnings
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
if ($type === 'daily'){
    $stmt = $mysqli->prepare("SELECT a.*, s.full_name FROM attendance a JOIN students s ON s.id=a.student_id WHERE a.`attendance_date`=? ORDER BY s.full_name");
    $stmt->bind_param('s',$date); $stmt->execute(); $res = $stmt->get_result();
} else {
    $stmt = $mysqli->prepare("SELECT a.*, s.full_name FROM attendance a JOIN students s ON s.id=a.student_id WHERE DATE_FORMAT(a.`attendance_date`, '%Y-%m') = ? ORDER BY a.`attendance_date`, s.full_name");
    $stmt->bind_param('s',$month); $stmt->execute(); $res = $stmt->get_result();
}
?>
<?php include 'includes/header.php'; ?>
<div class="d-flex justify-content-between mb-3">
  <h4>Reports</h4>
  <div>
    <button class="btn btn-outline-primary" id="toggleType">Toggle (Daily/Monthly)</button>
  </div>
</div>
<form id="reportForm" class="mb-3">
  <input type="hidden" name="type" value="<?= $type ?>">
  <?php if ($type==='daily'): ?>
  <input type="date" name="date" value="<?= $date ?>" class="form-control d-inline-block w-auto me-2">
  <?php else: ?>
  <input type="month" name="month" value="<?= $month ?>" class="form-control d-inline-block w-auto me-2">
  <?php endif; ?>
  <button class="btn btn-primary">View</button>
</form>
<table class="table table-bordered">
  <thead><tr><th>#</th><th>Student</th><th>Date</th><th>Status</th></tr></thead>
  <tbody>
    <?php while($r=$res->fetch_assoc()): ?>
    <tr>
      <td><?= $r['id'] ?></td>
      <td><?= htmlspecialchars($r['full_name']) ?></td>
      <td><?= htmlspecialchars($r['attendance_date']) ?></td>
      <td><?= $r['status'] ?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<hr>
<div class="card mb-3"><div class="card-header">Summary Chart</div>
  <div class="card-body"><canvas id="reportChart" height="120"></canvas></div>
</div>
</div>
<script>
const type = '<?= $type ?>';
const dateParam = '<?= $type==='daily'?$date:$month ?>';
fetch('attendance_stats.php?type=' + (type==='daily'? 'daily' : 'monthly') + '&' + (type==='daily'?'date':'month') + '=' + encodeURIComponent(dateParam))
.then(r=>r.json()).then(data=>{
  new Chart(document.getElementById('reportChart'), {type:'bar', data:{labels:['Present','Late','Absent'], datasets:[{label:'Count', data:[data.present, data.late, data.absent], backgroundColor:['#2ecc71','#f1c40f','#e74c3c']}]}})
});

document.getElementById('toggleType').addEventListener('click', ()=>{
  const f = document.getElementById('reportForm');
  if (f.type.value === 'daily') { f.type.value='monthly'; f.querySelector('[name=date]').remove(); if(!f.querySelector('[name=month]')){ const m = document.createElement('input'); m.type='month'; m.name='month'; m.className='form-control d-inline-block w-auto me-2'; m.value='<?= date('Y-m') ?>'; f.insertBefore(m, f.querySelector('button')); } }
  else { f.type.value='daily'; f.querySelector('[name=month]').remove(); if(!f.querySelector('[name=date]')){ const d = document.createElement('input'); d.type='date'; d.name='date'; d.className='form-control d-inline-block w-auto me-2'; d.value='<?= date('Y-m-d') ?>'; f.insertBefore(d, f.querySelector('button')); } }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>