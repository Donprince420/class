<?php
session_start();


if(isset($_SESSION['user_id'])){
    header("Location: chat/chat.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Chat App</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* Landing page dark style */
        body {
            background-color: #17004eff;
            color: #e9edef;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .landing-container {
            text-align: center;
            background-color: #1e2a33;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.4);
        }
        h1 {
            font-size: 2.2rem;
            margin-bottom: 20px;
        }
        p {
            color: #a5b1b9;
            margin-bottom: 30px;
        }
        .btn {
            display: inline-block;
            background-color: #2a3942;
            color: #e9edef;
            padding: 12px 25px;
            margin: 5px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }
        .btn:hover {
            background-color: #3a4b56;
        }
        @media (max-width: 500px){
            .landing-container {
                width: 90%;
                padding: 30px 20px;
            }
            h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <h1>Welcome to Class Chat</h1>
        <p>Chat with your teachers, share files, and stay updated with your modules!</p>
        <a href="auth/login.php" class="btn">Login</a>
        <a href="auth/signup.php" class="btn">Sign Up</a>
    </div>
</body>
</html>
