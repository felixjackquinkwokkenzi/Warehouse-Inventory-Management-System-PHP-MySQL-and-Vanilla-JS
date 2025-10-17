<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../halamanLoginFixed/index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT id, item_name, category, stock FROM inventory WHERE user_id = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['user_id' => $user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql_sales = "SELECT p.date, i.item_name, i.category, p.quantity, p.status 
              FROM penjualan p
              JOIN inventory i ON p.item_id = i.id
              WHERE p.user_id = :user_id
              ORDER BY p.date DESC";
$stmt_sales = $pdo->prepare($sql_sales);
$stmt_sales->execute(['user_id' => $user_id]);
$salesHistory = $stmt_sales->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout & Penjualan - Gudang Kelompok 1</title>
    <link rel="stylesheet" href="Assets/style.css">
    <link rel="stylesheet" href="../global-style.css">
</head>

<body>
    <header class="header">
        <div class="container">
            <h1>Gudang Kelompok 1</h1>
            <nav>
                <ul>
                    <li><a href="../halamanHomepageFixed/index.php">Home</a></li>
                    <li><a href="../halamanInventoryFixed/index.php">Inventory</a></li>
                    <li><a href="../halamanHomepageFixed/index.php#laporan-analisis">Laporan dan Analisis</a></li>
                    <li><a href="../halamanHomepageFixed/index.php#barcode-qr">Barcode dan QR Code</a></li>
                    <li><a href="../halamanHomepageFixed/index.php#pembelian">Pembelian</a></li>
                    <li><a href="../halamanHomepageFixed/index.php#checkout">Checkout & Penjualan</a></li>
                    <li><a href="../halamanLoginFixed/index.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="checkout-penjualan">
        <div class="container">
            <h2>Checkout & Penjualan</h2>
            <p>Catat barang yang keluar dari gudang melalui fitur checkout dan pantau penjualan yang sudah dilakukan.</p>
            <div class="checkout-form">
                <h3>Form Checkout Barang</h3>
                <form id="checkoutForm" action="proses_checkout.php" method="POST">
                    <label for="namaBarang">Nama Barang:</label>
                    <select name="namaBarang" id="namaBarang" required>
                        <option value="" disabled selected>Pilih Barang</option>
                        <?php foreach ($items as $item): ?>
                            <option value="<?= $item['id'] ?>" data-category="<?= htmlspecialchars($item['category']) ?>" data-stock="<?= $item['stock'] ?>">
                                <?= htmlspecialchars($item['item_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="kategori">Kategori:</label>
                    <input type="text" name="kategori" id="kategori" readonly required>

                    <label for="jumlah">Jumlah:</label>
                    <input type="number" name="jumlah" id="jumlah" min="1" placeholder="Masukkan jumlah" required>

                    <label for="tanggal">Tanggal Penjualan:</label>
                    <input type="date" name="tanggal" id="tanggal" required>

                    <button type="submit" class="cta-button">Proses Checkout</button>
                </form>
            </div>
            <div class="table-container">
                <h3>Histori Penjualan</h3>
                <table class="sales-history-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($salesHistory as $sale): ?>
                            <tr>
                                <td><?= htmlspecialchars($sale['date']) ?></td>
                                <td><?= htmlspecialchars($sale['item_name']) ?></td>
                                <td><?= htmlspecialchars($sale['category']) ?></td>
                                <td><?= htmlspecialchars($sale['quantity']) ?></td>
                                <td><?= htmlspecialchars($sale['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Gudang Kelompok 1. All rights reserved.</p>
        </div>
    </footer>

    <script src="Assets/script.js"></script>
</body>

</html>
