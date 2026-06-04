<?php
include_once __DIR__ . '/../../service/connection.php';

$barang = mysqli_query($connection, "
SELECT *
FROM barang
ORDER BY nama_barang ASC
");

if (isset($_POST['simpan'])) {

    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal_masuk'];
    $keterangan = $_POST['keterangan'];

    $id_user = 1; // sementara

    mysqli_query($connection, "
    INSERT INTO barang_masuk
    (
        id_barang,
        jumlah,
        tanggal_masuk,
        keterangan,
        id_user
    )
    VALUES
    (
        '$id_barang',
        '$jumlah',
        '$tanggal',
        '$keterangan',
        '$id_user'
    )
    ");

    mysqli_query($connection, "
    UPDATE barang
    SET stok = stok + $jumlah
    WHERE id_barang = '$id_barang'
    ");

    mysqli_query($connection, "
    UPDATE barang
    SET status='tersedia'
    WHERE id_barang='$id_barang'
    ");

    header("Location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Tambah Barang Masuk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header">
                Tambah Barang Masuk
            </div>

            <div class="card-body">

                <form method="POST">

                    <div class="mb-3">

                        <label>Barang</label>

                        <select name="id_barang"
                            class="form-select"
                            required>

                            <option value="">
                                Pilih Barang
                            </option>

                            <?php while ($b = mysqli_fetch_assoc($barang)): ?>

                                <option value="<?= $b['id_barang']; ?>">
                                    <?= $b['nama_barang']; ?>
                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>Jumlah Masuk</label>

                        <input type="number"
                            name="jumlah"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label>Tanggal Masuk</label>

                        <input type="date"
                            name="tanggal_masuk"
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