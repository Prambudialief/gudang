<?php
include_once __DIR__ . '/../service/connection.php';

$id = $_GET['id'];

$query = mysqli_query($connection,"
SELECT * FROM kategori_barang
WHERE id_kategori='$id'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="card shadow">
<div class="card-header">
Detail Kategori
</div>

<div class="card-body">

<table class="table">

<tr>
    <th>Nama Kategori</th>
    <td><?= $data['nama_kategori']; ?></td>
</tr>

<tr>
    <th>Keterangan</th>
    <td><?= $data['keterangan']; ?></td>
</tr>

<tr>
    <th>Dibuat</th>
    <td><?= $data['created_at']; ?></td>
</tr>

</table>

<a href="index.php" class="btn btn-primary">
Kembali
</a>

</div>
</div>

</div>

</body>
</html>