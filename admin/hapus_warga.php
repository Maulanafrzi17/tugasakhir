<?php
session_start();
include '../config/koneksi.php';

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid.");
}
$id = (int) $_GET['id'];

// Hapus data
$hapus = "DELETE FROM warga WHERE id = $id";

if (mysqli_query($conn, $hapus)) {
    echo "<script>
            alert('Data warga berhasil dihapus');
            window.location='data_warga.php';
          </script>";
} else {
    die("Gagal menghapus data: " . mysqli_error($conn));
}
