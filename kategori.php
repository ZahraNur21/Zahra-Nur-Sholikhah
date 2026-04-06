<?php
include '../../config/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM kategori");
?>

<h2>Kategori</h2>
<a href="tambah.php">Tambah</a>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<p><?= $d['nama_kategori'] ?></p>
<?php } ?>
<?php
include '../../config/koneksi.php';
mysqli_query($conn, "INSERT INTO kategori VALUES('', '$_POST[nama]')");
header("Location: index.php");
?>