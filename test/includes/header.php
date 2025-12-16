<?php
require_once __DIR__ . '/../config.php';
if (session_status() == PHP_SESSION_NONE) session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
// allow pages to request a minimal header (no navbar/sidebar) by setting $no_header = true before including header.php
$no_header = isset($no_header) ? (bool)$no_header : false;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ETech Attendance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons for sidebar -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="assets/js/main.js" defer></script>
</head>
<body>
<?php if (!$no_header): ?>
<div class="d-flex" id="page-wrapper">
  <?php if($user): include __DIR__ . '/sidebar.php'; endif; ?>
  <div id="page-content" class="w-100">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container-fluid">
    <button class="btn btn-sm btn-outline-secondary me-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
    <a class="navbar-brand" href="dashboard.php">ETech Attendance</a>
    <div class="ms-auto d-flex align-items-center">
      <?php if($user): ?>
      <div class="me-3 text-muted small">Signed in as <strong><?=htmlspecialchars($user['username'])?></strong></div>
      <a class="btn btn-sm btn-outline-danger" href="logout.php">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container-fluid mt-4">
<?php else: ?>
<div class="container mt-5">
<?php endif; ?>