<?php
include("./includes/connection.php");

$date = date('Y-m-d');

if (isset($_GET['date']) && $_GET['date'] !== '') {

    $inputDate = $_GET['date'];

    $dt = DateTime::createFromFormat('Y-m-d', $inputDate);

    if ($dt && $dt->format('Y-m-d') === $inputDate) {
        $date = $inputDate;
    }
}

$attend_data = [];

$stmt_att = mysqli_prepare(
    $conn,
    "SELECT trainee_id, attend_type
     FROM attend
     WHERE attend_date = ?"
);

mysqli_stmt_bind_param($stmt_att, "s", $date);
mysqli_stmt_execute($stmt_att);

$result_att = mysqli_stmt_get_result($stmt_att);

while ($row = mysqli_fetch_assoc($result_att)) {
    $attend_data[$row['trainee_id']] = $row['attend_type'];
}

mysqli_stmt_close($stmt_att);

$stmt = mysqli_prepare(
    $conn,
    "SELECT *
     FROM trainee
     WHERE DATE_ADD(
            trainee_joineddate,
            INTERVAL trainee_duration MONTH
          ) >= ?
     ORDER BY trainee_name"
);

mysqli_stmt_bind_param($stmt, "s", $date);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>View Attendance</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
</head>

<body>

<?php
$pageTitle = "View Attendance";
include("auth.php");
include("includes/navbar.php");
include("./includes/sidebar.php");
?>

<div class="content">

    <h3 class="text-center">View Attendance</h3>

    <div class="card p-3 mb-3">
        <form method="GET">
            <label class="form-label">Select Date</label>
            <input
                type="date"
                name="date"
                value="<?php echo htmlspecialchars($date, ENT_QUOTES, 'UTF-8'); ?>"
                max="<?php echo date('Y-m-d'); ?>"
                class="form-control"
                onchange="this.form.submit()">
        </form>
    </div>

    <div class="card p-3">

        <div class="d-flex gap-2 mb-3">

            <a href="export_pdfreport.php?date=<?php echo urlencode($date); ?>"
               class="btn btn-danger">
                📄 Export PDF
            </a>

            <a href="export_excelreport.php?date=<?php echo urlencode($date); ?>"
               class="btn btn-success">
                📊 Export Excel
            </a>

        </div>

        <div class="table-responsive">

            <table id="attendanceTable" class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Trainee</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($row = mysqli_fetch_assoc($result)) : ?>

                    <?php
                    $tid = $row['trainee_id'];
                    $status = $attend_data[$tid] ?? "Not Marked";
                    ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row['trainee_name'], ENT_QUOTES, 'UTF-8'); ?>
                        </td>

                        <td>

                            <?php if ($status === "Present") : ?>

                                <span class="badge bg-success">Present</span>

                            <?php elseif ($status === "Absent") : ?>

                                <span class="badge bg-danger">Absent</span>

                            <?php else : ?>

                                <span class="badge bg-secondary">Not Marked</span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
mysqli_stmt_close($stmt);
?>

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