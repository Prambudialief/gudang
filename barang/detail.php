<?php
include_once __DIR__ . '/../service/connection.php';

$id = $_GET['id'];

$query = mysqli_query($connection,"
    SELECT
        barang.*,
        kategori_barang.nama_kategori
    FROM barang
    LEFT JOIN kategori_barang
    ON barang.id_kategori = kategori_barang.id_kategori
    WHERE barang.id_barang = '$id'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            Detail Barang
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="25%">Nama Barang</th>
                    <td><?= $data['nama_barang']; ?></td>
                </tr>

                <tr>
                    <th>Kategori</th>
                    <td><?= $data['nama_kategori']; ?></td>
                </tr>

                <tr>
                    <th>Satuan</th>
                    <td><?= $data['satuan']; ?></td>
                </tr>

                <tr>
                    <th>Stok</th>
                    <td><?= $data['stok']; ?></td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>

                        <?php if($data['stok'] > 0): ?>

                            <span class="badge bg-success">
                                Tersedia
                            </span>

                        <?php else: ?>

                            <span class="badge bg-danger">
                                Tidak Tersedia
                            </span>

                        <?php endif; ?>

                    </td>
                </tr>

                <tr>
                    <th>Dibuat</th>
                    <td><?= $data['created_at']; ?></td>
                </tr>

            </table>

            <a href="index.php"
               class="btn btn-primary">
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>