<?php
session_start();
include 'backend/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'shopkeeper'){
    header("Location: login_shop.html");
    exit;
}

$shop_id = $_SESSION['user'];

// STATS
$products = pg_fetch_result(pg_query_params($conn,
"SELECT COUNT(*) FROM products WHERE shop_id=$1", array($shop_id)),0);

$orders = pg_fetch_result(pg_query_params($conn,
"SELECT COUNT(*) FROM orders o 
JOIN products p ON o.product_id=p.id 
WHERE p.shop_id=$1", array($shop_id)),0);

$sales = pg_fetch_result(pg_query_params($conn,
"SELECT COALESCE(SUM(total),0) FROM orders o 
JOIN products p ON o.product_id=p.id 
WHERE p.shop_id=$1", array($shop_id)),0);
?>

<!DOCTYPE html>
<html>
<head>
<title>Shop Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>

.dashboard{
    padding:40px;
}

/* GRID */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
}

/* CARD */
.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
    transition:0.3s;
    text-align:center;
}

.card:hover{
    transform:translateY(-8px);
}

/* COLORS */
.products{ border-left:5px solid #9b59b6; }
.orders{ border-left:5px solid #e67e22; }
.sales{ border-left:5px solid #2ecc71; }

/* ACTIONS */
.actions{
    margin-top:30px;
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.btn{
    padding:12px 20px;
    border:none;
    border-radius:6px;
    color:white;
    cursor:pointer;
}

.btn1{ background:#3498db; }
.btn2{ background:#e67e22; }
.btn3{ background:#2ecc71; }

</style>
</head>

<body>

<header>
<div class="logo">🏪 Shop Panel</div>

<nav>
<a href="shop_dashboard.php">Dashboard</a>
<a href="add_product.html">Add Product</a>
<a href="shop_orders.php">Orders</a>
<a href="logout.php">Logout</a>
</nav>
</header>

<div class="dashboard">

<h2>📊 Shop Overview</h2>

<div class="stats">

<div class="card products">
<h3>Products</h3>
<h1><?php echo $products; ?></h1>
</div>

<div class="card orders">
<h3>Orders</h3>
<h1><?php echo $orders; ?></h1>
</div>

<div class="card sales">
<h3>Sales</h3>
<h1>₹<?php echo $sales; ?></h1>
</div>

</div>

<div class="actions">

<a href="add_product.html">
<button class="btn btn1">➕ Add Product</button>
</a>

<a href="products.php">
<button class="btn btn2">📦 View Products</button>
</a>

<a href="shop_orders.php">
<button class="btn btn3">🧾 Manage Orders</button>
</a>

</div>

</div>

</body>
</html>