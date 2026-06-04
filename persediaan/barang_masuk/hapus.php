<?php

include_once __DIR__ . '/../../service/connection.php';

$id = $_GET['id'];

$get = mysqli_query($connection,"
SELECT *
FROM barang_masuk
WHERE id_masuk='$id'
");

$data = mysqli_fetch_assoc($get);

mysqli_query($connection,"
UPDATE barang
SET stok = stok - ".$data['jumlah']."
WHERE id_barang='".$data['id_barang']."'
");

mysqli_query($connection,"
DELETE FROM barang_masuk
WHERE id_masuk='$id'
");

header("Location:index.php");