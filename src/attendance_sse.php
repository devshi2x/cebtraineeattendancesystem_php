<?php

header("Content-Type: text/event-stream");
header("Cache-Control: no-cache");
header("Connection: keep-alive");

set_time_limit(0);
ignore_user_abort(false);

require_once "includes/connection.php";

function getStats($conn)
{
    $today = date('Y-m-d');

   
    $result = $conn->query("
        SELECT COUNT(*) AS total
        FROM trainee
    ");

    $total = (int)$result->fetch_assoc()['total'];

  
    $result = $conn->query("
        SELECT attend_type, COUNT(*) AS total
        FROM attend
        WHERE attend_date = '$today'
        GROUP BY attend_type
    ");

    $present = 0;
    $absent = 0;

    while ($row = $result->fetch_assoc()) {

        if (strcasecmp($row['attend_type'], 'Present') === 0) {
            $present = (int)$row['total'];
        }

        if (strcasecmp($row['attend_type'], 'Absent') === 0) {
            $absent = (int)$row['total'];
        }
    }

    $rate = ($total > 0)
        ? round(($present / $total) * 100, 1)
        : 0;

    return [
        "totalTrainees"  => $total,
        "todayPresent"   => $present,
        "todayAbsent"    => $absent,
        "attendanceRate" => $rate
    ];
}

while (!connection_aborted()) {

    echo "data: " . json_encode(getStats($conn)) . "\n\n";

    @ob_flush();
    flush();

    sleep(3);
}

$conn->close();
exit;