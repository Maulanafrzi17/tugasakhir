<?php
include '../config/koneksi.php';

$q = mysqli_query($conn, "SELECT * FROM warga ORDER BY idUtama DESC");
?>

<h4 class="text-primary mb-3">👥 Daftar Warga</h4>

<div class="table-responsive">
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark text-center">
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Nama</th>
            <th>No KK</th>
            <th>Alamat</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Pekerjaan</th>
        </tr>
    </thead>
    <tbody>
    <?php
    if (mysqli_num_rows($q) > 0) {
        $no = 1;
        while ($w = mysqli_fetch_assoc($q)) {
            echo "<tr>
                <td class='text-center'>{$no}</td>
                <td>{$w['nik']}</td>
                <td>{$w['nama']}</td>
                <td>{$w['no_kk']}</td>
                <td>{$w['alamat']}</td>
                <td>{$w['jenis_kelamin']}</td>
                <td>".($w['tanggal_lahir'] ? date('d-m-Y', strtotime($w['tanggal_lahir'])) : '-')."</td>
                <td>{$w['pekerjaan']}</td>
            </tr>";
            $no++;
        }
    } else {
        echo "<tr><td colspan='8' class='text-center text-muted'>
              Belum ada data warga
              </td></tr>";
    }
    ?>
    </tbody>
</table>
</div>
