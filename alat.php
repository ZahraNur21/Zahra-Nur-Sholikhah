<?php
include '../../config/koneksi.php';

$data = mysqli_query($conn, "
SELECT alat.*, kategori.nama_kategori 
FROM alat 
JOIN kategori ON alat.id_kategori = kategori.id
");
?>

<h2>Data Alat</h2>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<p>
<?= $d['nama_alat'] ?> - <?= $d['nama_kategori'] ?> (Stok: <?= $d['stok'] ?>)
</p>
<?php } ?>
<?php
include '../../config/koneksi.php';

mysqli_query($conn, "INSERT INTO alat VALUES('', 
'$_POST[nama]', 
'$_POST[kategori]', 
'$_POST[stok]', 
'baik')");

header("Location: index.php");
?>