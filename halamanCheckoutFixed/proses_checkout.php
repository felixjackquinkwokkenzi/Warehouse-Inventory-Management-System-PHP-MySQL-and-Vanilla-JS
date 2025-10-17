<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        header("Location: ../halamanLoginFixed/index.php");
        exit();
    }

    $item_id = $_POST['namaBarang'];
    $quantity = $_POST['jumlah'];
    $date = $_POST['tanggal'];
    $category = $_POST['kategori'];

    if ($quantity <= 0) {
        header("Location: index.php?error=Jumlah harus lebih dari nol");
        exit();
    }

    try {
        $sql = "SELECT stock FROM inventory WHERE id = :item_id AND user_id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['item_id' => $item_id, 'user_id' => $user_id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($item && $item['stock'] >= $quantity) {
            $new_stock = $item['stock'] - $quantity;
            $sql_update = "UPDATE inventory SET stock = :new_stock WHERE id = :item_id";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute(['new_stock' => $new_stock, 'item_id' => $item_id]);
            $sql_insert = "INSERT INTO penjualan (item_id, user_id, category, quantity, date, status) 
                           VALUES (:item_id, :user_id, :category, :quantity, :date, 'Selesai')";
            $stmt_insert = $pdo->prepare($sql_insert);
            $stmt_insert->execute([
                'item_id' => $item_id,
                'user_id' => $user_id,
                'category' => $category,
                'quantity' => $quantity,
                'date' => $date,
            ]);

            header("Location: index.php?success=1");
        } else {
            header("Location: index.php?error=Stok tidak cukup");
        }
    } catch (PDOException $e) {
        header("Location: index.php?error=Terjadi kesalahan: " . urlencode($e->getMessage()));
    }
    exit();
}
