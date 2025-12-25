<?php
include("../config/db.php");

$user_id = $_SESSION['user_id'];
$module_id = $_GET['module'];
$message = $_POST['message'] ?? "";
$fileName = null;

if (!empty($_FILES['file']['name'])) {
    $fileName = time() . "_" . $_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], "../uploads/" . $fileName);
}

$stmt = $conn->prepare(
    "INSERT INTO messages (sender_id, module_id, message, file)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("iiss", $user_id, $module_id, $message, $fileName);
$stmt->execute();
