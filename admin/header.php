<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin Desa Kebonagung</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f7fb; }
.sidebar {
  width:230px; min-height:100vh; background:#fff; border-right:1px solid #ddd;
}
.sidebar a {
  display:block; padding:12px 15px; color:#333; text-decoration:none;
}
.sidebar a.active, .sidebar a:hover {
  background:#0059b3; color:#fff;
}
.topbar {
  background:#0d2c54; color:#fff; padding:15px;
}
</style>
</head>
<body>

<div class="topbar d-flex justify-content-between align-items-center">
  <strong>Dashboard Admin Desa Kebonagung</strong>
  <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

<div class="d-flex">
