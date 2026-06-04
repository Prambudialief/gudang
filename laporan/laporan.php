<?php
include_once __DIR__ . '/../service/connection.php';

$awal  = isset($_GET['awal']) ? $_GET['awal'] : '';
$akhir = isset($_GET['akhir']) ? $_GET['akhir'] : '';

$sql = "
SELECT *
FROM (
    SELECT
        bm.tanggal_masuk AS tanggal,
        b.nama_barang,
        bm.jumlah,
        'Masuk' AS jenis,
        u.nama AS user
    FROM barang_masuk bm
    JOIN barang b ON bm.id_barang = b.id_barang
    LEFT JOIN users u ON bm.id_user = u.id_user

    UNION ALL

    SELECT
        bk.tanggal_keluar AS tanggal,
        b.nama_barang,
        bk.jumlah,
        'Keluar' AS jenis,
        u.nama AS user
    FROM barang_keluar bk
    JOIN barang b ON bk.id_barang = b.id_barang
    LEFT JOIN users u ON bk.id_user = u.id_user
) laporan
";

if (!empty($awal) && !empty($akhir)) {
    $sql .= " WHERE tanggal BETWEEN '$awal' AND '$akhir' ";
}

$sql .= " ORDER BY tanggal DESC ";

$query = mysqli_query($connection, $sql);

include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">

    <h3 class="mb-4">Laporan Persediaan Barang</h3>

    <!-- FILTER -->
    <form method="GET" class="row g-3 mb-4">

        <div class="col-md-4">
            <input type="date" name="awal" class="form-control" value="<?= $awal ?>">
        </div>

        <div class="col-md-4">
            <input type="date" name="akhir" class="form-control" value="<?= $akhir ?>">
        </div>

        <div class="col-md-4">
            <button class="btn btn-primary">
                <i class="bi bi-search"></i> Filter
            </button>

            <a href="laporan.php" class="btn btn-secondary">
                Reset
            </a>

            <a href="cetak_laporan.php?awal=<?= $awal ?>&akhir=<?= $akhir ?>"
                class="btn btn-success">
                Download PDF
            </a>
        </div>

    </form>

    <!-- TABLE -->
    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>User</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($query)):
                        ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['tanggal'] ?></td>
                                <td><?= $row['nama_barang'] ?></td>
                                <td>
                                    <?php if ($row['jenis'] == 'Masuk'): ?>
                                        <span class="badge bg-success">Masuk</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Keluar</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $row['jumlah'] ?></td>
                                <td><?= $row['user'] ?? '-' ?></td>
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