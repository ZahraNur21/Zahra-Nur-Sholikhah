<?php
include '../../config/koneksi.php';

$data = mysqli_query($conn, "
SELECT * FROM peminjaman 
JOIN users ON peminjaman.id_user = users.id
");
?>

<h2>Laporan</h2>

<table border="1">
<tr>
    <th>User</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['tanggal_pinjam'] ?></td>
    <td><?= $d['status'] ?></td>
</tr>
<?php } ?>
</table>

<button onclick="window.print()">Print</button>