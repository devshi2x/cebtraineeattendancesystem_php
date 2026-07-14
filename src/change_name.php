<?php
session_start();
include("./includes/connection.php");


if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}


$admin_id = $_SESSION['admin_id'];
$new_name = trim($_POST['name'] ?? '');
$current_password = $_POST['current_password'] ?? '';

if (empty($new_name) || empty($current_password)) {
    $_SESSION["error"] = "All fields are required.";
    header("Location: admin_profile.php");
    exit();
}


$stmt = $conn->prepare("
    SELECT admin_password
    FROM admin
    WHERE admin_id = ?
    LIMIT 1
");

$stmt->bind_param("i", $admin_id);
$stmt->execute();

$result = $stmt->get_result();
$admin = $result->fetch_assoc();

$stmt->close();


if (!$admin || !password_verify($current_password, $admin['admin_password'])) {
    $_SESSION["error"] = "Incorrect current password.";
    header("Location: admin_profile.php");
    exit();
}


$stmt = $conn->prepare("
    UPDATE admin
    SET admin_username = ?
    WHERE admin_id = ?
");

$stmt->bind_param("si", $new_name, $admin_id);

if ($stmt->execute()) {

    $_SESSION["success"] = "Name updated successfully.";

    
    $_SESSION["admin_username"] = $new_name;

} else {

    $_SESSION["error"] = "Failed to update name.";
}

$stmt->close();
$conn->close();

header("Location: admin_profile.php");
exit();
?>