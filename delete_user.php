<?php
session_start();
include 'backend/db.php';

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

$id = $_GET['id'];

pg_query_params($conn,"DELETE FROM users WHERE id=$1", array($id));

header("Location: view_users.php");
?>