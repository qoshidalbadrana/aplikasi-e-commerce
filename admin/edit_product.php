<?php
session_start();
require_once '../config/db.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Ambil produk berdasarkan ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $harga = $_POST['harga'];
    $detail_text = trim($_POST['detail']); // Input teks detail
    $gambar = $_FILES['gambar']['name'];

    if (empty($name) || empty($harga) || empty($detail_text)) {
        $error = "Semua field wajib diisi!";
    } else {
        // Cari detail_id dari teks detail
        $stmt = $conn->prepare("SELECT id FROM details WHERE detail = ?");
        $stmt->execute([$detail_text]);
        $detail = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($detail) {
            $detail_id = $detail['id'];
        } else {
            // Jika belum ada, tambahkan detail baru
            $stmt = $conn->prepare("INSERT INTO details (detail) VALUES (?)");
            $stmt->execute([$detail_text]);
            $detail_id = $conn->lastInsertId();
        }

        // Proses upload gambar
        if ($gambar) {
            $target = '../assets/images/' . basename($gambar);
            move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        } else {
            $gambar = $product['gambar'];
        }

        // Update produk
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
            <input type="text" name="name" placeholder="Nama Produk" value="<?= htmlspecialchars($product['name']) ?>" required>
            <input type="number" name="harga" placeholder="Harga" step="0.01" value="<?= $product['harga'] ?>" required>

            <!-- Ubah dari select ke input teks -->
            <input type="text" name="detail" placeholder="Detail Produk" 
                   value="<?php
                       $stmt = $conn->prepare('SELECT detail FROM details WHERE id = ?');
                       $stmt->execute([$product['detail_id']]);
                       $d = $stmt->fetch(PDO::FETCH_ASSOC);
                       echo htmlspecialchars($d['detail'] ?? '');
                   ?>" required>

            <input type="file" name="gambar" accept="image/*">
            <p>Gambar saat ini: <?= htmlspecialchars($product['gambar'] ?: 'Tidak ada') ?></p>
            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
