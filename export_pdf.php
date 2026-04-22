<?php
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include 'config/db.php';

$dompdf = new Dompdf();

$data = $conn->query("SELECT * FROM transaksi");

$html = "<h2>Laporan</h2><table border='1'>";
while($d = $data->fetch_assoc()){
    $html .= "<tr><td>{$d['keterangan']}</td><td>{$d['jumlah']}</td></tr>";
}
$html .= "</table>";

$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("laporan.pdf");