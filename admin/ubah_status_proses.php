<?php
include '../config/koneksi.php';

$id     = $_POST['id'];
$status = $_POST['status'];

mysqli_query($conn, "UPDATE pengajuan_surat SET status='$status' WHERE id='$id'");

echo "<script>alert('Status berhasil diperbarui!');window.location='page_pengajuan.php';</script>";
