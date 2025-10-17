<?php
session_start();
include '../koneksi.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();

    if (isset($_COOKIE['username'])) {
        setcookie('username', '', time() - 3600, '/');
    }

    header("Location: ../halamanLoginFixed/index.php");
    exit();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../halamanLoginFixed/index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$totalBarangQuery = "SELECT SUM(stock) AS total_stock FROM inventory WHERE user_id = :user_id";
$totalBarangStmt = $pdo->prepare($totalBarangQuery);
$totalBarangStmt->execute(['user_id' => $user_id]);
$totalBarang = $totalBarangStmt->fetchColumn() ?? 0;

$totalKategoriQuery = "SELECT COUNT(DISTINCT category) AS total_category FROM inventory WHERE user_id = :user_id";
$totalKategoriStmt = $pdo->prepare($totalKategoriQuery);
$totalKategoriStmt->execute(['user_id' => $user_id]);
$totalKategori = $totalKategoriStmt->fetchColumn() ?? 0;

$barangHabisQuery = "SELECT COUNT(*) AS out_of_stock FROM inventory WHERE stock = 0 AND user_id = :user_id";
$barangHabisStmt = $pdo->prepare($barangHabisQuery);
$barangHabisStmt->execute(['user_id' => $user_id]);
$barangHabis = $barangHabisStmt->fetchColumn() ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - Gudang Kelompok 1</title>
    <link rel="stylesheet" href="Assets/style.css">
    <link rel="stylesheet" href="../global-style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1>Gudang Kelompok 1</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="../halamanInventoryFixed/index.php">Inventory</a></li>
                    <li><a href="#laporan-analisis">Laporan dan Analisis</a></li>
                    <li><a href="#barcode-qr">Barcode dan QR Code</a></li>
                    <li><a href="#pembelian">Pembelian</a></li>
                    <li><a href="#checkout">Checkout & Penjualan</a></li>
                    <li><a href="index.php?action=logout">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <section class="hero">
        <div class="hero-content">
            <h2>Selamat Datang, <?= htmlspecialchars($username); ?>!</h2>
            <p>Mempermudah Anda untuk mengecek barang di gudang Anda.</p>
        </div>
    </section>
    <section class="search">
        <div class="container">
            <h3>Cari Barang</h3>
            <input type="text" id="searchInput" placeholder="Masukkan nama barang" class="search-bar">
            <button class="search-btn" onclick="redirectToInventory()">Cari</button>
        </div>
    </section>

    <script>
        function redirectToInventory() {
            const itemName = document.getElementById('searchInput').value;
            if (itemName.trim() !== '') {
                window.location.href = `../halamanInventoryFixed/index.php?search=${encodeURIComponent(itemName)}`;
            }
        }
    </script>
    <section class="inventory-stats">
        <div class="container">
            <h3>Statistik Inventaris Anda</h3>
            <div class="stats">
                <div class="stat-item">
                    <h4>Total Barang</h4>
                    <p><?= htmlspecialchars($totalBarang); ?></p>
                </div>
                <div class="stat-item">
                    <h4>Kategori Barang</h4>
                    <p><?= htmlspecialchars($totalKategori); ?></p>
                </div>
                <div class="stat-item">
                    <h4>Barang Habis</h4>
                    <p><?= htmlspecialchars($barangHabis); ?></p>
                </div>
            </div>
        </div>
    </section>
    <section id="laporan-analisis" class="laporan-analisis">
        <div class="container">
            <h2>Laporan dan Analisis</h2>
            <p>Informasi detail mengenai stok, penjualan, dan perputaran barang dapat ditemukan di sini. Anda dapat
                mengunduh laporan dalam format PDF atau Excel.</p>
            <a href="../halamanLaporanFixed/index.php"><button class="cta-button">Lihat Laporan</button></a>
        </div>
    </section>
    <section id="barcode-qr" class="barcode-qr">
        <div class="container">
            <h2>Barcode dan QR Code</h2>
            <p>Gunakan fitur ini untuk memindai atau mencetak barcode dan QR Code untuk setiap item di inventory.</p>
            <a href="../halamanBarcodeFixed/index.php"><button class="cta-button">Generate Barcode/QR Code</button></a>
        </div>
    </section>
    <section id="pembelian" class="pembelian">
        <div class="container">
            <h2>Fitur Pemesanan dan Pembelian</h2>
            <p>Melacak barang yang dipesan dan dikelola melalui sistem pembelian. Anda dapat melihat histori pembelian di sini.</p>
            <a href="../halamanPembelianFixed/index.html"><button class="cta-button">Lihat Histori Pembelian</button></a>
        </div>
    </section>
    <section id="checkout" class="checkout">
        <div class="container">
            <h2>Fitur Checkout & Penjualan</h2>
            <p>Catat barang yang keluar dari gudang melalui fitur checkout dan pantau penjualan yang sudah dilakukan.</p>
            <a href="../halamanCheckoutFixed/index.php"><button class="cta-button">Proses Checkout</button></a>
        </div>
    </section>
    <footer>
        <div class="container">
            <p>&copy; 2024 Gudang Kelompok 1. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
