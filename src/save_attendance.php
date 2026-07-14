<?php
include("./includes/connection.php");

$date = $_POST['attendance_date'];
$today = date('Y-m-d');


if($date > $today)
{
    echo "error_future_date";
    exit;
}

$data = json_decode($_POST['attendance'], true);

foreach($data as $row)
{
    $trainee_id = $row['student_id'];
    $attend_type = $row['status'];


    if($attend_type != "Present" && $attend_type != "Absent") {
        $attend_type = "Absent";
    }

    $check = mysqli_query($conn,
        "SELECT * FROM attend
         WHERE trainee_id='$trainee_id'
         AND attend_date='$date'"
    );

    if(mysqli_num_rows($check) > 0)
    {
        mysqli_query($conn,
            "UPDATE attend
             SET attend_type='$attend_type'
             WHERE trainee_id='$trainee_id'
             AND attend_date='$date'"
        );
    }
    else
    {
        mysqli_query($conn,
            "INSERT INTO attend
            (trainee_id, attend_date, attend_type)
            VALUES
            ('$trainee_id', '$date', '$attend_type')"
        );
    }
}

echo "success";
?>