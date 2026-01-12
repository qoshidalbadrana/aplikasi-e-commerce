<?php
session_start();
require_once './config/db.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: index.php');
    exit;
}

$details = $conn->query("SELECT * FROM details")->fetchAll(PDO::FETCH_ASSOC);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $harga = $_POST['harga'];
    $detail_id = $_POST['detail_id'];
    $gambar = $_FILES['gambar']['name'];

    if (empty($name) || empty($harga) || empty($detail_id)) {
        $error = "Semua field wajib diisi!";
    } else {
        if ($gambar) {
            $target = '../assets/images/' . basename($gambar);
            move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        } else {
            $gambar = $product['gambar'];
        }

        $stmt = $conn->prepare("UPDATE products SET name = ?, harga = ?, gambar = ?, detail_id = ? WHERE id = ?");
        $stmt->execute([$name, $harga, $gambar, $detail_id, $id]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Warung Sembako</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container auth">
        <h2>Edit Produk</h2>
        <?php if ($error): ?>
            <div class="errors"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" placeholder="Nama Produk" required>
            <input type="number" name="harga" value="<?= $product['harga'] ?>" placeholder="Harga" step="0.01" required>

            <select name="detail_id" required>
                <option value="">Pilih Detail Produk</option>
                <?php foreach ($details as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= $d['id'] == $product['detail_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['detail']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="file" name="gambar" accept="image/*">
            <p>Gambar saat ini: <?= $product['gambar'] ?: 'Tidak ada' ?></p>
            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
