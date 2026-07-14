<?php
include("./includes/connection.php");

$id = $_POST['id'];
$name = $_POST['name'];
$contact = $_POST['contact'];
$email = $_POST['email'];
$joined_date = $_POST['joined_date'];
$duration = $_POST['duration'];
$address = $_POST['address'];

$stmt = $conn->prepare("
UPDATE trainee 
SET trainee_name=?, trainee_contact=?, trainee_email=?, trainee_joineddate=?, trainee_duration=?, trainee_address=?
WHERE trainee_id=?
");

$stmt->bind_param("ssssssi", $name, $contact, $email, $joined_date, $duration, $address, $id);

echo $stmt->execute() ? "success" : "error";

$stmt->close();
?>