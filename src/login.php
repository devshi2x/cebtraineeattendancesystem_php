<?php
session_start();

include("./includes/connection.php");

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header("Location: ../index.php");
    exit();
}

$stmt = $conn->prepare("
    SELECT admin_id, admin_username, admin_password
    FROM admin
    WHERE admin_username = ?
");

$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    if (password_verify($password, $row['admin_password'])) {

       
        session_regenerate_id(true);

    
        $_SESSION['admin_id'] = $row['admin_id'];
        $_SESSION['admin_username'] = $row['admin_username'];
        $_SESSION['logged_in'] = true;

        header("Location: dashboard.php");
        exit();

    } else {

        header("Location: ../index.php?error=invalid_password");
        exit();
    }

} else {

    header("Location: ../index.php?error=user_not_found");
    exit();
}

$stmt->close();
$conn->close();
?>