<?php
include 'config/db.php';

function rupiah($angka){
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

$totalMasuk = $conn->query("SELECT COALESCE(SUM(jumlah),0) AS total FROM transaksi WHERE tipe='Pemasukan'")->fetch_assoc()['total'];
$totalKeluar = $conn->query("SELECT COALESCE(SUM(jumlah),0) AS total FROM transaksi WHERE tipe='Pengeluaran'")->fetch_assoc()['total'];
$saldo = $totalMasuk - $totalKeluar;

$rekap = $conn->query("
    SELECT k.nama_kategori,
    SUM(CASE WHEN t.tipe='Pemasukan' THEN t.jumlah ELSE 0 END) AS pemasukan,
    SUM(CASE WHEN t.tipe='Pengeluaran' THEN t.jumlah ELSE 0 END) AS pengeluaran,
    SUM(CASE WHEN t.tipe='Pemasukan' THEN t.jumlah ELSE -t.jumlah END) AS total
    FROM kategori k
    LEFT JOIN transaksi t ON t.kategori_id = k.id
    GROUP BY k.id
    ORDER BY k.nama_kategori ASC
");

$kategoriDonut = $conn->query("
    SELECT k.nama_kategori, COALESCE(SUM(t.jumlah),0) AS total
    FROM transaksi t
    JOIN kategori k ON t.kategori_id = k.id
    WHERE t.tipe='Pengeluaran'
    GROUP BY k.id
    ORDER BY total DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - KeuanganKu</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="app">
    <aside class="sidebar">
        <div class="logo-box">
            <h2>KeuanganKu</h2>
            <p>Catat keuangan, raih tujuan</p>
        </div>

        <nav class="menu">
            <a href="index.php">Dashboard</a>
            <a href="transaksi.php">Transaksi</a>
            <a href="kategori.php">Kategori</a>
            <a href="laporan.php" class="active">Laporan</a>
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Laporan</h1>
                <p>Lihat laporan keuangan secara detail.</p>
            </div>
        </div>

        <div class="kpi-mini">
            <div class="mini green">Total Pemasukan<div class="big"><?= rupiah($totalMasuk); ?></div></div>
            <div class="mini red">Total Pengeluaran<div class="big"><?= rupiah($totalKeluar); ?></div></div>
            <div class="mini blue">Saldo<div class="big"><?= rupiah($saldo); ?></div></div>
        </div>

        <div class="grid-2">
            <section class="panel">
                <div class="panel-header">
                    <h3>Pemasukan vs Pengeluaran</h3>
                </div>
                <canvas id="chartBar" height="180"></canvas>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <h3>Pengeluaran per Kategori</h3>
                </div>
                <canvas id="chartDonut" height="180"></canvas>
            </section>
        </div>

        <section class="panel" style="margin-top:18px;">
            <div class="panel-header">
                <h3>Ringkasan per Kategori</h3>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Pemasukan</th>
                            <th>Pengeluaran</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $rekap->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                            <td><?= rupiah($row['pemasukan']); ?></td>
                            <td><?= rupiah($row['pengeluaran']); ?></td>
                            <td><?= rupiah($row['total']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<script>
new Chart(document.getElementById('chartBar'), {
    type: 'bar',
    data: {
        labels: ['Pemasukan', 'Pengeluaran'],
        datasets: [{
            data: [<?= (float)$totalMasuk; ?>, <?= (float)$totalKeluar; ?>],
            backgroundColor: ['#22c55e', '#ef4444']
        }]
    },
    options: {
        plugins: {
            legend: { display: false }
        }
    }
});

new Chart(document.getElementById('chartDonut'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($kategoriDonut, 'nama_kategori')); ?>,
        datasets: [{
            data: <?= json_encode(array_map('floatval', array_column($kategoriDonut, 'total'))); ?>,
            backgroundColor: ['#3b82f6','#ef4444','#8b5cf6','#f59e0b','#22c55e','#94a3b8']
        }]
    },
    options: {
        plugins: {
            legend: { position: 'right' }
        }
    }
});
</script>

</body>
</html>