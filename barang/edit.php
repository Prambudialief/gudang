<?php
include_once __DIR__ . '/../service/connection.php';

$id = $_GET['id'];

$barang = mysqli_query($connection, "
    SELECT * FROM barang
    WHERE id_barang='$id'
");

$data = mysqli_fetch_assoc($barang);

$kategori = mysqli_query($connection, "
    SELECT * FROM kategori_barang
    ORDER BY nama_kategori ASC
");

if (isset($_POST['update'])) {

    $id_kategori = $_POST['id_kategori'];
    $nama_barang = $_POST['nama_barang'];
    $satuan = $_POST['satuan'];

    $gambar = $data['gambar'];

    // cek apakah upload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {

        $ext = pathinfo(
            $_FILES['gambar']['name'],
            PATHINFO_EXTENSION
        );

        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array(strtolower($ext), $allowed)) {

            $gambar_baru = time() . '_' . rand(1000, 9999) . '.' . $ext;

            move_uploaded_file(
                $_FILES['gambar']['tmp_name'],
                '../uploads/' . $gambar_baru
            );

            // hapus gambar lama
            if (
                !empty($data['gambar']) &&
                file_exists('../uploads/' . $data['gambar'])
            ) {
                unlink('../uploads/' . $data['gambar']);
            }

            $gambar = $gambar_baru;
        }
    }

    mysqli_query($connection, "
        UPDATE barang
        SET
            id_kategori='$id_kategori',
            nama_barang='$nama_barang',
            gambar='$gambar',
            satuan='$satuan'
        WHERE id_barang='$id'
    ");

    header("Location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header">
                Edit Barang
            </div>

            <div class="card-body">

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label>Kategori</label>

                        <select name="id_kategori"
                            class="form-select">

                            <?php while ($k = mysqli_fetch_assoc($kategori)): ?>

                                <option
                                    value="<?= $k['id_kategori']; ?>"

                                    <?= ($data['id_kategori'] == $k['id_kategori'])
                                        ? 'selected'
                                        : ''; ?>>

                                    <?= $k['nama_kategori']; ?>

                                </option>

                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Nama Barang</label>

                        <input type="text"
                            class="form-control"
                            name="nama_barang"
                            value="<?= $data['nama_barang']; ?>"
                            required>
                    </div>

                    <div class="mb-3">

                        <label>Gambar Saat Ini</label>
                        <br>

                        <?php if (!empty($data['gambar'])): ?>

                            <img src="../uploads/<?= $data['gambar']; ?>"
                                width="150"
                                class="img-thumbnail mb-2">

                        <?php else: ?>

                            <div class="alert alert-secondary">
                                Belum ada gambar
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="mb-3">

                        <label>Ganti Gambar</label>

                        <input type="file"
                            name="gambar"
                            class="form-control"
                            accept=".jpg,.jpeg,.png">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti gambar
                        </small>

                    </div>

                    <div class="mb-3">
                        <label>Satuan</label>

                        <select name="satuan"
                            class="form-select">

                            <option <?= $data['satuan'] == 'Pcs' ? 'selected' : ''; ?>>
                                Pcs
                            </option>

                            <option <?= $data['satuan'] == 'Unit' ? 'selected' : ''; ?>>
                                Unit
                            </option>

                            <option <?= $data['satuan'] == 'Box' ? 'selected' : ''; ?>>
                                Box
                            </option>

                            <option <?= $data['satuan'] == 'Pack' ? 'selected' : ''; ?>>
                                Pack
                            </option>

                        </select>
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