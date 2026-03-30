<?php
session_start();
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // ✅ Get and sanitize input
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ✅ Check admin user
    $result = pg_query_params($conn,
        "SELECT * FROM users WHERE email=$1 AND role='admin'",
        array($email)
    );

    if($result && pg_num_rows($result) > 0){

        $user = pg_fetch_assoc($result);

        // ✅ Debug (optional - remove later)
        // echo $user['password'];

        // ✅ Verify hashed password
        if(password_verify($password, $user['password'])){

            // ✅ Regenerate session (security)
            session_regenerate_id(true);

            $_SESSION['user'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../admin_dashboard.php");
            exit;

        } else {
            echo "<script>alert('Wrong Password');window.location='../admin_login.html';</script>";
        }

    } else {
        echo "<script>alert('Admin Not Found');window.location='../admin_login.html';</script>";
    }

} else {
    echo "Invalid Request";
}
?>