<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$cartItems = [];
$total = 0;

if (!empty($cart)) {
    $ids = implode(',', array_fill(0, count($cart), '?'));
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($ids)");
    $stmt->execute(array_keys($cart));
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cartItems as $item) {
        $total += $item['harga'] * $cart[$item['id']];
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Warung Sembako</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="topbar">
        <div class="logo">Toko Rusman</div>
        <a href="index.php" class="btn">Kembali</a>
    </div>
    <div class="container">
        <h2>Keranjang Belanja</h2>

        <?php if (empty($cartItems)): ?>
            <p>Keranjang kosong.</p>
        <?php else: ?>
            <div class="prod-grid">
                <?php foreach ($cartItems as $item): ?>
                    <div class="prod-card">
                        <div class="img-wrap">
                            <img src="assets/images/<?= $item['gambar'] ?: 'default.jpg' ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                        </div>
                        <div class="prod-body">
                            <h4><?= htmlspecialchars($item['name']) ?></h4>
                            <p class="price">Rp <?= number_format($item['harga'], 3) ?> x <?= $cart[$item['id']] ?></p>

                            <div style="display: flex; gap: 5px;">
                                <a href="update_cart.php?action=add&product_id=<?= $item['id'] ?>" class="btn" style="background: #27ae60;">Tambah</a>
                                <a href="update_cart.php?action=subtract&product_id=<?= $item['id'] ?>" class="btn" style="background: #f39c12;">Kurangi</a>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <h3>Total: Rp <?= number_format($total, 3) ?></h3>

            <?php
            $nomor_wa = '6285286780131';
            $pesan = "Halo, saya ingin melakukan pembayaran dengan total Rp " . number_format($total, 3);
            $link_wa = "https://wa.me/6285286780131" . urlencode($pesan);
            ?>
            <a href="<?= $link_wa ?>" target="_blank" class="btn" style="background: #25D366; color: white; display: inline-block; margin-top: 10px;">
                <i class="fab fa-whatsapp"></i> Bayar via WhatsApp
            </a>
        <?php endif; ?>
    </div>
</body>

</html>