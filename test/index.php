<?php
require_once 'config.php';
session_start();
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php'); exit;
}
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $stmt = $mysqli->prepare('SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1){
        $stmt->bind_result($id, $user, $hash, $role);
        $stmt->fetch();
        if (password_verify($password, $hash)){
            $_SESSION['user'] = ['id'=>$id,'username'=>$user,'role'=>$role];
            header('Location: dashboard.php'); exit;
        }
    }
    $error = 'Invalid credentials';
}
?>
<?php $no_header = true; include 'includes/header.php'; ?>
<div class="d-flex justify-content-center align-items-center" style="min-height:70vh">
  <div class="row g-0 w-100 justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-lg auth-card overflow-hidden">
        <div class="row g-0">
          <div class="col-md-6 bg-white d-flex flex-column align-items-center justify-content-center p-4">
            <img id="mainLogo" src="assets/img/logo-e-emblem.svg" alt="ETech Logo" style="width:140px">
            <h4 class="mt-3 mb-0" style="color:var(--primary)">ETech Attendance</h4>
            <p class="text-muted small text-center mt-2">Reliable, simple school attendance management</p>
            <div class="d-flex gap-2 mt-3">
              <img src="assets/img/logo-e-emblem.svg" data-src="assets/img/logo-e-emblem.svg" class="img-thumbnail logo-thumb" style="width:56px;cursor:pointer" alt="Emblem">
              <img src="assets/img/logo-e-wing.svg" data-src="assets/img/logo-e-wing.svg" class="img-thumbnail logo-thumb" style="width:56px;cursor:pointer" alt="Wing">
              <img src="assets/img/logo-e-head.svg" data-src="assets/img/logo-e-head.svg" class="img-thumbnail logo-thumb" style="width:56px;cursor:pointer" alt="Head">
            </div>
          </div>
          <div class="col-md-6 p-4 bg-light">
            <div class="mb-3 text-center">
              <h5 class="mb-1">Welcome back</h5>
              <small class="text-muted">Sign in to continue</small>
            </div>
            <?php if($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
            <form method="post">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input name="username" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="d-grid">
                <button class="btn btn-primary">Login</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<script>
// allow clicking thumbnails to swap main logo
document.querySelectorAll('.logo-thumb').forEach(el=>{
  el.addEventListener('click', ()=>{ document.getElementById('mainLogo').src = el.getAttribute('data-src'); document.querySelectorAll('.logo-thumb').forEach(x=>x.classList.remove('border-primary')); el.classList.add('border-primary'); });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>