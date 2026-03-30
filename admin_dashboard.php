<?php
session_start();
include 'backend/db.php';

// ADMIN CHECK
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login_user.html");
    exit;
}

// DATA
$users = pg_fetch_result(pg_query($conn,"SELECT COUNT(*) FROM users"),0);
$products = pg_fetch_result(pg_query($conn,"SELECT COUNT(*) FROM products"),0);
$orders = pg_fetch_result(pg_query($conn,"SELECT COUNT(*) FROM orders"),0);
$sales = pg_fetch_result(pg_query($conn,"SELECT COALESCE(SUM(total),0) FROM orders"),0);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>

/* ===== DASHBOARD ===== */

.dashboard{
    padding:40px;
}

/* CARDS GRID */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
}

/* CARD STYLE */
.stat-card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

.stat-card:hover{
    transform:translateY(-8px);
}

/* ICON STYLE */
.stat-card .icon{
    font-size:30px;
    position:absolute;
    top:15px;
    right:20px;
    opacity:0.2;
}

/* TEXT */
.stat-card h3{
    font-size:18px;
    color:#555;
}

.stat-card h1{
    font-size:32px;
    margin-top:10px;
}

/* COLORS */
.users{ border-left:5px solid #3498db; }
.products{ border-left:5px solid #9b59b6; }
.orders{ border-left:5px solid #e67e22; }
.sales{ border-left:5px solid #2ecc71; }

/* QUICK ACTIONS */
.actions{
    margin-top:40px;
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.action-btn{
    padding:15px 25px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    color:white;
    font-size:15px;
    transition:0.3s;
}

.action-btn:hover{
    transform:scale(1.05);
}

.btn1{ background:#3498db; }
.btn2{ background:#9b59b6; }
.btn3{ background:#e67e22; }
.btn4{ background:#2ecc71; }

</style>

</head>

<body>

<header>
<div class="logo">👑 Admin Panel</div>

<nav>
<a href="admin_dashboard.php">Dashboard</a>
<a href="products.php">Products</a>
<a href="admin_orders.php">Orders</a>
<a href="logout.php">Logout</a>
</nav>
</header>

<div class="dashboard">

<h2 style="margin-bottom:25px;">📊 Dashboard Overview</h2>

<!-- STATS -->
<div class="stats">

<div class="stat-card users">
<span class="icon">👤</span>
<h3>Total Users</h3>
<h1><?php echo $users; ?></h1>
</div>

<div class="stat-card products">
<span class="icon">💎</span>
<h3>Total Products</h3>
<h1><?php echo $products; ?></h1>
</div>

<div class="stat-card orders">
<span class="icon">📦</span>
<h3>Total Orders</h3>
<h1><?php echo $orders; ?></h1>
</div>

<div class="stat-card sales">
<span class="icon">💰</span>
<h3>Total Sales</h3>
<h1>₹<?php echo $sales; ?></h1>
</div>

</div>

<!-- ACTION BUTTONS -->
<div class="actions">

<a href="products.php">
<button class="action-btn btn1">💎 Manage Product</button>
</a>

<a href="admin_orders.php">
<button class="action-btn btn2">📦 Manage Orders</button>
</a>

<a href="view_users.php">
<button class="action-btn btn3">👤 View Users</button>
</a>

<a href="index.html">
<button class="action-btn btn4">🏠 Go to Website</button>
</a>

</div>

</div>

</body>
</html>