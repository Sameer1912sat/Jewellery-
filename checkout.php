<?php
session_start();
include 'backend/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login_user.html");
    exit;
}

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "<h2 style='text-align:center;'>Cart is Empty 🛒</h2>";
    exit;
}

$grand_total = 0;

foreach($_SESSION['cart'] as $id => $qty){
    $res = pg_query_params($conn,"SELECT * FROM products WHERE id=$1", array($id));
    $product = pg_fetch_assoc($res);

    if($product){
        $grand_total += $product['price'] * $qty;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="style.css">

<style>

/* BODY */
body{
margin:0;
font-family:'Poppins',sans-serif;
background:linear-gradient(135deg,#f9fafb,#eef2ff);
}

/* HEADER */
header{
height:70px;
display:flex;
align-items:center;
justify-content:flex-end;
padding:0 50px;
background:white;
box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

/* LOGOUT */
.logout-btn{
background:#ef4444;
color:white;
padding:8px 15px;
border-radius:6px;
text-decoration:none;
}

/* MAIN CONTAINER */
.checkout-container{
min-height:calc(100vh - 70px);
display:flex;
justify-content:center;
align-items:center;
padding:20px;
}

/* BOX */
.checkout-box{
display:flex;
gap:30px;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 10px 40px rgba(0,0,0,0.1);
flex-wrap:wrap;
}

/* LEFT */
.checkout-left{
flex:1;
min-width:280px;
}

.checkout-left h3{
margin-bottom:15px;
}

/* INPUT */
.checkout-left input,
.checkout-left textarea,
.checkout-left select{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:8px;
border:1px solid #ccc;
outline:none;
}

/* BUTTON */
.checkout-btn{
width:100%;
padding:12px;
border:none;
background:linear-gradient(45deg,#4f46e5,#6366f1);
color:white;
border-radius:8px;
cursor:pointer;
font-weight:600;
transition:0.3s;
}

.checkout-btn:hover{
transform:translateY(-2px);
box-shadow:0 10px 25px rgba(79,70,229,0.4);
}

/* RIGHT */
.checkout-right{
flex:1;
min-width:250px;
background:#f9fafb;
padding:20px;
border-radius:10px;
text-align:center;
}

.checkout-right h2{
color:#4f46e5;
margin:10px 0;
}

.safe{
color:#10b981;
margin-top:10px;
}

/* MOBILE */
@media(max-width:768px){
.checkout-box{
flex-direction:column;
}
}

</style>

<nav>
<a href="logout.php" class="logout-btn">Logout</a>
</nav>

</head>

<body>

<header>
<a href="view_cart.php" class="logout-btn">Logout</a>
</header>

<div class="checkout-container">

<div>

<h2 style="text-align:center;">💳 Checkout</h2>

<div class="checkout-box">

<!-- LEFT: ADDRESS -->
<div class="checkout-left">

<form action="place_order.php" method="POST">

<h3>📍 Delivery Details</h3>

<input type="text" name="name" placeholder="Full Name" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<textarea name="address" placeholder="Full Address" required></textarea>

<select name="payment_method" required>
<option value="">Select Payment</option>
<option value="COD">Cash on Delivery</option>
<option value="UPI">UPI (Manual)</option>
</select>

<input type="hidden" name="total" value="<?php echo $grand_total; ?>">

<button type="submit" class="checkout-btn">
Place Order
</button>

</form>

</div>

<!-- RIGHT: SUMMARY -->
<div class="checkout-right">

<h3>🧾 Order Summary</h3>

<p>Total Items: <?php echo array_sum($_SESSION['cart']); ?></p>

<h2>₹<?php echo $grand_total; ?></h2>

<p class="safe">🔒 Safe & Secure Checkout</p>

</div>

</div>

</div>

</div>

</body>
</html>