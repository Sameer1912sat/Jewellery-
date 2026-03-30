<?php
session_start();
include 'backend/db.php';

if(!isset($_SESSION['user']) || $_SESSION['role'] != 'user'){
    header("Location: login_user.html");
    exit();
}

$user_id = $_SESSION['user'];

// ✅ ONLY APPROVED ORDERS
$result = pg_query_params(
    $conn,
    "SELECT o.*, p.name, p.image 
     FROM orders o
     JOIN products p ON o.product_id = p.id
     WHERE o.user_id = $1 AND o.status = 'Approved'
     ORDER BY o.order_date DESC",
    array($user_id)
);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Orders</title>
<link rel="stylesheet" href="style.css">

<style>

/* ORDER CARD */
.order-card{
    display:flex;
    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.order-img{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:10px;
}

.order-right{
    margin-left:20px;
}

/* STATUS BADGES */
.status-badge{
    padding:5px 10px;
    border-radius:5px;
    color:white;
    font-size:12px;
}

.pending{ background:orange; }
.approved{ background:green; }
.shipped{ background:blue; }
.delivered{ background:#2c3e50; }

/* TRACKING */
.tracking {
    display:flex;
    justify-content:space-between;
    margin-top:15px;
}

.tracking div{
    flex:1;
    padding:8px;
    margin:2px;
    text-align:center;
    border-radius:5px;
    background:#ddd;
    font-size:12px;
}

.tracking .active{
    background:#1abc9c;
    color:white;
    font-weight:bold;
}

</style>

</head>

<body>

<header>
<div class="logo">Royal Jewellery</div>

<nav>
<a href="index.html">Home</a>
<a href="products.php">Products</a>
<a href="view_cart.php">Cart</a>
<a href="orders.php">Orders</a>
<a href="logout.php">Logout</a>
</nav>
</header>

<h2 class="order-title">📦 My Approved Orders</h2>

<div class="orders-container" id="ordersContainer">

<?php
if(pg_num_rows($result) > 0){

while($row = pg_fetch_assoc($result)){

// SAFE VALUES
$status = $row['delivery_status'] ?? 'Processing';
$payment = $row['payment_status'] ?? 'Pending';
?>

<div class="order-card">

<div class="order-left">
<img src="<?php echo $row['image']; ?>" class="order-img">
</div>

<div class="order-right">

<h3><?php echo $row['name']; ?></h3>

<p><b>Order ID:</b> #<?php echo $row['id']; ?></p>

<p><b>Quantity:</b> <?php echo $row['quantity']; ?></p>

<p><b>Total:</b> ₹<?php echo $row['total']; ?></p>

<p><b>Date:</b> <?php echo $row['order_date']; ?></p>

<!-- PAYMENT -->
<p>
💳 Payment: 
<span class="status-badge <?php echo ($payment=='Paid')?'approved':'pending'; ?>">
<?php echo $payment; ?>
</span>
</p>

<!-- DELIVERY -->
<p>
📦 Status: 
<span class="status-badge <?php echo strtolower($status); ?>">
<?php echo $status; ?>
</span>
</p>

<!-- TRACKING -->
<div class="tracking">

<div class="<?php echo ($status!='Processing')?'active':''; ?>">
Order Placed
</div>

<div class="<?php echo ($status=='Shipped' || $status=='Delivered')?'active':''; ?>">
Shipped
</div>

<div class="<?php echo ($status=='Delivered')?'active':''; ?>">
Delivered
</div>

</div>

</div>

</div>

<?php
}
} else {
echo "<h3 style='text-align:center;'>No Approved Orders Yet</h3>";
}
?>

</div>

<!-- ✅ SMART AUTO REFRESH (NO PAGE BREAK) -->
<script>
setInterval(()=>{
    fetch("orders.php")
    .then(res => res.text())
    .then(data => {
        let parser = new DOMParser();
        let doc = parser.parseFromString(data, 'text/html');
        let newContent = doc.getElementById("ordersContainer").innerHTML;
        document.getElementById("ordersContainer").innerHTML = newContent;
    });
}, 5000);
</script>

</body>
</html>