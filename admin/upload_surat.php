<?php
include '../config/koneksi.php';

$id = $_POST['id'];
$file = $_FILES['file']['name'];
$tmp = $_FILES['file']['tmp_name'];

$folder = "../uploads/surat/";
$namaFile = time().'_'.$file;

if (move_uploaded_file($tmp, $folder.$namaFile)) {
  mysqli_query($conn,"
    UPDATE pengajuan_surat 
    SET file_surat='$namaFile', status='Selesai'
    WHERE id='$id'
  ");
}

header("Location: page_pengajuan.php");
