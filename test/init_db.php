<?php
/**
 * Run this once in browser to create DB and tables and default admin user
 * e.g. http://localhost/test/init_db.php
 */
require_once __DIR__ . '/config.php';

// Connect without DB to create DB
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($mysqli->connect_errno) {
    die('Connection failed: ' . $mysqli->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!$mysqli->query($sql)) die('DB create error: ' . $mysqli->error);
$mysqli->close();

$mysqli = db_connect();

// users table
$mysqli->query("CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// students table
$mysqli->query("CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(255) NOT NULL,
  telephone VARCHAR(50),
  address TEXT,
  gender ENUM('M','F') DEFAULT 'M',
  guardian_name VARCHAR(255),
  guardian_telephone VARCHAR(50),
  mother_name VARCHAR(255),
  dob DATE,
  place_of_birth VARCHAR(255),
  registration_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Ensure certain student columns exist (migration for older databases)
$neededStudentCols = [
    'place_of_birth' => "VARCHAR(255) NULL",
    'registration_date' => "DATE NULL"
];
foreach ($neededStudentCols as $col => $definition) {
    $c = $mysqli->query("SHOW COLUMNS FROM students LIKE '" . $mysqli->real_escape_string($col) . "'");
    if ($c && $c->num_rows == 0) {
        $mysqli->query("ALTER TABLE students ADD COLUMN `" . $mysqli->real_escape_string($col) . "` " . $definition . " AFTER dob");
        // if registration_date was just added, set it to today for existing rows to avoid nulls
        if ($col === 'registration_date') {
            $mysqli->query("UPDATE students SET registration_date = CURDATE() WHERE registration_date IS NULL");
        }
    }
}

// attendance table
$mysqli->query("CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  `attendance_date` DATE NOT NULL,
  status ENUM('Present','Late','Absent') NOT NULL,
  recorded_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Ensure `attendance_date` column exists (migration from older installs that used `date`)
$colRes = $mysqli->query("SHOW COLUMNS FROM attendance LIKE 'attendance_date'");
if ($colRes && $colRes->num_rows == 0) {
    $old = $mysqli->query("SHOW COLUMNS FROM attendance LIKE 'date'");
    if ($old && $old->num_rows > 0) {
        // rename old `date` to `attendance_date`
        $mysqli->query("ALTER TABLE attendance CHANGE `date` `attendance_date` DATE NOT NULL");
    } else {
        // add the new column if totally missing
        $mysqli->query("ALTER TABLE attendance ADD COLUMN `attendance_date` DATE NOT NULL AFTER student_id");
    }
}

// Ensure `recorded_by` column exists (migration for older installations)
$rb = $mysqli->query("SHOW COLUMNS FROM attendance LIKE 'recorded_by'");
if ($rb && $rb->num_rows == 0) {
    // add the column (nullable so existing rows are fine)
    $mysqli->query("ALTER TABLE attendance ADD COLUMN recorded_by INT NULL AFTER status");
    // attempt to add foreign key constraint; suppress error if it already exists or DB engine doesn't allow
    @$mysqli->query("ALTER TABLE attendance ADD CONSTRAINT fk_attendance_recorded_by FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL");
}

// Insert default user if not exists
$defaultUser = 'ETech';
$defaultPass = '141152';
$stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param('s', $defaultUser);
stmt_execute: $stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $hash = password_hash($defaultPass, PASSWORD_DEFAULT);
    $ins = $mysqli->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    $ins->bind_param('ss', $defaultUser, $hash);
    $ins->execute();
}
$stmt->close();

// Sample student
$s = $mysqli->prepare("SELECT id FROM students LIMIT 1");
$s->execute();
$s->store_result();
if ($s->num_rows === 0) {
    $a = $mysqli->prepare("INSERT INTO students (full_name, telephone, address, gender, guardian_name, guardian_telephone, mother_name, dob, place_of_birth, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $name = 'John Doe'; $tel='0123456789'; $addr='123 Main St'; $gender='M'; $gname='Jane Doe'; $gtel='0987654321'; $mother='Anna Doe'; $dob='2010-05-15'; $pob='CityX'; $reg='2025-01-12';
    $a->bind_param('ssssssssss',$name,$tel,$addr,$gender,$gname,$gtel,$mother,$dob,$pob,$reg);
    $a->execute();
}
$s->close();

echo "<h3>DB & tables created (or already existed). Default admin user created: <strong>ETech</strong> / <strong>141152</strong></h3>";
echo "<p>Now go to <a href=\"index.php\">Login</a></p>";

$mysqli->close();
?>