<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../halamanLoginFixed/index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT id, item_name FROM inventory WHERE user_id = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['user_id' => $user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode dan QR Code - Gudang Kelompok 1</title>
    <link rel="stylesheet" href="Assets/style.css">
    <link rel="stylesheet" href="../global-style.css">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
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
    <div class="main-content">
        <section class="barcode-qr-code">
            <div class="container">
                <h2>Barcode dan QR Code</h2>
                <p>Gunakan fitur ini untuk memindai atau mencetak barcode dan QR Code untuk setiap item di inventory.</p>
                <div class="barcode-qr-form">
                    <h3>Generate Barcode & QR Code</h3>
                    <form id="barcodeQRForm">
                        <div class="form-group">
                            <label for="itemID">Nama Barang:</label>
                            <select id="itemID" required>
                                <option value="" disabled selected>Pilih Barang</option>
                                <?php
                                foreach ($items as $item) {
                                    echo "<option value='" . $item['id'] . "'>" . htmlspecialchars($item['item_name']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="cta-button">Generate</button>
                    </form>
                </div>
                <div class="output-section">
                    <div class="barcode-output">
                        <h3>Barcode</h3>
                        <svg id="barcode"></svg>
                    </div>
                    <div class="qrcode-output">
                        <h3>QR Code</h3>
                        <div id="qrcode"></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <footer>
        <div class="container">
            <p>&copy; 2024 Gudang Kelompok 1. All rights reserved.</p>
        </div>
    </footer>

    <script src="Assets/script.js"></script>
</body>

</html>
