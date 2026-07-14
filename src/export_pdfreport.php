<?php
include("./includes/connection.php");

require_once '../vendor/autoload.php';

use Dompdf\Dompdf;

$date = $_GET['date'] ?? date('Y-m-d');


$attend_data = [];

$result_att = mysqli_query($conn,
    "SELECT * FROM attend WHERE attend_date='$date'"
);

while($row = mysqli_fetch_assoc($result_att))
{
    $attend_data[$row['trainee_id']] = $row['attend_type'];
}


$result = mysqli_query($conn,
"SELECT * FROM trainee 
 WHERE DATE_ADD(trainee_joineddate, INTERVAL trainee_duration MONTH) >= '$date'
 ORDER BY trainee_name"
);


$html = '
<h2 style="text-align:center;">Attendance Report</h2>
<h4 style="text-align:center;">Date: '.$date.'</h4>

<table border="1" width="100%" cellspacing="0" cellpadding="8">
    <tr style="background:#f2f2f2;">
        <th>Trainee Name</th>
        <th>Status</th>
    </tr>
';

while($row = mysqli_fetch_assoc($result))
{
    $tid = $row['trainee_id'];
    $status = $attend_data[$tid] ?? "Not Marked";


    if($status == "Present") {
        $color = "green";
    } elseif($status == "Absent") {
        $color = "red";
    } else {
        $color = "gray";
    }

    $html .= '
    <tr>
        <td>'.$row['trainee_name'].'</td>
        <td style="color:'.$color.'; font-weight:bold;">
            '.$status.'
        </td>
    </tr>';
}

$html .= '</table>';


$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("attendance_$date.pdf", ["Attachment" => 1]);
?>