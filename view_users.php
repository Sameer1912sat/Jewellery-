<?php
session_start();
include 'backend/db.php';

if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: admin_login.html");
    exit;
}

$result = pg_query($conn,"SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Users</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
<div class="logo">Admin Panel</div>

<nav>
<a href="admin_dashboard.php">Dashboard</a>
<a href="logout.php">Logout</a>
</nav>
</header>

<h2 style="text-align:center;margin-top:20px;">👤 All Users</h2>

<table class="admin-table">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Location</th>
<th>Action</th>
</tr>

<?php while($row = pg_fetch_assoc($result)){ ?>

<tr class="fade-in">

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['role']; ?></td>
<td><?php echo $row['location'] ?? 'N/A'; ?></td>

<td>
<a href="delete_user.php?id=<?php echo $row['id']; ?>" 
onclick="return confirm('Delete user?')">
<button class="btn-danger">Delete</button>
</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>