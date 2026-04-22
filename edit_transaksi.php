<?php
include 'config/db.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die('ID transaksi tidak valid.');
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM transaksi WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$transaksi = $result->fetch_assoc();

if (!$transaksi) {
    die('Data transaksi tidak ditemukan.');
}

$kategori = $conn->query("SELECT * FROM kategori ORDER BY tipe ASC, nama_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - KeuanganKu</title>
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
                <h1>Edit Transaksi</h1>
                <p>Perbarui data transaksi yang sudah ada.</p>
            </div>
        </div>

        <section class="panel">
            <form action="proses/update_transaksi.php" method="POST">
                <input type="hidden" name="id" value="<?= $transaksi['id']; ?>">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Tipe Transaksi</label>
                        <select name="tipe" required>
                            <option value="Pemasukan" <?= $transaksi['tipe'] === 'Pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
                            <option value="Pengeluaran" <?= $transaksi['tipe'] === 'Pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori_id" required>
                            <?php while($k = $kategori->fetch_assoc()): ?>
                                <option value="<?= $k['id']; ?>" <?= $transaksi['kategori_id'] == $k['id'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($k['nama_kategori']); ?> (<?= htmlspecialchars($k['tipe']); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="<?= htmlspecialchars($transaksi['tanggal']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" min="1" step="0.01" value="<?= htmlspecialchars($transaksi['jumlah']); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" minlength="3" maxlength="150" value="<?= htmlspecialchars($transaksi['keterangan']); ?>" required>
                </div>
                <div class="actions">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="transaksi.php" class="btn btn-light">Batal</a>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
