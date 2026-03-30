<?php
session_start();
include 'backend/db.php';

// EMPTY CART
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "<h2 style='text-align:center;'>Cart is Empty 🛒</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>
<link rel="stylesheet" href="style.css">

<style>

/* BODY */
body{
margin:0;
font-family:'Poppins',sans-serif;
background:linear-gradient(135deg,#f9fafb,#eef2ff);
}

/* TITLE */
h2{
margin-top:30px;
}

/* TABLE */
table{
background:white;
border-collapse:collapse;
width:80%;
margin:30px auto;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
border-radius:10px;
overflow:hidden;
}

th{
background:#4f46e5;
color:white;
padding:12px;
}

td{
padding:12px;
text-align:center;
border-bottom:1px solid #eee;
}

/* INPUT */
input[type="number"]{
width:60px;
padding:6px;
border-radius:5px;
border:1px solid #ccc;
}

/* BUTTONS */
button{
padding:10px 20px;
border:none;
border-radius:6px;
background:linear-gradient(45deg,#4f46e5,#6366f1);
color:white;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(79,70,229,0.3);
}

/* REMOVE LINK */
a{
color:#ef4444;
text-decoration:none;
font-weight:bold;
}

a:hover{
text-decoration:underline;
}

/* CENTER BUTTONS */
div{
text-align:center;
}

/* MOBILE */
@media(max-width:768px){
table{
width:95%;
font-size:12px;
}

button{
width:90%;
margin-top:10px;
}
}

</style>

</head>

<body>

<h2 style="text-align:center;">🛒 Your Cart</h2>

<form method="POST" action="update_cart.php">

<table border="1" width="80%" align="center">

<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php
$grand_total = 0;

foreach($_SESSION['cart'] as $id => $qty){

    $res = pg_query_params($conn,
        "SELECT * FROM products WHERE id=$1",
        array($id)
    );

    $p = pg_fetch_assoc($res);
    if(!$p) continue;

    $total = $p['price'] * $qty;
    $grand_total += $total;
?>

<tr>
<td><?php echo $p['name']; ?></td>
<td>₹<?php echo $p['price']; ?></td>

<td>
<input type="number" name="qty[<?php echo $id; ?>]" value="<?php echo $qty; ?>">
</td>

<td>₹<?php echo $total; ?></td>

<td>
<a href="remove_cart.php?id=<?php echo $id; ?>">Remove</a>
</td>
</tr>

<?php } ?>

<tr>
<td colspan="3"><b>Total</b></td>
<td colspan="2">₹<?php echo $grand_total; ?></td>
</tr>

</table>

<br>

<div style="text-align:center;">
<button type="submit">Update Cart</button>
</form>

<br><br>

<!-- ✅ CHECKOUT BUTTON -->
<form action="checkout.php" method="POST">
<input type="hidden" name="total" value="<?php echo $grand_total; ?>">
<button type="submit">Proceed to Checkout</button>
</form>

</div>

</body>
</html>