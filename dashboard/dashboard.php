<?php
include_once __DIR__ . '/../service/connection.php';

// TOTAL BARANG
$total_barang = mysqli_fetch_assoc(mysqli_query($connection, "
SELECT COUNT(*) as total FROM barang
"))['total'];

// STOK MASUK
$stok_masuk = mysqli_fetch_assoc(mysqli_query($connection, "
SELECT SUM(jumlah) as total FROM barang_masuk
"))['total'] ?? 0;

// STOK KELUAR
$stok_keluar = mysqli_fetch_assoc(mysqli_query($connection, "
SELECT SUM(jumlah) as total FROM barang_keluar
"))['total'] ?? 0;

// STOK RENDAH (<10)
$stok_rendah = mysqli_fetch_assoc(mysqli_query($connection, "
SELECT COUNT(*) as total FROM barang WHERE stok < 10
"))['total'];

// STOK TERTINGGI
$stok_tertinggi = mysqli_fetch_assoc(mysqli_query($connection, "
SELECT MAX(stok) as max_stok FROM barang
"))['max_stok'] ?? 0;

// BARANG TERBARU (AKTIVITAS)
$aktivitas = mysqli_query($connection, "
(
    SELECT
        bm.tanggal_masuk as tanggal,
        b.nama_barang,
        b.gambar,
        bm.jumlah,
        'Masuk' as jenis
    FROM barang_masuk bm
    JOIN barang b ON bm.id_barang = b.id_barang
)
UNION ALL
(
    SELECT
        bk.tanggal_keluar as tanggal,
        b.nama_barang,
        b.gambar,
        bk.jumlah,
        'Keluar' as jenis
    FROM barang_keluar bk
    JOIN barang b ON bk.id_barang = b.id_barang
)
ORDER BY tanggal DESC
LIMIT 5
");
?>
<?php
include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-0">Dashboard Persediaan Barang</h3>
            <small class="text-muted">Selamat datang Admin</small>
        </div>

    </div>

    <!-- CARD -->
    <div class="row g-4">

        <!-- TOTAL BARANG -->
        <div class="col-lg col-md-6">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <small>Total Barang</small>
                        <h3 class="fw-bold"><?= $total_barang ?></h3>
                    </div>
                    <i class="bi bi-box fs-1 text-primary"></i>
                </div>
            </div>
        </div>

        <!-- STOK MASUK -->
        <div class="col-lg col-md-6">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <small>Stok Masuk</small>
                        <h3 class="fw-bold"><?= $stok_masuk ?></h3>
                    </div>
                    <i class="bi bi-arrow-down-circle fs-1 text-success"></i>
                </div>
            </div>
        </div>

        <!-- STOK KELUAR -->
        <div class="col-lg col-md-6">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <small>Stok Keluar</small>
                        <h3 class="fw-bold"><?= $stok_keluar ?></h3>
                    </div>
                    <i class="bi bi-arrow-up-circle fs-1 text-danger"></i>
                </div>
            </div>
        </div>

        <!-- STOK RENDAH -->
        <div class="col-lg col-md-6">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <small>Stok Rendah (&lt;10)</small>
                        <h3 class="fw-bold"><?= $stok_rendah ?></h3>
                    </div>
                    <i class="bi bi-exclamation-triangle fs-1 text-warning"></i>
                </div>
            </div>
        </div>

        <!-- STOK TERTINGGI -->
        <div class="col-lg col-md-6">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <small>Stok Tertinggi</small>
                        <h3 class="fw-bold"><?= $stok_tertinggi ?></h3>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-1 text-info"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- TABLE AKTIVITAS -->
    <div class="card shadow-sm mt-5">

        <div class="card-header bg-white">
            <h5 class="mb-0">Aktivitas Persediaan Terbaru</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Gambar</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($a = mysqli_fetch_assoc($aktivitas)): ?>

                            <tr>
                                <td>
                                    <?php if (!empty($a['gambar'])): ?>
                                        <img src="../uploads/<?= $a['gambar']; ?>"
                                            width="60"
                                            height="60"
                                            class="img-thumbnail"
                                            style="object-fit:cover;">
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            No Image
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $a['tanggal'] ?></td>
                                <td><?= $a['nama_barang'] ?></td>
                                <td>
                                    <?php if ($a['jenis'] == 'Masuk'): ?>
                                        <span class="badge bg-success">Masuk</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Keluar</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $a['jumlah'] ?></td>
                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include '../template/footer.php'; ?>