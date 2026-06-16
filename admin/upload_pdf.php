<?php
session_start();
include '../config/koneksi.php';

$id = $_POST['id'];

if (!isset($_FILES['pdf'])) {
    die("File tidak ditemukan");
}

$folder = "../upload/surat/";
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$namaFile = time() . "_" . basename($_FILES['pdf']['name']);
$target = $folder . $namaFile;

$ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
if ($ext != 'pdf') {
    die("File harus PDF");
}

if (move_uploaded_file($_FILES['pdf']['tmp_name'], $target)) {

    mysqli_query($conn, "
        UPDATE pengajuan_surat 
        SET file_pdf='$namaFile' 
        WHERE id='$id'
    ");

    header("Location: page_pengajuan.php?upload=success");
} else {
    echo "Gagal upload";
}
