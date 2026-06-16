<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$q = mysqli_query($conn,"SELECT file_surat FROM pengajuan_surat WHERE id='$id'");
$d = mysqli_fetch_assoc($q);

$file = "../uploads/surat/".$d['file_surat'];

if (!file_exists($file)) {
  die("File tidak ditemukan");
}

header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=".$d['file_surat']);
readfile($file);
exit;
