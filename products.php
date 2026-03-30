<?php
session_start();
include 'backend/db.php';

$result = pg_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link rel="stylesheet" href="style.css">

<style>
.main-img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:10px;
}

.thumbs{
    display:flex;
    gap:5px;
    margin-top:5px;
}

.thumbs img{
    width:50px;
    height:50px;
    cursor:pointer;
    border-radius:5px;
    border:2px solid transparent;
}

.thumbs img:hover{
    border-color:#1abc9c;
}
</style>

</head>

<body>

<nav>
<a href="logout.php" class="logout-btn">Logout</a>
</nav>

<h2>💎 Jewellery Products</h2>

<div class="products">

<?php while($row = pg_fetch_assoc($result)){ ?>

<?php
// ✅ HANDLE MULTIPLE IMAGES
$img_array = [];

if(!empty($row['images'])){
    $imgs = trim($row['images'], "{}");
    $img_array = explode(",", $imgs);
}

// fallback if old single image exists
$main_img = !empty($img_array[0]) ? $img_array[0] : $row['image'];
?>

<div class="card">

<!-- MAIN IMAGE -->
<img src="<?php echo $main_img; ?>" class="main-img">

<!-- THUMBNAILS -->
<?php if(count($img_array) > 1){ ?>
<div class="thumbs">
<?php foreach($img_array as $img){ ?>
    <img src="<?php echo $img; ?>" onclick="changeImage(this)">
<?php } ?>
</div>
<?php } ?>

<h3><?php echo $row['name']; ?></h3>
<p>₹<?php echo $row['price']; ?></p>

<!-- ADD TO CART -->
<form action="cart.php" method="GET">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="number" name="qty" value="1" min="1">
<button>Add to Cart</button>
</form>

<?php if(isset($_SESSION['role']) && 
($_SESSION['role'] == "admin" || $_SESSION['role'] == "shopkeeper")){ ?>

<!-- EDIT BUTTON -->
<a href="edit_product.php?id=<?php echo $row['id']; ?>">
<button style="background:orange;">Edit</button>
</a>

<!-- DELETE BUTTON -->
<a href="delete_product.php?id=<?php echo $row['id']; ?>" 
onclick="return confirm('Delete this product?')">
<button style="background:red;">Delete</button>
</a>

<?php } ?>

</div>

<?php } ?>

</div>

<!-- IMAGE SWITCH SCRIPT -->
<script>
function changeImage(el){
    el.closest('.card').querySelector('.main-img').src = el.src;
}
</script>

</body>
</html>