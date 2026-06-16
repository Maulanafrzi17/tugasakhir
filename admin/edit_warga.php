<?php
session_start();
include '../config/koneksi.php';

// Validasi parameter id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid.");
}
$id = (int) $_GET['id'];

// Ambil data warga
$sql = "SELECT * FROM warga WHERE id = $id";
$result = mysqli_query($conn, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    die("Data warga tidak ditemukan.");
}
$data = mysqli_fetch_assoc($result);

// Proses update
if (isset($_POST['update'])) {
    $nik            = $_POST['nik'];
    $no_kk          = $_POST['no_kk'];
    $nama           = $_POST['nama'];
    $jenis_kelamin  = $_POST['jenis_kelamin'];
    $tanggal_lahir  = $_POST['tanggal_lahir'];
    $alamat         = $_POST['alamat'];
    $pekerjaan      = $_POST['pekerjaan'];

    $update = "UPDATE warga SET
                nik='$nik',
                no_kk='$no_kk',
                nama='$nama',
                jenis_kelamin='$jenis_kelamin',
                tanggal_lahir='$tanggal_lahir',
                alamat='$alamat',
                pekerjaan='$pekerjaan'
               WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        echo "<script>
                alert('Data warga berhasil diperbarui');
                window.location='data_warga.php';
              </script>";
        exit;
    } else {
        die("Gagal update: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Warga</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h4 class="text-primary mb-3">✏️ Edit Data Warga</h4>

    <form method="post">
        <div class="mb-2">
            <label>NIK</label>
            <input type="text" name="nik" class="form-control" value="<?= $data['nik'] ?>" required>
        </div>
        <div class="mb-2">
            <label>No KK</label>
            <input type="text" name="no_kk" class="form-control" value="<?= $data['no_kk'] ?>" required>
        </div>
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
        </div>
        <div class="mb-2">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="Laki-laki" <?= $data['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $data['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
            </select>
        </div>
        <div class="mb-2">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" value="<?= $data['tanggal_lahir'] ?>">
        </div>
        <div class="mb-2">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?= $data['alamat'] ?></textarea>
        </div>
        <div class="mb-3">
            <label>Pekerjaan</label>
            <input type="text" name="pekerjaan" class="form-control" value="<?= $data['pekerjaan'] ?>">
        </div>

        <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
        <a href="data_warga.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>
