<?php
include 'config/db.php';

function rupiah($angka){
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

$kategori = $conn->query("SELECT * FROM kategori ORDER BY tipe ASC, nama_kategori ASC");
$transaksi = $conn->query("
    SELECT t.*, k.nama_kategori
    FROM transaksi t
    JOIN kategori k ON t.kategori_id = k.id
    ORDER BY t.tanggal DESC, t.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - KeuanganKu</title>
    <link rel="stylesheet" href="assets/style.css">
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
            <a href="transaksi.php" class="active">Transaksi</a>
            <a href="kategori.php">Kategori</a>
            <a href="laporan.php">Laporan</a>
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Transaksi</h1>
                <p>Kelola semua pemasukan dan pengeluaran Anda.</p>
            </div>
        </div>

        <div class="grid-2">
            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Tambah Transaksi</h2>
                        <div class="subtext">Catat transaksi baru.</div>
                    </div>
                </div>

                <form action="proses/tambah_transaksi.php" method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tipe Transaksi</label>
                            <select name="tipe" required>
                                <option value="">Pilih tipe</option>
                                <option value="Pemasukan">Pemasukan</option>
                                <option value="Pengeluaran">Pengeluaran</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori_id" required>
                                <option value="">Pilih kategori</option>
                                <?php while($k = $kategori->fetch_assoc()): ?>
                                    <option value="<?= $k['id']; ?>">
                                        <?= htmlspecialchars($k['nama_kategori']); ?> (<?= htmlspecialchars($k['tipe']); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" required>
                        </div>

                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" name="jumlah" min="1" step="0.01" placeholder="Masukkan jumlah" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" minlength="3" maxlength="150" placeholder="Contoh: Belanja bulanan" required>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="reset" class="btn btn-light">Reset</button>
                    </div>
                </form>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Daftar Transaksi</h2>
                        <div class="subtext">Semua data transaksi tersimpan di sini.</div>
                    </div>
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
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $transaksi->fetch_assoc()): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                                <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                                <td>
                                    <?php if($row['tipe'] === 'Pemasukan'): ?>
                                        <span class="badge badge-green">Pemasukan</span>
                                    <?php else: ?>
                                        <span class="badge badge-red">Pengeluaran</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= rupiah($row['jumlah']); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="edit_transaksi.php?id=<?= $row['id']; ?>" class="btn btn-light">Edit</a>
                                        <a href="proses/hapus_transaksi.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus transaksi ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>

</body>
</html>
