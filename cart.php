<?php
session_start();

// SAFE GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;

if($id <= 0) die("Invalid product");

// CREATE CART
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// ADD ITEM
if(isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id] += $qty;
} else {
    $_SESSION['cart'][$id] = $qty;
}

// REDIRECT
header("Location: view_cart.php");
exit;
?>