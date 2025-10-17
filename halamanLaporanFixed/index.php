<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../halamanLoginFixed/index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql_inventory = "SELECT id, item_name, category, stock FROM inventory WHERE user_id = :user_id";
$stmt_inventory = $pdo->prepare($sql_inventory);
$stmt_inventory->execute(['user_id' => $user_id]);
$items = $stmt_inventory->fetchAll(PDO::FETCH_ASSOC);

$sql_sales = "SELECT item_id, SUM(quantity) AS total_penjualan 
              FROM penjualan 
              WHERE user_id = :user_id 
              GROUP BY item_id";
$stmt_sales = $pdo->prepare($sql_sales);
$stmt_sales->execute(['user_id' => $user_id]);
$sales = $stmt_sales->fetchAll(PDO::FETCH_ASSOC);

$total_penjualan = [];
foreach ($sales as $sale) {
    $total_penjualan[$sale['item_id']] = $sale['total_penjualan'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan dan Analisis - Gudang Kelompok 1</title>
    <link rel="stylesheet" href="Assets/style.css">
    <link rel="stylesheet" href="../global-style.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.21/jspdf.plugin.autotable.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
</head>

<body>

    <header class="header">
        <div class="container">
            <h1>Gudang Kelompok 1</h1>
            <nav>
                <ul>
                    <li><a href="../halamanHomepageFixed/index.php">Home</a></li>
                    <li><a href="../halamanInventoryFixed/index.php">Inventory</a></li>
                    <li><a href="#laporan-analisis">Laporan dan Analisis</a></li>
                    <li><a href="../halamanHomepageFixed/index.php#barcode-qr">Barcode dan QR Code</a></li>
                    <li><a href="../halamanHomepageFixed/index.php#pembelian">Pembelian</a></li>
                    <li><a href="../halamanHomepageFixed/index.php#checkout">Checkout & Penjualan</a></li>
                    <li><a href="../halamanLoginFixed/index.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="main-content">
        <section class="laporan-analisis">
            <div class="container">
                <h2>Laporan dan Analisis</h2>
                <p>Informasi detail mengenai stok, penjualan, dan perputaran barang dapat ditemukan di sini. Anda dapat
                    mengunduh laporan dalam format PDF atau Excel.</p>

                <div class="table-container">
                    <h3>Stok dan Penjualan</h3>
                    <table id="laporanTable" class="laporan-table">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Penjualan</th>
                                <th>Perputaran Barang (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <?php
                                $item_id = $item['id'];
                                $penjualan = $total_penjualan[$item_id] ?? 0;
                                $stok = $item['stock'];
                                $perputaran = ($stok + $penjualan) > 0 ? ($penjualan / ($stok + $penjualan)) * 100 : 0;
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['item_name']) ?></td>
                                    <td><?= htmlspecialchars($item['category']) ?></td>
                                    <td><?= htmlspecialchars($stok) ?></td>
                                    <td><?= htmlspecialchars($penjualan) ?></td>
                                    <td><?= round($perputaran, 2) ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="download-options">
                    <button id="downloadPDF" class="cta-button">Download PDF</button>
                    <button id="downloadExcel" class="cta-button">Download Excel</button>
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
