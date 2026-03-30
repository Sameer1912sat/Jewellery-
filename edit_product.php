<?php
session_start();
include 'backend/db.php';

$id = $_GET['id'];

$res = pg_query_params($conn,"SELECT * FROM products WHERE id=$1",[$id]);
$product = pg_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Edit Product</h2>

<form action="update_product.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $product['id']; ?>">

<label>Name</label>
<input type="text" name="name" value="<?php echo $product['name']; ?>" required>

<label>Price</label>
<input type="number" name="price" value="<?php echo $product['price']; ?>" required>

<label>Current Image</label><br>
<img src="<?php echo $product['image']; ?>" width="100"><br><br>

<label>Replace Image</label>
<input type="file" name="image">

<br><br>

<button type="submit">Update Product</button>

</form>

</body>
</html>