<?php
include("./includes/connection.php");


$month = date('m');
$year  = date('Y');

if(isset($_GET['month'])){
    $month = (int)$_GET['month'];
}

if(isset($_GET['year'])){
    $year = (int)$_GET['year'];
}


$attend_data = [];

$stmt_att = mysqli_prepare(
    $conn,
    "SELECT 
        trainee_id,
        SUM(CASE WHEN attend_type='Present' THEN 1 ELSE 0 END) AS present_days,
        SUM(CASE WHEN attend_type='Absent' THEN 1 ELSE 0 END) AS absent_days
     FROM attend
     WHERE MONTH(attend_date)=?
     AND YEAR(attend_date)=?
     GROUP BY trainee_id"
);

mysqli_stmt_bind_param($stmt_att, "ii", $month, $year);
mysqli_stmt_execute($stmt_att);

$result_att = mysqli_stmt_get_result($stmt_att);

while ($row = mysqli_fetch_assoc($result_att)) {
    $attend_data[$row['trainee_id']] = [
        'present' => $row['present_days'],
        'absent'  => $row['absent_days']
    ];
}

mysqli_stmt_close($stmt_att);


$stmt = mysqli_prepare(
    $conn,
    "SELECT *
     FROM trainee
     WHERE DATE_ADD(
            trainee_joineddate,
            INTERVAL trainee_duration MONTH
          ) >= LAST_DAY(CONCAT(?, '-', ?, '-01'))
     ORDER BY trainee_name"
);

mysqli_stmt_bind_param($stmt, "ii", $year, $month);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Monthly Attendance Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
</head>

<body>

<?php
$pageTitle = "Monthly Attendance Report";
include("auth.php");
include("includes/navbar.php");
include("./includes/sidebar.php");
?>

<div class="content">

    <h3 class="text-center">Monthly Attendance Report</h3>

    <!-- FILTER -->
    <div class="card p-3 mb-3">
        <form method="GET" class="row g-2">

            <div class="col-md-4">
                <label class="form-label">Month</label>
                <select name="month" class="form-control">
                    <?php
                    for($m=1;$m<=12;$m++){
                        $selected = ($m==$month) ? "selected" : "";
                        echo "<option value='$m' $selected>"
                             . date("F", mktime(0,0,0,$m,1))
                             . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Year</label>
                <select name="year" class="form-control">
                    <?php
                    for($y=date('Y'); $y>=2020; $y--){
                        $selected = ($y==$year) ? "selected" : "";
                        echo "<option value='$y' $selected>$y</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary w-100">
                    View Report
                </button>
            </div>

        </form>
    </div>

    <?php
    $totalPresent = 0;
    $totalAbsent = 0;

    foreach($attend_data as $a){
        $totalPresent += $a['present'];
        $totalAbsent += $a['absent'];
    }
    ?>

    <div class="row mb-3">

     
       

    </div>

    <div class="card p-3">

        <div class="d-flex gap-2 mb-3">
            <a href="export_pdfreport2.php?month=<?php echo $month; ?>&year=<?php echo $year; ?>"
               class="btn btn-danger">📄 Export PDF</a>
        </div>

        <div class="table-responsive">

            <table id="attendanceTable" class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Trainee</th>
                        <th>Present Days</th>
                        <th>Absent Days</th>
                        <th>Total Days</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($row = mysqli_fetch_assoc($result)) : ?>

                    <?php
                    $tid = $row['trainee_id'];

                    $present = $attend_data[$tid]['present'] ?? 0;
                    $absent  = $attend_data[$tid]['absent'] ?? 0;

                    $total = $present + $absent;
                    ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row['trainee_name']); ?>
                        </td>

                        <td><b><?php echo $present; ?></b></span></td>
                        <td><b><?php echo $absent; ?></b></span></td>
                        <td><b><?php echo $total; ?></b></td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php mysqli_stmt_close($stmt); ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#attendanceTable').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],
        ordering: true,
        searching: true
    });
});
</script>

</body>
</html>