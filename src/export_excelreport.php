<?php
include("./includes/connection.php");

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$date = $_GET['date'] ?? date('Y-m-d');

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();


$sheet->setCellValue('A1', 'Trainee');
$sheet->setCellValue('B1', 'Status');

$headerStyle = [
    'font' => [
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF'],
        'size' => 12,
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => '4F81BD'],
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];

$sheet->getStyle('A1:B1')->applyFromArray($headerStyle);


$attend_data = [];

$result_att = mysqli_query($conn,
    "SELECT * FROM attend WHERE attend_date='$date'"
);

while ($row = mysqli_fetch_assoc($result_att)) {
    $attend_data[$row['trainee_id']] = $row['attend_type'];
}


$result = mysqli_query($conn,
"SELECT * FROM trainee 
 WHERE DATE_ADD(trainee_joineddate, INTERVAL trainee_duration MONTH) >= '$date'
 ORDER BY trainee_name"
);

$rowNum = 2;

while ($row = mysqli_fetch_assoc($result)) {

    $tid = $row['trainee_id'];
    $status = $attend_data[$tid] ?? "Not Marked";

    $sheet->setCellValue("A$rowNum", $row['trainee_name']);
    $sheet->setCellValue("B$rowNum", $status);

    $rowNum++;
}


$lastRow = $rowNum - 1;

$sheet->getStyle("A1:B$lastRow")->applyFromArray([
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => '000000'],
        ],
    ],
]);


foreach (range('A', 'B') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}


$filename = "attendance_$date.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>