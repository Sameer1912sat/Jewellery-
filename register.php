<?php
include 'db.php';

// GET DATA
$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

// ✅ HANDLE LOCATION SAFELY (IMPORTANT FIX)
$location = isset($_POST['location']) ? $_POST['location'] : NULL;

// CHECK EMAIL ALREADY EXISTS
$check = pg_query_params($conn,
    "SELECT * FROM users WHERE email = $1",
    array($email)
);

if(pg_num_rows($check) > 0){
    echo "<script>alert('Email already exists'); window.location.href='../index.html';</script>";
    exit;
}

// ✅ INSERT USER / SHOPKEEPER / ADMIN
$result = pg_query_params($conn,
    "INSERT INTO users(name, email, password, role, location)
     VALUES($1, $2, $3, $4, $5)",
    array($name, $email, $password, $role, $location)
);

if($result){

    // 🔀 REDIRECT BASED ON ROLE
    if($role == "shopkeeper"){
        echo "<script>alert('Shopkeeper Registered Successfully'); window.location.href='../login_shop.html';</script>";
    }
    else{
        echo "<script>alert('User Registered Successfully'); window.location.href='../login_user.html';</script>";
    }

} else {
    echo "Error in registration";
}
?>