<?php
session_start();
include 'backend/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login_user.html");
    exit;
}

$user_id = $_SESSION['user'];

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "Cart is empty";
    exit;
}

foreach($_SESSION['cart'] as $product_id => $qty){

    // ✅ GET PRODUCT (IMPORTANT)
    $res = pg_query_params($conn,
        "SELECT * FROM products WHERE id=$1",
        array($product_id)
    );

    $product = pg_fetch_assoc($res);
    if(!$product) continue;

    $shop_id = $product['shop_id']; // 🔥 IMPORTANT FIX
    $total = $product['price'] * $qty;

    // ✅ INSERT ORDER WITH SHOP_ID
    pg_query_params($conn,
        "INSERT INTO orders(user_id, product_id, shop_id, quantity, total, order_date, status)
         VALUES($1,$2,$3,$4,$5,NOW(),'Pending')",
        array($user_id, $product_id, $shop_id, $qty, $total)
    );
}

// CLEAR CART
unset($_SESSION['cart']);

header("Location: orders.php");
exit;
?>