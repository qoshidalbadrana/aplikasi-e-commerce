<?php
session_start();

if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Jika ada parameter "all", hapus semua jumlah sekaligus
    if (isset($_GET['all']) && $_GET['all'] == 1) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        // Kurangi satu item
        if (isset($_SESSION['cart'][$product_id])) {
            if ($_SESSION['cart'][$product_id] > 1) {
                $_SESSION['cart'][$product_id]--;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
    }
}

header('Location: cart.php');
exit;
