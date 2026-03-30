<?php
include 'backend/db.php';

$name = "Admin";
$email = "admin@gmail.com";
$password = password_hash("1234", PASSWORD_DEFAULT);
$role = "admin";

pg_query_params($conn,
"INSERT INTO users(name,email,password,role) VALUES($1,$2,$3,$4)",
array($name, $email, $password, $role)
);

echo "Admin Created Successfully";
?>