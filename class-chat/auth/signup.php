<?php
include("../config/db.php");
if(isset($_SESSION['user_id'])) header("Location: ../chat/chat.php");

if($_SERVER['REQUEST_METHOD']=="POST"){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
    $role=$_POST['role'];
    $stmt=$conn->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$name,$email,$pass,$role);
    $stmt->execute();
    $_SESSION['user_id']=$stmt->insert_id;
    $_SESSION['role']=$role;
    header("Location: ../chat/chat.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sign Up</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body class="dark">
<div class="auth-container">
<h2>Sign Up</h2>
<form method="post">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<select name="role" required class="auth-select">
  <option value="student">Student</option>
  <option value="teacher">Teacher</option>
</select>
<button type="submit">Sign Up</button>
<p>Already have an account? <a href="login.php">Login</a></p>
</form>
</div>
</body>
</html>
