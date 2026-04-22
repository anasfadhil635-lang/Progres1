<?php
include 'config/db.php';

function rupiah($angka){
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

$totalMasuk = $conn->query("SELECT COALESCE(SUM(jumlah),0) AS total FROM transaksi WHERE tipe='Pemasukan'")->fetch_assoc()['total'];
$totalKeluar = $conn->query("SELECT COALESCE(SUM(jumlah),0) AS total FROM transaksi WHERE tipe='Pengeluaran'")->fetch_assoc()['total'];
$saldo = $totalMasuk - $totalKeluar;
$totalTransaksi = $conn->query("SELECT COUNT(*) AS total FROM transaksi")->fetch_assoc()['total'];

$transaksiTerbaru = $conn->query("
    SELECT t.*, k.nama_kategori
    FROM transaksi t
    JOIN kategori k ON t.kategori_id = k.id
    ORDER BY t.tanggal DESC, t.id DESC
    LIMIT 5
");

$kategoriChart = $conn->query("
    SELECT k.nama_kategori, COALESCE(SUM(t.jumlah),0) AS total
    FROM transaksi t
    JOIN kategori k ON t.kategori_id = k.id
    WHERE t.tipe='Pengeluaran'
    GROUP BY k.id
    ORDER BY total DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

$bulanMap = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
$bulanLabels = [];
$bulanMasuk = [];
$bulanKeluar = [];

for($i=1; $i<=12; $i++){
    $bulanLabels[] = $bulanMap[$i];

    $m = $conn->query("SELECT COALESCE(SUM(jumlah),0) AS total FROM transaksi WHERE MONTH(tanggal)=$i AND tipe='Pemasukan'")->fetch_assoc()['total'];
    $k = $conn->query("SELECT COALESCE(SUM(jumlah),0) AS total FROM transaksi WHERE MONTH(tanggal)=$i AND tipe='Pengeluaran'")->fetch_assoc()['total'];

    $bulanMasuk[] = (float)$m;
    $bulanKeluar[] = (float)$k;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KeuanganKu</title>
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
            <a href="index.php" class="active">Dashboard</a>
            <a href="transaksi.php">Transaksi</a>
            <a href="kategori.php">Kategori</a>
            <a href="laporan.php">Laporan</a>
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang, Andi! Kelola keuanganmu dengan bijak.</p>
            </div>
            <a href="transaksi.php" class="btn btn-primary">+ Tambah Transaksi</a>
        </div>

        <div class="cards">
            <div class="card green">
                <h3>Saldo</h3>
                <div class="value"><?= rupiah($saldo); ?></div>
                <small>Total saldo Anda</small>
            </div>

            <div class="card blue">
                <h3>Pemasukan</h3>
                <div class="value"><?= rupiah($totalMasuk); ?></div>
                <small>Total pemasukan</small>
            </div>

            <div class="card red">
                <h3>Pengeluaran</h3>
                <div class="value"><?= rupiah($totalKeluar); ?></div>
                <small>Total pengeluaran</small>
            </div>

            <div class="card yellow">
                <h3>Transaksi</h3>
                <div class="value"><?= $totalTransaksi; ?></div>
                <small>Jumlah transaksi</small>
            </div>
        </div>

        <div class="grid-2">
            <section>
                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h3>Ringkasan Bulan Ini</h3>
                            <div class="subtext">Grafik pemasukan dan pengeluaran</div>
                        </div>
                    </div>
                    <canvas id="chartBulanan" height="115"></canvas>
                </div>

                <div class="grid-2" style="margin-top:18px;">
                    <div class="panel">
                        <div class="panel-header">
                            <h3>Transaksi Terakhir</h3>
                            <a href="transaksi.php" class="btn btn-light">Lihat Semua</a>
                        </div>

                        <div class="summary-list">
                            <?php while($row = $transaksiTerbaru->fetch_assoc()): ?>
                            <div class="summary-item">
                                <div class="icon-box">💰</div>
                                <div>
                                    <div class="item-title"><?= htmlspecialchars($row['keterangan']); ?></div>
                                    <div class="item-sub"><?= htmlspecialchars($row['nama_kategori']); ?> • <?= date('d M Y', strtotime($row['tanggal'])); ?></div>
                                </div>
                                <div class="<?= $row['tipe'] === 'Pemasukan' ? 'amount-plus' : 'amount-minus'; ?>">
                                    <?= $row['tipe'] === 'Pemasukan' ? '+' : '-'; ?><?= rupiah($row['jumlah']); ?>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel-header">
                            <h3>Kategori Pengeluaran Terbesar</h3>
                        </div>
                        <canvas id="chartKategori" height="220"></canvas>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Transaksi</h2>
                        <div class="subtext">Kelola semua pemasukan dan pengeluaran Anda.</div>
                    </div>
                    <a href="transaksi.php" class="btn btn-primary">+ Tambah Transaksi</a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Kategori</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $list = $conn->query("
                                SELECT t.*, k.nama_kategori
                                FROM transaksi t
                                JOIN kategori k ON t.kategori_id = k.id
                                ORDER BY t.tanggal DESC, t.id DESC
                                LIMIT 8
                            ");
                            while($t = $list->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= date('j M Y', strtotime($t['tanggal'])); ?></td>
                                <td><?= htmlspecialchars($t['keterangan']); ?></td>
                                <td><?= htmlspecialchars($t['nama_kategori']); ?></td>
                                <td>
                                    <?php if($t['tipe'] === 'Pemasukan'): ?>
                                        <span class="badge badge-green">Pemasukan</span>
                                    <?php else: ?>
                                        <span class="badge badge-red">Pengeluaran</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= rupiah($t['jumlah']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>

<script>
new Chart(document.getElementById('chartBulanan'), {
    type: 'line',
    data: {
        labels: <?= json_encode($bulanLabels); ?>,
        datasets: [
            {
                label: 'Pemasukan',
                data: <?= json_encode($bulanMasuk); ?>,
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34,197,94,.12)',
                tension: .35,
                fill: false
            },
            {
                label: 'Pengeluaran',
                data: <?= json_encode($bulanKeluar); ?>,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239,68,68,.12)',
                tension: .35,
                fill: false
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' }
        }
    }
});

new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($kategoriChart, 'nama_kategori')); ?>,
        datasets: [{
            data: <?= json_encode(array_map('floatval', array_column($kategoriChart, 'total'))); ?>,
            backgroundColor: ['#3b82f6','#ef4444','#8b5cf6','#f59e0b','#22c55e']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'right' }
        }
    }
});
</script>

</body>
</html>