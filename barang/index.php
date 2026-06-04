<?php
include_once __DIR__ . '/../service/connection.php';
$page = 'barang';
$query = mysqli_query($connection, "
SELECT
    barang.*,
    kategori_barang.nama_kategori
FROM barang
LEFT JOIN kategori_barang
ON barang.id_kategori = kategori_barang.id_kategori
ORDER BY barang.id_barang DESC
");
include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">

    <div class="d-flex justify-content-between mb-4">

        <h3>Daftar Barang</h3>

        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Barang
        </a>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $no = 1;

                        while ($data = mysqli_fetch_assoc($query)):
                        ?>

                            <tr>

                                <td><?= $no++; ?></td>
                                <td>
                                    <?php if (!empty($data['gambar'])): ?>
                                        <img src="../uploads/<?= $data['gambar']; ?>"
                                            width="70"
                                            height="70"
                                            class="img-thumbnail"
                                            style="object-fit:cover;">
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            Tidak Ada Gambar
                                        </span>
                                    <?php endif; ?>
                                </td>


                                <td><?= $data['nama_barang']; ?></td>

                                <td><?= $data['nama_kategori']; ?></td>

                                <td><?= $data['satuan']; ?></td>

                                <td><?= $data['stok']; ?></td>

                                <td>

                                    <?php if ($data['stok'] > 0): ?>

                                        <span class="badge bg-success">
                                            Tersedia
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            Tidak Tersedia
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <a href="detail.php?id=<?= $data['id_barang']; ?>"
                                        class="btn btn-info btn-sm">
                                        Detail
                                    </a>

                                    <a href="edit.php?id=<?= $data['id_barang']; ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <a href="hapus.php?id=<?= $data['id_barang']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data?')">
                                        Hapus
                                    </a>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
<?php
include '../template/footer.php';
?>