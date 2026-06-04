<?php
require '../vendor/autoload.php';

use Dompdf\Dompdf;

include_once __DIR__ . '/../service/connection.php';

$awal = $_GET['awal'];
$akhir = $_GET['akhir'];

$query = mysqli_query($connection,"
SELECT
    bm.tanggal_masuk AS tanggal,
    b.nama_barang,
    bm.jumlah,
    'Masuk' AS jenis
FROM barang_masuk bm
JOIN barang b ON bm.id_barang = b.id_barang
WHERE bm.tanggal_masuk BETWEEN '$awal' AND '$akhir'

UNION ALL

SELECT
    bk.tanggal_keluar AS tanggal,
    b.nama_barang,
    bk.jumlah,
    'Keluar' AS jenis
FROM barang_keluar bk
JOIN barang b ON bk.id_barang = b.id_barang
WHERE bk.tanggal_keluar BETWEEN '$awal' AND '$akhir'

ORDER BY tanggal DESC
");

$html = "
<h3>Laporan Persediaan Barang</h3>
<table border='1' width='100%' cellpadding='5'>
<tr>
<th>Tanggal</th>
<th>Barang</th>
<th>Jenis</th>
<th>Jumlah</th>
</tr>
";

while($row = mysqli_fetch_assoc($query)){
$html .= "
<tr>
<td>{$row['tanggal']}</td>
<td>{$row['nama_barang']}</td>
<td>{$row['jenis']}</td>
<td>{$row['jumlah']}</td>
</tr>
";
}

$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("laporan.pdf");