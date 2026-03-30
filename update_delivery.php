<?php
session_start();
include 'backend/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login_user.html");
    exit;
}

$order_id = $_GET['id'];
$action   = $_GET['action'];

$user_id  = $_SESSION['user'];
$role     = $_SESSION['role'];

/* ACTION */
if($action == "approve"){
    $status = "Approved";
}
elseif($action == "reject"){
    $status = "Rejected";
}
else{
    die("Invalid Action");
}

/* ADMIN */
if($role == "admin"){
    pg_query_params($conn,
        "UPDATE orders SET status=$1 WHERE id=$2",
        array($status, $order_id)
    );

    header("Location: admin_orders.php?msg=updated");
    exit;
}

/* SHOPKEEPER */
if($role == "shopkeeper"){

    $check = pg_query_params($conn,
        "SELECT o.id 
         FROM orders o
         JOIN products p ON o.product_id = p.id
         WHERE o.id=$1 AND p.shop_id=$2",
        array($order_id, $user_id)
    );

    if(pg_num_rows($check) > 0){

        pg_query_params($conn,
            "UPDATE orders SET status=$1 WHERE id=$2",
            array($status, $order_id)
        );

        /* ✅ IMPORTANT FIX */
        header("Location: shop_orders.php?msg=updated");
        exit;

    } else {
        echo "Not allowed";
    }
}
?>