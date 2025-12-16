<?php
require_once 'config.php';
$mysqli = db_connect();
$res = $mysqli->query("SHOW COLUMNS FROM attendance");
echo "<pre>";
while($r = $res->fetch_assoc()){ print_r($r); }
echo "</pre>";
?>