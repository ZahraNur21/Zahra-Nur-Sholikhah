<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<h2>Dashboard Admin</h2>
<p>Selamat datang, <?= $_SESSION['user']['nama'] ?>!</p>
<ul>
    <li><a href="user/index.php">Kelola User</a></li>
    <li><a href="#">Kelola Alat</a></li>
    <li><a href="#">Kelola Kategori</a></li>
    <li><a href="#">Kelola Peminjaman</a></li>
    <li><a href="#">Kelola Pengembalian</a></li>
    <li><a href="../auth/logout.php">Logout</a></li>
</ul>