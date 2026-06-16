<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php include '../config/koneksi.php'; ?>

<h4 class="mb-3">👥 Data Warga</h4>
<a href="tambah_warga.php" class="btn btn-success btn-sm mb-3">+ Tambah Warga</a>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
  <th>No</th><th>NIK</th><th>Nama</th><th>Alamat</th><th>Pekerjaan</th><th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$no=1;
$q=mysqli_query($conn,"SELECT * FROM warga ORDER BY id DESC");
while($w=mysqli_fetch_assoc($q)){
echo "<tr>
<td>$no</td>
<td>{$w['nik']}</td>
<td>{$w['nama']}</td>
<td>{$w['alamat']}</td>
<td>{$w['pekerjaan']}</td>
<td>
 <a href='edit_warga.php?id={$w['id']}' class='btn btn-warning btn-sm'>Edit</a>
 <a href='hapus_warga.php?id={$w['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus data?\")'>Hapus</a>
</td>
</tr>";
$no++;
}
?>
</tbody>
</table>

<?php include 'footer.php'; ?>
