<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $harga = $_POST['harga'];
    $detail_text = trim($_POST['detail']);
    $gambar = $_FILES['gambar']['name'];


    if (empty($name) || empty($harga) || empty($detail_text)) {
        $error = "Semua field wajib diisi!";
    } else {
        // Cari detail_id
        $stmt = $conn->prepare("SELECT id FROM details WHERE detail = ?");
        $stmt->execute([$detail_text]);
        $detail = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($detail) {
            $detail_id = $detail['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO details (detail) VALUES (?)");
            $stmt->execute([$detail_text]);
            $detail_id = $conn->lastInsertId();
        }

        if ($gambar) {
            $target = '../assets/images/' . basename($gambar);
            move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        }

        $stmt = $conn->prepare("INSERT INTO products (name, harga, gambar, detail_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $harga, $gambar ?: null, $detail_id]);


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
    <title>Tambah Produk - Warung Sembako</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container auth">
        <h2>Tambah Produk</h2>
        <?php if ($error): ?>
            <div class="errors"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Nama Produk" required>
            <input type="number" name="harga" placeholder="Harga" step="0.01" required>

            <!-- Ubah dari dropdown ke input teks -->
            <input type="text" name="detail" placeholder="Detail Produk " required>

            <input type="file" name="gambar" accept="image/*">
            <button type="submit">Tambah</button>
        </form>
    </div>
</body>

</html>