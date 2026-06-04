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
    $tanggal = $_POST['tanggal_keluar'];
    $keterangan = $_POST['keterangan'];

    $id_user = 1; // sementara

    // Cek stok barang
    $cek = mysqli_query($connection, "
    SELECT stok
    FROM barang
    WHERE id_barang = '$id_barang'
    ");

    $data = mysqli_fetch_assoc($cek);

    if ($jumlah > $data['stok']) {

        echo "
        <script>
            alert('Stok tidak mencukupi!');
            window.history.back();
        </script>
        ";

        exit;
    }

    // Simpan barang keluar
    mysqli_query($connection, "
    INSERT INTO barang_keluar
    (
        id_barang,
        jumlah,
        tanggal_keluar,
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

    // Kurangi stok
    mysqli_query($connection, "
    UPDATE barang
    SET stok = stok - $jumlah
    WHERE id_barang = '$id_barang'
    ");

    // Update status otomatis
    mysqli_query($connection, "
    UPDATE barang
    SET status =
        IF(stok > 0,'tersedia','tidak tersedia')
    WHERE id_barang = '$id_barang'
    ");

    header("Location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Barang Keluar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header">
                Tambah Barang Keluar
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
                                    (Stok: <?= $b['stok']; ?>)
                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>Jumlah Keluar</label>

                        <input type="number"
                               name="jumlah"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>Tanggal Keluar</label>

                        <input type="date"
                               name="tanggal_keluar"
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
                            class="btn btn-danger">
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