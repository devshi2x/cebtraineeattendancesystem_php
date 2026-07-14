<?php
include("./includes/connection.php");

$name = $_POST['name'] ?? '';
$contact = $_POST['contact'] ?? '';
$email = $_POST['email'] ?? '';
$joined_date = $_POST['joined_date'] ?? '';
$duration = (int)($_POST['duration'] ?? 0);
$address = $_POST['address'] ?? '';

$stmt = $conn->prepare("
INSERT INTO trainee 
(trainee_name, trainee_contact, trainee_email, trainee_joineddate, trainee_duration, trainee_address)
VALUES (?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    echo "error";
    exit;
}

$stmt->bind_param("ssssis", $name, $contact, $email, $joined_date, $duration, $address);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
?>