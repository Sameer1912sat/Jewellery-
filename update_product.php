<?php
session_start();
include 'backend/db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];

// CHECK IMAGE UPLOAD
if(!empty($_FILES['image']['name'])){

    $target_dir = "uploads/";
    $image_name = time() . "_" . $_FILES["image"]["name"];
    $target_file = $target_dir . $image_name;

    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

    // UPDATE WITH IMAGE
    pg_query_params($conn,
    "UPDATE products SET name=$1, price=$2, image=$3 WHERE id=$4",
    [$name,$price,$target_file,$id]);

} else {

    // UPDATE WITHOUT IMAGE
    pg_query_params($conn,
    "UPDATE products SET name=$1, price=$2 WHERE id=$3",
    [$name,$price,$id]);
}

header("Location: products.php");
?>