<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../halamanLoginFixed/index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['add_item'])) {
    $item_name = strtolower($_POST['item_name']);
    $category = strtolower($_POST['category']);
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM inventory WHERE item_name = :item_name AND category = :category AND user_id = :user_id");
    $stmt->execute(['item_name' => $item_name, 'category' => $category, 'user_id' => $user_id]);
    if ($stmt->fetchColumn() > 0) {
        alertRedirect("Item dengan nama dan kategori yang sama sudah ada!", "index.php");
    } else {
        $stmt = $pdo->prepare("INSERT INTO inventory (item_name, category, stock, price, user_id) VALUES (:item_name, :category, :stock, :price, :user_id)");
        executeQuery($stmt, ['item_name' => $item_name, 'category' => $category, 'stock' => $stock, 'price' => $price, 'user_id' => $user_id], "Item berhasil ditambahkan!");
    }
}

if (isset($_POST['edit_item'])) {
    $id = $_POST['id'];
    $item_name = strtolower($_POST['item_name']);
    $category = strtolower($_POST['category']);
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM inventory WHERE item_name = :item_name AND category = :category AND id != :id AND user_id = :user_id");
    $stmt->execute(['item_name' => $item_name, 'category' => $category, 'id' => $id, 'user_id' => $user_id]);
    if ($stmt->fetchColumn() > 0) {
        alertRedirect("Item dengan nama dan kategori yang sama sudah ada!", "index.php");
    } else {
        $stmt = $pdo->prepare("UPDATE inventory SET item_name = :item_name, category = :category, stock = :stock, price = :price WHERE id = :id AND user_id = :user_id");
        executeQuery($stmt, ['item_name' => $item_name, 'category' => $category, 'stock' => $stock, 'price' => $price, 'id' => $id, 'user_id' => $user_id], "Item berhasil diperbarui!");
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM inventory WHERE id = :id AND user_id = :user_id");
    executeQuery($stmt, ['id' => $_GET['delete'], 'user_id' => $user_id], "Item berhasil dihapus!");
}

$searchKeyword = $_GET['search'] ?? '';
$sql = $searchKeyword !== '' 
    ? "SELECT * FROM inventory WHERE user_id = :user_id AND item_name LIKE :search" 
    : "SELECT * FROM inventory WHERE user_id = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->execute($searchKeyword !== '' ? ['user_id' => $user_id, 'search' => "%$searchKeyword%"] : ['user_id' => $user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT DISTINCT category FROM inventory WHERE user_id = :user_id");
$stmt->execute(['user_id' => $user_id]);
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

function alertRedirect($message, $redirect) {
    echo "<script>alert('$message'); window.location.href='$redirect';</script>";
    exit();
}

function executeQuery($stmt, $params, $successMessage) {
    if ($stmt->execute($params)) {
        alertRedirect($successMessage, "index.php");
    } else {
        $error = $stmt->errorInfo()[2];
        alertRedirect("Error: $error", "index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - Gudang Kelompok 1</title>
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
                    <li><a href="index.php">Inventory</a></li>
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
        <section class="inventory">
            <div class="container">
                <h2>Inventory List</h2>
                <div class="search-bar">
                    <input type="text" id="search" placeholder="Search for items..." onkeyup="filterItems()">
                </div>
                <div class="filters">
                    <select id="category-filter" onchange="filterCategory()">
                        <option value="all">All Categories</option>
                        <?php
                        foreach ($categories as $cat) {
                            echo "<option value='" . htmlspecialchars($cat) . "'>" . htmlspecialchars($cat) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="add-item">
                    <button class="cta-button" onclick="showAddItemModal()">Add New Item</button>
                </div>
                <table class="inventory-table">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="inventory-list">
                        <?php
                        if (!empty($items)) {
                            foreach ($items as $row) {
                                echo "<tr>
                                    <td>" . htmlspecialchars($row['item_name']) . "</td>
                                    <td>" . htmlspecialchars($row['category']) . "</td>
                                    <td>" . htmlspecialchars($row['stock']) . "</td>
                                    <td>" . 'Rp ' . number_format($row['price'], 0, ',', '.') . "</td>
                                    <td>
                                        <a href='#' onclick=\"showEditItemModal('" . htmlspecialchars($row['id']) . "', '" . htmlspecialchars($row['item_name']) . "', '" . htmlspecialchars($row['category']) . "', '" . htmlspecialchars($row['stock']) . "', '" . htmlspecialchars($row['price']) . "')\" class='edit-btn'>Edit</a>
                                        <a href='index.php?delete=" . htmlspecialchars($row['id']) . "' class='delete-btn'>Delete</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr id='no-items-row'><td colspan='5'>No items found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </section>
    </div>

    <div id="addItemModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddItemModal()">&times;</span>
            <h2>Tambah Item Baru</h2>
            <form id="addItemForm" method="POST" action="index.php">
                <label for="item_name">Item Name:</label>
                <input type="text" id="item_name" name="item_name" required>
                <label for="category">Category:</label>
                <input type="text" id="category" name="category" required>
                <label for="stock">Stock:</label>
                <input type="number" id="stock" name="stock" required>
                <label for="price">Price:</label>
                <input type="number" id="price" name="price" step="0.01" required>
                <button type="submit" name="add_item">Add Item</button>
            </form>
        </div>
    </div>

    <div id="editItemModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditItemModal()">&times;</span>
            <h2>Edit Item</h2>
            <form id="editItemForm" method="POST" action="index.php">
                <input type="hidden" id="edit_id" name="id">
                <label for="edit_item_name">Item Name:</label>
                <input type="text" id="edit_item_name" name="item_name" required>
                <label for="edit_category">Category:</label>
                <input type="text" id="edit_category" name="category" required>
                <label for="edit_stock">Stock:</label>
                <input type="number" id="edit_stock" name="stock" required>
                <label for="edit_price">Price:</label>
                <input type="number" id="edit_price" name="price" step="0.01" required>
                <button type="submit" name="edit_item">Update Item</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Gudang Kelompok 1. All rights reserved.</p>
        </div>
    </footer>

    <script src="Assets/script.js"></script>
</body>

</html>

<?php
$pdo = null;
?>
