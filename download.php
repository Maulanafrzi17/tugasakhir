<?php
$file = $_GET['file'];
$path = "uploads/surat/" . $file;

if (!file_exists($path)) {
    die("File tidak ditemukan");
}

header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=\"$file\"");
header("Content-Length: " . filesize($path));

readfile($path);
exit;
