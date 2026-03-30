<?php
session_start();
include 'backend/db.php';

if($_SESSION['role'] != 'shopkeeper'){
    exit("Unauthorized");
}

$id = $_GET['id'];

// OPTIONAL: delete image file
$res = pg_query_params($conn,"SELECT image FROM products WHERE id=$1",[$id]);
$p = pg_fetch_assoc($res);

if($p){
    $file = $p['image'];
    if(file_exists($file)){
        unlink($file);
    }
}

// DELETE FROM DB
pg_query_params($conn,"DELETE FROM products WHERE id=$1",[$id]);

header("Location: products.php");
?>