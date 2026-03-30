<?php
session_start();
include 'backend/db.php';

// LOGIN CHECK
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'user'){
    header("Location: login_user.html");
    exit;
}

$user_id = $_SESSION['user'];

// USER DATA
$user = pg_fetch_assoc(pg_query_params($conn,
"SELECT * FROM users WHERE id=$1", array($user_id)
));

// PRODUCTS
$result = pg_query($conn,"SELECT * FROM products");

// CART COUNT
$count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>

/* HEADER */
.dashboard-header{
    padding:25px;
    background:linear-gradient(135deg,#1abc9c,#16a085);
    color:white;
    text-align:center;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    padding:30px;
}

/* CARD */
.card{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
    transition:0.3s;
    text-align:center;
}

.card:hover{
    transform:translateY(-10px);
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:10px;
}

/* BUTTON */
.btn{
    margin-top:10px;
    padding:10px 15px;
    border:none;
    background:#1abc9c;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

.btn:hover{
    background:#16a085;
}

/* BADGE */
.cart-badge{
    background:red;
    color:white;
    padding:3px 8px;
    border-radius:50%;
}

</style>
</head>

<body>

<header>
<div class="logo">💎 Royal Jewellery</div>

<nav>
<a href="index.html">Home</a>
<a href="view_cart.php">Cart <span class="cart-badge"><?php echo $count; ?></span></a>
<a href="orders.php">Orders</a>
<a href="logout.php">Logout</a>
</nav>
</header>

<div class="dashboard-header">
<h2>Welcome, <?php echo $user['name']; ?> 👋</h2>
<p>Explore Premium Jewellery</p>
</div>

<div class="grid">

<?php while($row = pg_fetch_assoc($result)){ ?>

<div class="card">

<img src="<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p style="color:green;font-weight:bold;">₹<?php echo $row['price']; ?></p>

<form action="cart.php" method="GET">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="hidden" name="qty" value="1">
<button class="btn">Add to Cart</button>
</form>

</div>

<?php } ?>

</div>

</body>
</html>