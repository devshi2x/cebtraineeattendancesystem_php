<?php
include("./includes/connection.php");

require_once '../vendor/autoload.php';
use Dompdf\Dompdf;

if(!isset($_POST['trainees']))
{
    echo "no_data";
    exit;
}

$trainees = json_decode($_POST['trainees'], true);

if(empty($trainees))
{
    echo "empty";
    exit;
}


$monthperiod = $_POST['monthname'] ?? date('F');
$yearperiod  = $_POST['yearname'] ?? date('Y');

$monthMap = [
    "January"=>"01","February"=>"02","March"=>"03","April"=>"04",
    "May"=>"05","June"=>"06","July"=>"07","August"=>"08",
    "September"=>"09","October"=>"10","November"=>"11","December"=>"12"
];

$monthbegan = $monthMap[$monthperiod] ?? date('m');
$ld = cal_days_in_month(CAL_GREGORIAN, $monthbegan, $yearperiod);


$rateRow = mysqli_fetch_assoc(mysqli_query($conn,"SELECT payment_amount FROM settings"));
$rate = $rateRow['payment_amount'];


if(!file_exists("../payments")){
    mkdir("../payments", 0777, true);
}


$logoPath = __DIR__ . "/../assets/ceblogo.png";

if(!file_exists($logoPath)){
    die("Logo not found");
}

$logo = "data:image/png;base64," . base64_encode(file_get_contents($logoPath));


foreach($trainees as $tid)
{
    $tid = intval($tid);

    $trow = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT * FROM trainee WHERE trainee_id='$tid'
    "));

    if(!$trow) continue;

    $start = "$yearperiod-$monthbegan-01";
    $end   = "$yearperiod-$monthbegan-$ld";

    $att = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT COUNT(*) as total_present
        FROM attend
        WHERE trainee_id='$tid'
        AND attend_type='Present'
        AND attend_date BETWEEN '$start' AND '$end'
    "));

    $days = $att['total_present'];
    $totalPayment = $days * $rate;

    $row1 = "";
    $row2 = "";

    for($a = 1; $a <= $ld; $a++)
    {
        $d = sprintf('%02d', $a);
        $date = "$yearperiod-$monthbegan-$d";

        $check = mysqli_query($conn,"
            SELECT 1 FROM attend
            WHERE trainee_id='$tid'
            AND attend_date='$date'
            AND attend_type='Present'
        ");

        if(mysqli_num_rows($check) > 0)
        {
            $cell = "<td class='present'>$a</td>";
        }
        else
        {
            $cell = "<td class='absent'>$a</td>";
        }

        if($a <= 16)
            $row1 .= $cell;
        else
            $row2 .= $cell;
    }

    for($i = substr_count($row1, "<td"); $i < 16; $i++)
        $row1 .= "<td></td>";

    for($i = substr_count($row2, "<td"); $i < 16; $i++)
        $row2 .= "<td></td>";

    $daysHtml = "
    <table class='calendar'>
        <tr>
            <th colspan='16' class='head'>DATES</th>
        </tr>
        <tr>$row1</tr>
        <tr>$row2</tr>
    </table>
    ";

    $html = "
    <html>
    <head>
    <style>

    body{
        font-family: Arial;
        font-size: 15px;
    }

    .header{
        text-align:center;
    }

    .logo{
        width:100px;
    }

    .title{
        font-size:24px;
        font-weight:bold;
        text-decoration:underline;
    }

    .box{
        border:1px solid black;
        margin-top:10px;
        padding:12px;
        font-size:15px;
    }

    .row{
        margin:6px 0;
    }

    .calendar{
        width:100%;
        border-collapse:collapse;
        table-layout:fixed;
        margin-top:15px;
    }

    .calendar td{
        border:1px solid #000;
        text-align:center;
        padding:10px;
        font-size:16px;
        width:6.25%;
    }

    .head{
        font-size:18px;
        font-weight:bold;
        text-align:center;
        background:#f0f0f0;
        padding:10px;
    }

    .present{
        font-weight:900;
        font-size:18px;
        background:#c8f7c5;
        color:#0a6b0a;
        text-decoration: line-through;
    }

    .absent{
        color:#333;
        font-size:16px;
    }

    .sign-table{
        width:100%;
        margin-top:50px;
        border-collapse:collapse;
        font-size:15px;
    }

    .sign-table td{
        width:50%;
        padding:20px;
        vertical-align:top;
    }

    </style>
    </head>

    <body>

    <div class='header'>
        <img class='logo' src='$logo'><br/>
        <div class='title'>PAYMENT FOR THE TRAINEE</div><br/>
        <div style='font-size:16px;'>Chief Engineer (Kandy City) CP</div><br/>
    </div>

    <div class='box'>
        <div class='row'><b>Month / Year:</b> $monthperiod - $yearperiod</div>
        <div class='row'><b>Name:</b> {$trow['trainee_name']}</div>
        <div class='row'><b>Duration:</b> {$trow['trainee_duration']} Months</div>
        <div class='row'><b>Attendance Days:</b> $days</div>
        <div class='row'><b>Payment per day:</b> Rs. $rate</div>
        <div class='row'><b>Total payment of the month:</b> Rs. $totalPayment</div>
    </div>

    $daysHtml

    <table class='sign-table'>
        <tr>
            <td>
                Prepared By : ____________<br><br>
                Date        : ____________
            </td>

            <td>
                Checked By  : ____________<br><br>
                Date        : ____________
            </td>
        </tr>

        <tr>
            <td>
                Chief Clerk : ____________<br><br>
                Date        : ____________
            </td>

            <td>
                Approved By : ____________<br><br>
                Chief Engineer (Kandy City)<br><br>
                Date        : ____________
            </td>
        </tr>
    </table>

    </body>
    </html>
    ";

    $dompdf = new Dompdf();
    $dompdf->set_option('isRemoteEnabled', true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait');
    $dompdf->render();

    $fileName = $trow['trainee_name']."_".$monthperiod."_".$yearperiod."_payment.pdf";
    $filePath = "../payments/".$fileName;

    file_put_contents($filePath, $dompdf->output());
}

echo "success";
exit;
?>