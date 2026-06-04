<?php
include_once __DIR__ . '/../../service/connection.php';

$id = $_GET['id'];

// ambil data dulu
$get = mysqli_query($connection,"
SELECT * FROM barang_keluar WHERE id_keluar='$id'
");

$data = mysqli_fetch_assoc($get);

// rollback stok
mysqli_query($connection,"
UPDATE barang
SET stok = stok + ".$data['jumlah']."
WHERE id_barang='".$data['id_barang']."'
");

// hapus transaksi
mysqli_query($connection,"
DELETE FROM barang_keluar WHERE id_keluar='$id'
");

header("Location:index.php");
exit;