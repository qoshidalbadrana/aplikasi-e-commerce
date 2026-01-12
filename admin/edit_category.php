<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $icon = $_FILES['icon']['name'];

    if (empty($name)) {
        $error = "Nama kategori wajib diisi!";
    } else {
        if ($icon) {
            $target = '../assets/icons/' . basename($icon);
            move_uploaded_file($_FILES['icon']['tmp_name'], $target);
        } else {
            $icon = $category['icon'];
        }
        $stmt = $conn->prepare("UPDATE categories SET name = ?, icon = ? WHERE id = ?");
        $stmt->execute([$name, $icon, $id]);
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Warung Sembako</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container auth">
        <h2>Edit Kategori</h2>
        <?php if ($error): ?>
            <div class="errors"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Nama Kategori" value="<?= htmlspecialchars($category['name']) ?>" required>
            <input type="file" name="icon" accept="image/*">
            <p>Ikon saat ini: <?= $category['icon'] ?: 'Tidak ada' ?></p>
            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>