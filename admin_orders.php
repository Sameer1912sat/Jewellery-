<?php
session_start();
include 'backend/db.php';

// ADMIN CHECK
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: admin_login.html");
    exit;
}

// FETCH ALL ORDERS
$result = pg_query($conn,
"SELECT o.*, p.name, p.image, u.name as customer_name
 FROM orders o
 JOIN products p ON o.product_id = p.id
 JOIN users u ON o.user_id = u.id
 ORDER BY o.order_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Orders</title>
<link rel="stylesheet" href="style.css">

<style>
.admin-container{
    width:90%;
    margin:30px auto;
}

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
    border-radius:10px;
}

.order-right{
    margin-left:20px;
}

.btn{
    padding:8px 15px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    margin-top:10px;
}

.approve{
    background:green;
    color:white;
}

.reject{
    background:red;
    color:white;
}

.status{
    padding:5px 10px;
    border-radius:5px;
    color:white;
}

.pending{ background:orange; }
.approved{ background:green; }
.rejected{ background:red; }

</style>

</head>

<body>

<header>
<div class="logo">Admin Panel</div>
<nav>
<a href="admin_dashboard.php">Dashboard</a>
<a href="logout.php">Logout</a>
</nav>
</header>

<div class="admin-container">

<h2>🧾 All Orders</h2>

<?php
if(pg_num_rows($result) > 0){

while($row = pg_fetch_assoc($result)){

$status = $row['status'] ?? 'Pending';
?>

<div class="order-card">

<img src="<?php echo $row['image']; ?>" class="order-img">

<div class="order-right">

<h3><?php echo $row['name']; ?></h3>

<p><b>Customer:</b> <?php echo $row['customer_name']; ?></p>
<p><b>Order ID:</b> #<?php echo $row['id']; ?></p>
<p><b>Qty:</b> <?php echo $row['quantity']; ?></p>
<p><b>Total:</b> ₹<?php echo $row['total']; ?></p>

<p>
Status:
<span class="status <?php echo strtolower($status); ?>">
<?php echo $status; ?>
</span>
</p>

<!-- <a href="approve_order.php?action=approve&id=<?= $row['id'] ?>" class="btn">Approve</a>
<a href="approve_order.php?action=reject&id=<?= $row['id'] ?>" class="btn btn-danger">Reject</a> -->
  <!-- APPROVE BLOCK -->
   
        <?php if($status != 'approved'){ ?>
            <a href="approve_order.php?action=approve&id=<?php echo $row['id']; ?>" class="btn-sm success">
                ✔
            </a>
        <?php } ?>

        <?php if($status != 'rejected'){ ?>
            <a href="approve_order.php?action=reject&id=<?php echo $row['id']; ?>" class="btn-sm danger">
                ✖
            </a>
        <?php } ?>
</div>

</div>

<?php
}
}else{
echo "<h3>No Orders Found</h3>";
}
?>

</div>

</body>
</html>