<?php
session_start();
require_once '../config/db.php';

// Pastikan admin login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Ambil data produk + detail (bukan kategori)
$products = $conn->query("
    SELECT p.*, d.detail AS detail_name 
    FROM products p 
    LEFT JOIN details d ON p.detail_id = d.id 
    ORDER BY p.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Toko Rusman</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="topbar">
        <div class="logo">Admin - Toko Rusman</div>
        <a href="../index.php" class="btn">Kembali</a>
    </div>

    <div class="container">
        <h2>Kelola Produk</h2>
        <a href="add_product.php" class="btn">Tambah Produk</a>

        <div class="prod-grid">
            <?php foreach ($products as $product): ?>
                <div class="prod-card">
                    <div class="img-wrap">
                        <img src="../assets/images/<?= $product['gambar'] ?: 'default.jpg' ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                    <div class="prod-body">
                        <h4><?= htmlspecialchars($product['name']) ?></h4>
                        <p class="price">Rp <?= number_format($product['harga'], 3, ',', '.') ?></p>
                        <p><strong>Detail:</strong> <?= htmlspecialchars($product['detail_name'] ?? '-') ?></p>
                        <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn">Edit</a>
                        <a href="delete_product.php?id=<?= $product['id'] ?>" 
                           class="btn" 
                           style="background: #900;" 
                           onclick="return confirm('Hapus produk ini?')">Hapus</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
