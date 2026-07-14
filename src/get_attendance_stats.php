<?php
header('Content-Type: application/json');


require_once "includes/connection.php";


$totalTrainees = $conn->query("SELECT COUNT(*) as c FROM trainee")->fetch_assoc()['c'];

$today = date('Y-m-d');

$todayPresent = $conn->query("
    SELECT COUNT(*) as c 
    FROM attend
    WHERE attend_date = '$today' AND status = 'present'
")->fetch_assoc()['c'];

$todayAbsent = $conn->query("
    SELECT COUNT(*) as c 
    FROM attend
    WHERE attend_date = '$today' AND status = 'absent'
")->fetch_assoc()['c'];

$attendanceRate = ($totalTrainees > 0)
    ? round(($todayPresent / $totalTrainees) * 100, 1)
    : 0;

echo json_encode([
    "totalTrainees" => (int)$totalTrainees,
    "todayPresent" => (int)$todayPresent,
    "todayAbsent" => (int)$todayAbsent,
    "attendanceRate" => (float)$attendanceRate
]);