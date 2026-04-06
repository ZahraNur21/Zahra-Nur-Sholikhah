<?php
include '../../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM users");
?>

<h2>Data User</h2>
<a href="tambah.php">Tambah User</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['username'] ?></td>
    <td><?= $d['role'] ?></td>
    <td>
        <a href="hapus.php?id=<?= $d['id'] ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
<form method="POST" action="proses_tambah.php">
Nama: <input type="text" name="nama"><br>
Username: <input type="text" name="username"><br>
Password: <input type="password" name="password"><br>
Role:
<select name="role">
    <option value="admin">Admin</option>
    <option value="user">User</option>
</select><br>
<button type="submit">Simpan</button>
</form>
<?php
include '../../config/koneksi.php';

mysqli_query($conn, "INSERT INTO users VALUES('', 
'$_POST[nama]', 
'$_POST[username]', 
md5('$_POST[password]'),
'$_POST[role]',
NOW())");

header("Location: index.php");
?>