<?php
include("./includes/connection.php");

$id = $_POST['id'];

$stmt = $conn->prepare("DELETE FROM admin WHERE admin_id = ?");

if ($stmt) {

    $stmt->bind_param("i", $id); 

    $stmt->execute();
    $stmt->close();

    echo "success";

} else {
    echo "error";
}
?>