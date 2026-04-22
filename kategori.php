<?php
include 'config/db.php';
$kategori = $conn->query("SELECT * FROM kategori ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori - KeuanganKu</title>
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
            <a href="transaksi.php">Transaksi</a>
            <a href="kategori.php" class="active">Kategori</a>
            <a href="laporan.php">Laporan</a>
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Kategori</h1>
                <p>Kelola kategori pemasukan dan pengeluaran.</p>
            </div>
        </div>

        <div class="grid-2">
            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Tambah Kategori</h2>
                        <div class="subtext">Tambahkan kategori baru.</div>
                    </div>
                </div>

                <form action="proses/tambah_kategori.php" method="POST">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama_kategori" minlength="3" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label>Tipe</label>
                        <select name="tipe" required>
                            <option value="">Pilih tipe</option>
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Warna Badge</label>
                        <select name="warna" required>
                            <option value="hijau">Hijau</option>
                            <option value="merah">Merah</option>
                            <option value="oranye">Oranye</option>
                            <option value="biru">Biru</option>
                            <option value="ungu">Ungu</option>
                            <option value="kuning">Kuning</option>
                            <option value="abu">Abu</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Kategori</button>
                </form>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Daftar Kategori</h2>
                        <div class="subtext">Kategori aktif di aplikasi.</div>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Tipe</th>
                                <th>Warna</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $kategori->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                                <td>
                                    <?php if($row['tipe'] === 'Pemasukan'): ?>
                                        <span class="badge badge-green">Pemasukan</span>
                                    <?php else: ?>
                                        <span class="badge badge-red">Pengeluaran</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['warna']); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="edit_kategori.php?id=<?= $row['id']; ?>" class="btn btn-light">Edit</a>
                                        <a href="proses/hapus_kategori.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</a>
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
