<?php
require_once 'includes/auth.php';
require_once 'config.php';
if (empty($_GET['id'])) { header('Location: students.php'); exit; }
$mysqli = db_connect();
$id = intval($_GET['id']);
$stmt = $mysqli->prepare('DELETE FROM students WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute();
header('Location: students.php'); exit;
?>