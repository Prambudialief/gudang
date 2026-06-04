<?php
include_once __DIR__ . '/../service/connection.php';

$id = $_GET['id'];

mysqli_query($connection,"
DELETE FROM kategori_barang
WHERE id_kategori='$id'
");

header("Location:index.php");
exit;