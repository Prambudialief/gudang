<?php
include_once __DIR__ . '/../../service/connection.php';
$page = 'barang_keluar';
$query = mysqli_query($connection, "
SELECT
    bk.*,
    b.nama_barang,
    b.gambar
FROM barang_keluar bk
LEFT JOIN barang b
ON bk.id_barang = b.id_barang
ORDER BY bk.id_keluar DESC
");
include '../../template/header.php';
include '../../template/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">

    <div class="d-flex justify-content-between mb-4">
        <h3>Data Barang Keluar</h3>
        <a href="tambah.php" class="btn btn-primary">+ Barang Keluar</a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1;
                    while ($data = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <?php if (!empty($data['gambar'])): ?>
                                    <img src="../../uploads/<?= $data['gambar']; ?>"
                                        width="70"
                                        height="70"
                                        class="img-thumbnail"
                                        style="object-fit:cover;">
                                <?php else: ?>
                                    <span class="badge bg-secondary">
                                        No Image
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td><?= $data['nama_barang']; ?></td>
                            <td><?= $data['jumlah']; ?></td>
                            <td><?= $data['tanggal_keluar']; ?></td>
                            <td><?= $data['keterangan']; ?></td>
                            <td>
                                <a href="hapus.php?id=<?= $data['id_keluar']; ?>" class="btn btn-warning btn-sm">Hapus</a>
                                <a href="detail.php?id=<?= $data['id_keluar']; ?>" class="btn btn-info btn-sm">Detail</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

<?php
include '../../template/footer.php';
?>