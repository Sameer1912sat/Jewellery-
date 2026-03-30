<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'backend/db.php';

if(!isset($_SESSION['user']) || $_SESSION['role'] != 'shopkeeper'){
    header("Location: login_shop.html");
    exit;
}

$shop_id = $_SESSION['user'];

$result = pg_query_params($conn,
    "SELECT o.*, 
            p.name, 
            p.image, 
            u.name AS customer_name
     FROM orders o
     JOIN products p ON o.product_id = p.id
     JOIN users u ON o.user_id = u.id
     WHERE o.shop_id = $1
     ORDER BY o.order_date DESC",
    array($shop_id)
);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Shop Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>

/* ===== LAYOUT ===== */
.dashboard-layout{
display:flex;
min-height:100vh;
}

/* SIDEBAR */
.sidebar{
width:220px;
background:#2c3e50;
color:white;
padding:20px;
}

.sidebar h2{
margin-bottom:20px;
}

.sidebar a{
display:block;
color:white;
padding:10px;
margin-bottom:10px;
text-decoration:none;
border-radius:5px;
}

.sidebar a:hover{
background:#1abc9c;
}

/* MAIN */
.main{
flex:1;
padding:20px;
}

/* HEADER */
.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

/* CARD */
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
object-fit:cover;
}

.order-right{
margin-left:20px;
}

/* STATUS */
.status-badge{
padding:5px 10px;
border-radius:5px;
color:white;
font-size:12px;
}
.pending{ background:orange; }
.approved{ background:green; }
.rejected{ background:red; }

/* DROPDOWN */
.status-dropdown{
padding:8px;
border-radius:5px;
border:none;
background:#1abc9c;
color:white;
cursor:pointer;
}

/* TRACKING */
.tracking{
display:flex;
margin-top:10px;
gap:5px;
}

.tracking div{
flex:1;
padding:8px;
text-align:center;
background:#ddd;
border-radius:20px;
font-size:12px;
}

.tracking .active{
background:#1abc9c;
color:white;
}

/* TOAST */
.toast{
position:fixed;
top:20px;
right:20px;
background:green;
color:white;
padding:15px;
border-radius:8px;
display:none;
}

</style>

<script>
function confirmReject(id){
    if(confirm("Reject this order? ❌")){
        window.location.href="update_delivery.php.php?id="+id+"&action=reject";
    }
}
function handleAction(select, id){
    let action = select.value;

    if(action === "") return;

    // Confirm only for reject
    if(action === "reject"){
        if(!confirm("Are you sure to reject? ❌")){
            select.value = "";
            return;
        }
    }

    // Redirect manually (BEST METHOD)
    window.location.href = "update_order.php?id=" + id + "&action=" + action;
}
</script>

</head>

<body>

<div class="dashboard-layout">

<!-- SIDEBAR -->
<div class="sidebar">
<h2>Shop Panel</h2>
<a href="shop_dashboard.php">Dashboard</a>
<a href="shop_orders.php">Orders</a>
<a href="add_product.html">Add Product</a>
<a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
<h2>🧾 Orders</h2>
</div>

<!-- TOAST -->
<div class="toast" id="toast">✅ Order Updated</div>

<?php
if(isset($_GET['msg'])){
    echo "<script>document.getElementById('toast').style.display='block';
    setTimeout(()=>{document.getElementById('toast').style.display='none';},3000);</script>";
}

if($result && pg_num_rows($result) > 0){

while($row = pg_fetch_assoc($result)){

$status = $row['status'] ?? 'Pending';
$delivery = $row['delivery_status'] ?? 'Processing';
?>

<div class="order-card">

<img src="<?php echo $row['image']; ?>" class="order-img">

<div class="order-right">

<h3><?php echo $row['name']; ?></h3>

<p><b>Customer:</b> <?php echo $row['customer_name']; ?></p>
<p><b>Order ID:</b> #<?php echo $row['id']; ?></p>
<p><b>Total:</b> ₹<?php echo $row['total']; ?></p>

<p>
Status:
<span class="status-badge <?php echo strtolower($status); ?>">
<?php echo $status; ?>
</span>
</p>

<!-- DROPDOWN -->
<form method="GET" action="update_delivery.php">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<select name="action" onchange="this.form.submit()" class="status-dropdown">
<option value="">Change Status</option>
<option value="approve_order.php">Approve</option>
<option value="reject_order.php">Reject</option>
</select>
</form>

<!-- DELIVERY -->
<?php if($status=='Approved'){ ?>
<a href="update_delivery.php?id=<?php echo $row['id']; ?>&status=Shipped">🚚 Shipped</a>
<a href="update_delivery.php?id=<?php echo $row['id']; ?>&status=Delivered">📦 Delivered</a>
<?php } ?>

<!-- TRACKING -->
<div class="tracking">
<div class="<?php echo ($delivery!='Processing')?'active':''; ?>">Placed</div>
<div class="<?php echo ($delivery=='Shipped' || $delivery=='Delivered')?'active':''; ?>">Shipped</div>
<div class="<?php echo ($delivery=='Delivered')?'active':''; ?>">Delivered</div>
</div>

</div>

</div>

<?php
}
}else{
echo "<h3>No Orders</h3>";
}
?>

</div>
</div>

</body>
</html>