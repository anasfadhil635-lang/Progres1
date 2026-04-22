<?php
include 'config/db.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die('ID kategori tidak valid.');
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM kategori WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$kategori = $result->fetch_assoc();

if (!$kategori) {
    die('Data kategori tidak ditemukan.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - KeuanganKu</title>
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
                <h1>Edit Kategori</h1>
                <p>Perbarui kategori yang sudah ada.</p>
            </div>
        </div>

        <section class="panel">
            <form action="proses/update_kategori.php" method="POST">
                <input type="hidden" name="id" value="<?= $kategori['id']; ?>">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" minlength="3" maxlength="100" value="<?= htmlspecialchars($kategori['nama_kategori']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Tipe</label>
                    <select name="tipe" required>
                        <option value="Pemasukan" <?= $kategori['tipe'] === 'Pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
                        <option value="Pengeluaran" <?= $kategori['tipe'] === 'Pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Warna Badge</label>
                    <select name="warna" required>
                        <option value="hijau" <?= $kategori['warna'] === 'hijau' ? 'selected' : ''; ?>>Hijau</option>
                        <option value="merah" <?= $kategori['warna'] === 'merah' ? 'selected' : ''; ?>>Merah</option>
                        <option value="oranye" <?= $kategori['warna'] === 'oranye' ? 'selected' : ''; ?>>Oranye</option>
                        <option value="biru" <?= $kategori['warna'] === 'biru' ? 'selected' : ''; ?>>Biru</option>
                        <option value="ungu" <?= $kategori['warna'] === 'ungu' ? 'selected' : ''; ?>>Ungu</option>
                        <option value="kuning" <?= $kategori['warna'] === 'kuning' ? 'selected' : ''; ?>>Kuning</option>
                        <option value="abu" <?= $kategori['warna'] === 'abu' ? 'selected' : ''; ?>>Abu</option>
                    </select>
                </div>
                <div class="actions">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="kategori.php" class="btn btn-light">Batal</a>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
