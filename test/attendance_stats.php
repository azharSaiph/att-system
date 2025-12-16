<?php
require_once 'includes/auth.php';
require_once 'config.php';
$mysqli = db_connect();
$type = $_GET['type'] ?? 'daily';
if ($type === 'daily'){
    $date = $_GET['date'] ?? date('Y-m-d');
    $stmt = $mysqli->prepare("SELECT status, COUNT(*) as c FROM attendance WHERE `attendance_date`=? GROUP BY status");
    $stmt->bind_param('s',$date);
    $stmt->execute(); $res = $stmt->get_result();
    $data=['present'=>0,'late'=>0,'absent'=>0];
    while($r=$res->fetch_assoc()){
        $stat = strtolower($r['status']); $data[$stat] = (int)$r['c'];
    }
    header('Content-Type: application/json'); echo json_encode(['present'=>$data['present'],'late'=>$data['late'],'absent'=>$data['absent']]);
    exit;
} elseif ($type === 'monthly'){
    $month = $_GET['month'] ?? date('Y-m'); // YYYY-MM
    $stmt = $mysqli->prepare("SELECT status, COUNT(*) as c FROM attendance WHERE DATE_FORMAT(`attendance_date`, '%Y-%m') = ? GROUP BY status");
    $stmt->bind_param('s',$month);
    $stmt->execute(); $res = $stmt->get_result();
    $data=['present'=>0,'late'=>0,'absent'=>0];
    while($r=$res->fetch_assoc()){
        $stat = strtolower($r['status']); $data[$stat] = (int)$r['c'];
    }
    header('Content-Type: application/json'); echo json_encode(['present'=>$data['present'],'late'=>$data['late'],'absent'=>$data['absent']]);
    exit;
}
?>