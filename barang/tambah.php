<?php
include_once __DIR__ . '/../service/connection.php';

$kategori = mysqli_query(
    $connection,
    "SELECT * FROM kategori_barang ORDER BY nama_kategori ASC"
);

if(isset($_POST['simpan'])){

    $id_kategori = $_POST['id_kategori'];
    $nama_barang = $_POST['nama_barang'];
    $satuan = $_POST['satuan'];

    // upload gambar
    $gambar = '';

    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){

        $ext = pathinfo(
            $_FILES['gambar']['name'],
            PATHINFO_EXTENSION
        );

        $gambar = time().'_'.rand(1000,9999).'.'.$ext;

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            '../uploads/'.$gambar
        );
    }

    mysqli_query($connection,"
        INSERT INTO barang
        (
            id_kategori,
            nama_barang,
            gambar,
            satuan,
            stok,
            status
        )
        VALUES
        (
            '$id_kategori',
            '$nama_barang',
            '$gambar',
            '$satuan',
            '0',
            'tidak tersedia'
        )
    ");

    header("Location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            Tambah Barang
        </div>

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">

                    <label>Kategori</label>

                    <select
                        name="id_kategori"
                        class="form-select"
                        required>

                        <option value="">
                            Pilih Kategori
                        </option>

                        <?php while($k = mysqli_fetch_assoc($kategori)): ?>

                            <option value="<?= $k['id_kategori']; ?>">
                                <?= $k['nama_kategori']; ?>
                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Nama Barang</label>

                    <input
                        type="text"
                        name="nama_barang"
                        class="form-control"
                        required>

                </div>

                <!-- FIELD GAMBAR -->
                <div class="mb-3">

                    <label>Gambar Barang</label>

                    <input
                        type="file"
                        name="gambar"
                        class="form-control"
                        accept="image/*">

                    <small class="text-muted">
                        Format: JPG, JPEG, PNG
                    </small>

                </div>

                <div class="mb-3">

                    <label>Satuan</label>

                    <select
                        name="satuan"
                        class="form-select">

                        <option value="Pcs">Pcs</option>
                        <option value="Unit">Unit</option>
                        <option value="Box">Box</option>
                        <option value="Pack">Pack</option>

                    </select>

                </div>

                <button
                    type="submit"
                    name="simpan"
                    class="btn btn-success">

                    Simpan

                </button>

                <a
                    href="index.php"
                    class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>