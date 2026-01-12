<?php
session_start();
require_once 'config/db.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$role = $isLoggedIn ? $_SESSION['role'] : 'guest';

// Search & filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = "1=1";
$params = [];
if (!empty($search)) {
    $where .= " AND p.name LIKE ?";
    $params[] = "%$search%";
}

// Ambil data produk (tanpa kategori)
$query = "SELECT * FROM products p ORDER BY p.id DESC";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Rusman</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="topbar">
        <div class="logo">Toko Rusman</div>
        <div class="search">
            <form method="GET">
                <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>">
            </form>
        </div>
        <div>
            <a href="index.php" class="btn"><i class="fas fa-home"></i></a>
            <?php if ($isLoggedIn): ?>
                <a href="cart.php" class="btn"><i class="fas fa-shopping-cart"></i></a>
                <?php if ($role === 'admin'): ?>
                    <a href="admin/index.php" class="btn"><i class="fas fa-user-shield"></i></a>
                <?php endif; ?>
                <a href="logout.php" class="btn"><i class="fas fa-sign-out-alt"></i></a>
            <?php else: ?>
                <a href="login.php" class="btn"><i class="fas fa-sign-in-alt"></i></a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="banner">
            <div class="banner-left">
                <h1>Belanja Sembako Mudah & Cepat</h1>
            </div>
            <div class="banner-right">
                <img src="assets/images/icons/sembako.png" alt="Banner">
            </div>
        </div>

        <div>
            <h1>Daftar Produk</h1>
        </div>

        <div class="prod-grid">
            <?php foreach ($products as $product): ?>
                <div class="prod-card">
                    <div class="img-wrap">
                        <img src="assets/images/<?= $product['gambar'] ?: 'default.jpg' ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                    <div class="prod-body">
                        <h4><?= htmlspecialchars($product['name']) ?></h4>
                        <p class="price">Rp <?= number_format($product['harga'], 3, ',', '.') ?></p>
                        <?php if ($isLoggedIn): ?>
                            <a href="add_to_cart.php?product_id=<?= $product['id'] ?>" class="btn">Tambah ke Keranjang</a>
                        <?php endif; ?>
                        <a href="detail.php?id=<?= $product['id'] ?>" class="btn">Detail</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
