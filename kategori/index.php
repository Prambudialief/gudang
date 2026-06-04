<?php
include_once __DIR__ . '/../service/connection.php';
$page = 'kategori';
include '../template/header.php';
include '../template/sidebar.php';
$query = mysqli_query($connection, "SELECT * FROM kategori_barang ORDER BY id_kategori DESC");
?>

<div class="col-lg-10 col-md-9 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Kategori Barang</h3>

        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Kategori
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th>Dibuat</th>
                        <th width="25%">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $no = 1;
                while($data = mysqli_fetch_assoc($query)) :
                ?>

                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data['nama_kategori']; ?></td>
                        <td><?= $data['keterangan']; ?></td>
                        <td><?= $data['created_at']; ?></td>

                        <td>

                            <a href="detail.php?id=<?= $data['id_kategori']; ?>"
                               class="btn btn-info btn-sm">
                               Detail
                            </a>

                            <a href="edit.php?id=<?= $data['id_kategori']; ?>"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>

                            <a href="hapus.php?id=<?= $data['id_kategori']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus data?')">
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
<?php include '../template/footer.php'; ?>