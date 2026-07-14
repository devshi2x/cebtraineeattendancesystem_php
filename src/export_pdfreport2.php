<?php
include("./includes/connection.php");

require_once '../vendor/autoload.php';

use Dompdf\Dompdf;


$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');
$year  = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');



$attend_data = [];

$result_att = mysqli_query($conn,
    "SELECT 
        trainee_id,
        SUM(CASE WHEN attend_type='Present' THEN 1 ELSE 0 END) AS present_days,
        SUM(CASE WHEN attend_type='Absent' THEN 1 ELSE 0 END) AS absent_days
     FROM attend
     WHERE MONTH(attend_date) = $month
     AND YEAR(attend_date) = $year
     GROUP BY trainee_id"
);

while($row = mysqli_fetch_assoc($result_att))
{
    $attend_data[$row['trainee_id']] = [
        'present' => $row['present_days'],
        'absent'  => $row['absent_days']
    ];
}


$result = mysqli_query($conn,
"SELECT *
 FROM trainee 
 WHERE DATE_ADD(
        trainee_joineddate,
        INTERVAL trainee_duration MONTH
      ) >= LAST_DAY(CONCAT($year,'-',$month,'-01'))
 ORDER BY trainee_name"
);


$monthName = date("F", mktime(0, 0, 0, $month, 1));

$logoPath = __DIR__ . "/../assets/ceblogo.png";

if(!file_exists($logoPath)){
    die("Logo not found");
}

$logo = "data:image/png;base64," . base64_encode(file_get_contents($logoPath));
$html = '
<div style="text-align:center;">
    <img src="'.$logo.'" style="width:100px; display:block; margin:0 auto;">
    <h2 style="text-align:center;">Ceylon Electricity Board</h2>
</div>
<h2 style="text-align:center;">Monthly Attendance Report</h2>
<h4 style="text-align:center;">Month: '.$monthName.' / Year: '.$year.'</h4>

<table border="1" width="100%" cellspacing="0" cellpadding="8">
    <tr style="background:#f2f2f2;">
        <th>Trainee Name</th>
        <th>Present Days</th>
        <th>Absent Days</th>
        <th>Total Days</th>
    </tr>
';

while($row = mysqli_fetch_assoc($result))
{
    $tid = $row['trainee_id'];

    $present = $attend_data[$tid]['present'] ?? 0;
    $absent  = $attend_data[$tid]['absent'] ?? 0;

    $total = $present + $absent;

    $html .= '
    <tr>
        <td>'.$row['trainee_name'].'</td>
        <td>'.$present.'</td>
        <td>'.$absent.'</td>
        <td>'.$total.'</td>
    </tr>';
}

$html .= '</table>';


$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("monthly_attendance_{$month}_{$year}.pdf", ["Attachment" => 1]);
?>