<?php
include_once __DIR__ . '/../service/connection.php';

if(isset($_POST['simpan'])){

    $nama_kategori = $_POST['nama_kategori'];
    $keterangan = $_POST['keterangan'];

    mysqli_query($connection,"
        INSERT INTO kategori_barang
        (nama_kategori,keterangan)
        VALUES
        ('$nama_kategori','$keterangan')
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header">
            Tambah Kategori Barang
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control"></textarea>
                </div>

                <button type="submit"
                        name="simpan"
                        class="btn btn-success">
                    Simpan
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