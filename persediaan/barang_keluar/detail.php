<?php
include_once __DIR__ . '/../../service/connection.php';

$id = $_GET['id'];

$query = mysqli_query($connection, "
SELECT
    bk.*,
    b.nama_barang
FROM barang_keluar bk
LEFT JOIN barang b
ON bk.id_barang=b.id_barang
WHERE bk.id_keluar='$id'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Detail Barang Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header">Detail Barang Keluar</div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>Barang</th>
                        <td><?= $data['nama_barang']; ?></td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td><?= $data['jumlah']; ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td><?= $data['tanggal_keluar']; ?></td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td><?= $data['keterangan']; ?></td>
                    </tr>

                </table>

                <a href="index.php" class="btn btn-primary">Kembali</a>

            </div>

        </div>

    </div>

</body>

</html>