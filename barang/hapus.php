<?php
include_once __DIR__ . '/../service/connection.php';

$id = $_GET['id'];

// cek transaksi barang masuk
$cekMasuk = mysqli_num_rows(
    mysqli_query(
        $connection,
        "SELECT * FROM barang_masuk WHERE id_barang='$id'"
    )
);

// cek transaksi barang keluar
$cekKeluar = mysqli_num_rows(
    mysqli_query(
        $connection,
        "SELECT * FROM barang_keluar WHERE id_barang='$id'"
    )
);

if($cekMasuk > 0 || $cekKeluar > 0){

    echo "
    <script>
        alert('Barang tidak dapat dihapus karena sudah memiliki transaksi.');
        window.location='index.php';
    </script>
    ";
    exit;
}

mysqli_query(
    $connection,
    "DELETE FROM barang WHERE id_barang='$id'"
);

header("Location:index.php");
exit;