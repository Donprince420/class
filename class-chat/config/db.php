<?php
$conn = new mysqli("localhost", "root", "", "class_chat_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
session_start();
?>
