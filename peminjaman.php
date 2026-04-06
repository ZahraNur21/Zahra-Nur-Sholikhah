<?php
session_start();
include '../../config/koneksi.php';

$id = $_GET['id'];
$id_user = $_SESSION['user']['id'];

// Ambil detail peminjaman
$detail = mysqli_query($conn, "
SELECT * FROM detail_peminjaman WHERE id_peminjaman='$id'
");

while($d = mysqli_fetch_assoc($detail)) {

    // Kurangi stok alat
    mysqli_query($conn, "
    UPDATE alat 
    SET stok = stok - $d[jumlah] 
    WHERE id = $d[id_alat]
    ");
}

// Update status peminjaman
mysqli_query($conn, "
UPDATE peminjaman SET status='disetujui' WHERE id='$id'
");

// Log aktivitas
mysqli_query($conn, "
INSERT INTO log_aktivitas (id_user, aktivitas)
VALUES ('$id_user', 'Menyetujui peminjaman ID $id')
");

header("Location: index.php");
?>