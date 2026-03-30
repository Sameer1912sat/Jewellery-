<?php
include 'db.php';

$name = $_POST['name'];
$price = $_POST['price'];

$images = $_FILES['images'];

for($i = 0; $i < count($images['name']); $i++){

    $image_name = time() . "_" . $images['name'][$i];
    $tmp_name = $images['tmp_name'][$i];

    $folder = "../images/" . $image_name;

    // move file
    move_uploaded_file($tmp_name, $folder);

    // store path (IMPORTANT)
    $db_path = "images/" . $image_name;

    pg_query_params($conn,
        "INSERT INTO products(name, price, image) VALUES($1,$2,$3)",
        array($name, $price, $db_path)
    );
}

echo "<script>alert('Product Added Successfully');window.location='../shop_dashboard.php';</script>";
?>