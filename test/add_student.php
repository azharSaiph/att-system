<?php
require_once 'includes/auth.php';
require_once 'config.php';
$mysqli = db_connect();
$editing = false;
if (!empty($_GET['id'])){
    $editing = true;
    $id = intval($_GET['id']);
    $stmt = $mysqli->prepare('SELECT * FROM students WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $res = $stmt->get_result(); $student = $res->fetch_assoc();
}
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $full_name = $_POST['full_name'];
    $telephone = $_POST['telephone'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $guardian_name = $_POST['guardian_name'];
    $guardian_telephone = $_POST['guardian_telephone'];
    $mother_name = $_POST['mother_name'];
    $dob = $_POST['dob'];
    $place_of_birth = $_POST['place_of_birth'] ?? null;
    $registration_date = $_POST['registration_date'] ?? null;

    // Ensure optional student columns exist; try to add them if missing
    $needed = [
        'place_of_birth' => "VARCHAR(255) NULL",
        'registration_date' => "DATE NULL"
    ];
    foreach ($needed as $col => $def) {
        $check = $mysqli->query("SHOW COLUMNS FROM students LIKE '" . $mysqli->real_escape_string($col) . "'");
        if (!($check && $check->num_rows > 0)) {
            $mysqli->query("ALTER TABLE students ADD COLUMN `" . $mysqli->real_escape_string($col) . "` " . $def . " AFTER dob");
            if ($col === 'registration_date') {
                $mysqli->query("UPDATE students SET registration_date = CURDATE() WHERE registration_date IS NULL");
            }
        }
    }

    // Re-check column presence to decide which SQL to run
    $has_pob = ($mysqli->query("SHOW COLUMNS FROM students LIKE 'place_of_birth'") && $mysqli->query("SHOW COLUMNS FROM students LIKE 'place_of_birth'")->num_rows>0);
    $has_reg = ($mysqli->query("SHOW COLUMNS FROM students LIKE 'registration_date'") && $mysqli->query("SHOW COLUMNS FROM students LIKE 'registration_date'")->num_rows>0);

    if (!empty($_POST['id'])){
        $id = intval($_POST['id']);
        if ($has_pob && $has_reg) {
            $stmt = $mysqli->prepare('UPDATE students SET full_name=?, telephone=?, address=?, gender=?, guardian_name=?, guardian_telephone=?, mother_name=?, dob=?, place_of_birth=?, registration_date=? WHERE id=?');
            $stmt->bind_param('sssssssssi',$full_name,$telephone,$address,$gender,$guardian_name,$guardian_telephone,$mother_name,$dob,$place_of_birth,$registration_date,$id);
        } elseif ($has_pob && !$has_reg) {
            $stmt = $mysqli->prepare('UPDATE students SET full_name=?, telephone=?, address=?, gender=?, guardian_name=?, guardian_telephone=?, mother_name=?, dob=?, place_of_birth=? WHERE id=?');
            $stmt->bind_param('ssssssssi',$full_name,$telephone,$address,$gender,$guardian_name,$guardian_telephone,$mother_name,$dob,$place_of_birth,$id);
        } elseif (!$has_pob && $has_reg) {
            $stmt = $mysqli->prepare('UPDATE students SET full_name=?, telephone=?, address=?, gender=?, guardian_name=?, guardian_telephone=?, mother_name=?, dob=?, registration_date=? WHERE id=?');
            $stmt->bind_param('sssssssssi',$full_name,$telephone,$address,$gender,$guardian_name,$guardian_telephone,$mother_name,$dob,$registration_date,$id);
        } else {
            $stmt = $mysqli->prepare('UPDATE students SET full_name=?, telephone=?, address=?, gender=?, guardian_name=?, guardian_telephone=?, mother_name=?, dob=? WHERE id=?');
            $stmt->bind_param('sssssssi',$full_name,$telephone,$address,$gender,$guardian_name,$guardian_telephone,$mother_name,$dob,$id);
        }
        $stmt->execute();
        $stmt->close();
        header('Location: students.php'); exit;
    } else {
        if ($has_pob && $has_reg) {
            $stmt = $mysqli->prepare('INSERT INTO students (full_name, telephone, address, gender, guardian_name, guardian_telephone, mother_name, dob, place_of_birth, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssssssss',$full_name,$telephone,$address,$gender,$guardian_name,$guardian_telephone,$mother_name,$dob,$place_of_birth,$registration_date);
        } elseif ($has_pob && !$has_reg) {
            $stmt = $mysqli->prepare('INSERT INTO students (full_name, telephone, address, gender, guardian_name, guardian_telephone, mother_name, dob, place_of_birth) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssssss',$full_name,$telephone,$address,$gender,$guardian_name,$guardian_telephone,$mother_name,$dob,$place_of_birth);
        } elseif (!$has_pob && $has_reg) {
            $stmt = $mysqli->prepare('INSERT INTO students (full_name, telephone, address, gender, guardian_name, guardian_telephone, mother_name, dob, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssssss',$full_name,$telephone,$address,$gender,$guardian_name,$guardian_telephone,$mother_name,$dob,$registration_date);
        } else {
            $stmt = $mysqli->prepare('INSERT INTO students (full_name, telephone, address, gender, guardian_name, guardian_telephone, mother_name, dob) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssssss',$full_name,$telephone,$address,$gender,$guardian_name,$guardian_telephone,$mother_name,$dob);
        }
        $stmt->execute();
        $stmt->close();
        header('Location: students.php'); exit;
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="card"><div class="card-header"><?php echo $editing ? 'Edit Student' : 'Add Student' ?></div>
<div class="card-body">
<form method="post">
  <input type="hidden" name="id" value="<?= $editing ? $student['id'] : '' ?>">
  <div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Full Name</label><input name="full_name" class="form-control" value="<?= $editing?htmlspecialchars($student['full_name']):'' ?>" required></div>
    <div class="col-md-6 mb-3"><label>Telephone</label><input name="telephone" class="form-control" value="<?= $editing?htmlspecialchars($student['telephone']):'' ?>"></div>
    <div class="col-md-12 mb-3"><label>Address</label><textarea name="address" class="form-control"><?= $editing?htmlspecialchars($student['address']):'' ?></textarea></div>
    <div class="col-md-3 mb-3"><label>Gender</label><select name="gender" class="form-control"><option value="M" <?= ($editing && $student['gender']=='M')?'selected':'' ?>>M</option><option value="F" <?= ($editing && $student['gender']=='F')?'selected':'' ?>>F</option></select></div>
    <div class="col-md-9 mb-3"><label>Guardian Name</label><input name="guardian_name" class="form-control" value="<?= $editing?htmlspecialchars($student['guardian_name']):'' ?>"></div>
    <div class="col-md-6 mb-3"><label>Guardian Telephone</label><input name="guardian_telephone" class="form-control" value="<?= $editing?htmlspecialchars($student['guardian_telephone']):'' ?>"></div>
    <div class="col-md-6 mb-3"><label>Mother's Name</label><input name="mother_name" class="form-control" value="<?= $editing?htmlspecialchars($student['mother_name']):'' ?>"></div>
    <div class="col-md-6 mb-3"><label>Date of Birth</label><input type="date" name="dob" class="form-control" value="<?= $editing?$student['dob']:'' ?>"></div>
    <div class="col-md-6 mb-3"><label>Place of Birth</label><input name="place_of_birth" class="form-control" value="<?= $editing?htmlspecialchars($student['place_of_birth']):'' ?>"></div>
    <div class="col-md-6 mb-3"><label>Registration Date</label><input type="date" name="registration_date" class="form-control" value="<?= $editing?$student['registration_date']:date('Y-m-d') ?>"></div>
  </div>
  <button class="btn btn-secondary">Save</button>
  <a href="students.php" class="btn btn-outline-secondary">Cancel</a>
</form>
</div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>