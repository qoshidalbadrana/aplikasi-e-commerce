<?php
session_start();

if (!isset($_GET['product_id']) || !isset($_GET['action'])) {
    header('Location: cart.php');
    exit;
}

$product_id = $_GET['product_id'];
$action = $_GET['action'];

switch ($action) {
    case 'add':
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
        break;

    case 'subtract':
        if (isset($_SESSION['cart'][$product_id])) {
            if ($_SESSION['cart'][$product_id] > 1) {
                $_SESSION['cart'][$product_id]--;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
        break;

    case 'remove':
        unset($_SESSION['cart'][$product_id]);
        break;
}

header('Location: cart.php');
exit;
