<?php
session_start();
include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

// ❌ removed: $role = $_POST['role'];

$result = pg_query_params($conn,
    "SELECT * FROM users WHERE email=$1",
    array($email)
);

$user = pg_fetch_assoc($result);

if($user && password_verify($password,$user['password'])){

    $_SESSION['user'] = $user['id'];
    $_SESSION['role'] = $user['role'];

    // ✅ use role from DB
    if($user['role'] == "admin"){
        header("Location: ../admin_dashboard.php");
    } 
    elseif($user['role'] == "shopkeeper"){
        header("Location: ../shop_dashboard.php");
    } 
    else {
        header("Location: ../user_dashboard.php");
    }

    exit;

} else {
    echo "Login Failed";
}
?>