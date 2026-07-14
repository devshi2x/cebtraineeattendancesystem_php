<?php
include("auth.php");
include("./includes/connection.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

$current_password = $_POST['current_password'] ?? '';
$new_password     = $_POST['new_password'] ?? '';

if (empty($current_password) || empty($new_password)) {
    $_SESSION["error"] = "All fields are required.";
    header("Location: profile.php");
    exit();
}


$stmt = $conn->prepare("SELECT admin_password FROM admin WHERE admin_id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($current_password, $user['admin_password'])) {
    $_SESSION["error"] = "Current password is incorrect.";
    header("Location: profile.php");
    exit();
}


$hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);


$stmt = $conn->prepare("UPDATE admin SET admin_password = ? WHERE admin_id = ?");
$stmt->bind_param("si", $hashedPassword, $admin_id);

if ($stmt->execute()) {
    $_SESSION["success"] = "Password updated successfully.";
} else {
    $_SESSION["error"] = "Failed to update password.";
}

$stmt->close();

header("Location: profile.php");
exit();