<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn,
"UPDATE pengajuan_surat SET status='$status' WHERE id='$id'"
);

header("Location: page_pengajuan.php");
