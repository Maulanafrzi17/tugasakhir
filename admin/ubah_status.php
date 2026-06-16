<?php
include '../config/koneksi.php';

$id     = $_GET['id'];
$status = $_GET['status'];

$query = mysqli_query($conn,
    "UPDATE pengajuan_surat SET status='$status' WHERE id='$id'"
);

if ($query) {
    header("Location: page_pengajuan.php");
} else {
    echo "Gagal update status";
}
