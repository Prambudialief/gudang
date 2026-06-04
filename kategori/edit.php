<?php
include_once __DIR__ . '/../service/connection.php';

$id = $_GET['id'];

$query = mysqli_query($connection,"
SELECT * FROM kategori_barang
WHERE id_kategori='$id'
");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nama_kategori = $_POST['nama_kategori'];
    $keterangan = $_POST['keterangan'];

    mysqli_query($connection,"
    UPDATE kategori_barang
    SET
    nama_kategori='$nama_kategori',
    keterangan='$keterangan'
    WHERE id_kategori='$id'
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Kategori</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header">
Edit Kategori
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Nama Kategori</label>
<input type="text"
       class="form-control"
       name="nama_kategori"
       value="<?= $data['nama_kategori']; ?>"
       required>
</div>

<div class="mb-3">
<label>Keterangan</label>
<textarea class="form-control"
          name="keterangan"><?= $data['keterangan']; ?></textarea>
</div>

<button type="submit"
        name="update"
        class="btn btn-warning">
Update
</button>

<a href="index.php"
   class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

</body>
</html>