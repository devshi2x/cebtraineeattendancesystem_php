<?php
include("./includes/connection.php");

$id = $_POST['id'];
$username = $_POST['username'];

$stmt = $conn->prepare("UPDATE admin SET admin_username=? WHERE admin_id=?");
$stmt->bind_param("si", $username, $id);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
?>