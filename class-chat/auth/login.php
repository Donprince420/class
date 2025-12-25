<?php
include("../config/db.php");
if(isset($_SESSION['user_id'])) header("Location: ../chat/chat.php");

if($_SERVER['REQUEST_METHOD']=="POST"){
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($res->num_rows){
        $user = $res->fetch_assoc();
        if(password_verify($pass,$user['password'])){
            $_SESSION['user_id']=$user['id'];
            $_SESSION['role']=$user['role'];
            header("Location: ../chat/chat.php");
        } else { $error="Wrong password"; }
    } else { $error="User not found"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="dark">
<div class="auth-container">
<h2>Login</h2>
<form method="post">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
<p><?= $error ?? "" ?></p>
<p>Don't have an account? <a href="signup.php">Sign Up</a></p>
</form>
</div>
</body>
</html>
