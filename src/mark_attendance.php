
<?php
include("./includes/connection.php");

$date = "";

if(isset($_GET['date']) && $_GET['date'] != "")
{
    $date = $_GET['date'];
}

$attend_data = [];


if($date != "")
{
    $result_att = mysqli_query($conn,
        "SELECT * FROM attend WHERE attend_date='$date'"
    );

    while($row_att = mysqli_fetch_assoc($result_att))
    {
        $attend_data[$row_att['trainee_id']] = $row_att['attend_type'];
    }
}
?>

<!doctype html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Mark Attendance</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>
.content{
    padding:20px;
}
</style>

</head>

<body>

<?php include("auth.php"); ?>
<?php include("includes/navbar.php"); ?>
<?php include("./includes/sidebar.php"); ?>

<div class="content">

<h3 class="text-center">Mark Attendance</h3>

<div class="card shadow-sm p-4 mt-3">

<form id="attendanceForm">


<div class="mb-3">
    <label class="form-label">Select Date</label>

    <input type="date"
           id="attendance_date"
           class="form-control"
           value="<?php echo $date; ?>"
           max="<?php echo date('Y-m-d'); ?>"
           onchange="changeDate(this.value)"
           required>

    <?php if($date == "") { ?>
        
    <?php } ?>
</div>

<?php if($date != "") { ?>

<div class="table-responsive">

<table id="traineeTable" class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
    <th>Trainee</th>
    <th class="text-center">Present</th>
    <th class="text-center">Absent</th>
</tr>
</thead>

<tbody>

<?php
$result = mysqli_query($conn,"
    SELECT *,
    
    DATE_ADD(
        trainee_joineddate,
        INTERVAL trainee_duration MONTH
    ) AS end_date

    FROM trainee

    WHERE '$date' BETWEEN trainee_joineddate 
    AND DATE_ADD(
            trainee_joineddate,
            INTERVAL trainee_duration MONTH
        )

    ORDER BY trainee_name
");

while($row = mysqli_fetch_assoc($result))
{
    $tid = $row['trainee_id'];

    $saved_status = $attend_data[$tid] ?? null;
?>

<tr>

    <td>
        <?php echo $row['trainee_name']; ?>

        <input type="hidden"
               class="student_id"
               value="<?php echo $tid; ?>">
    </td>


    <td class="text-center">
        <input type="radio"
               name="status_<?php echo $tid; ?>"
               value="Present"
               <?php if($saved_status === "Present") echo "checked"; ?>>
    </td>


    <td class="text-center">
        <input type="radio"
               name="status_<?php echo $tid; ?>"
               value="Absent"
               <?php if($saved_status === "Absent") echo "checked"; ?>>
    </td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<br/>

<button type="submit" class="btn btn-primary w-100">
    Mark Attendance
</button>

<?php } ?>

</form>

</div>

</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>

function changeDate(date)
{
    if(date !== "")
    {
        window.location.href = "?date=" + date;
    }
}

let table;


$(document).ready(function () {

    if($('#traineeTable').length)
    {
        table = $('#traineeTable').DataTable({
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            ordering: true,
            searching: true,
            responsive: true
        });
    }

});


$("#attendanceForm").submit(function(e){

    e.preventDefault();

    let attendance = [];
    let isValid = true;
    let firstUnmarkedRow = null;

    table.rows().every(function () {

        let row = $(this.node());

        let student_id = row.find(".student_id").val();

        let selected = row.find("input[type='radio']:checked").val();

  
        if(!selected && isValid)
        {
            isValid = false;
            firstUnmarkedRow = row;
        }

        attendance.push({
            student_id: student_id,
            status: selected || ""
        });

    });


   if(attendance.length === 0)
{
    Swal.fire({
        icon: "error",
        title: "No Trainee Found",
        text: "There are no trainees available to mark attendance."
    });

    return;
}


if(!isValid)
{
    Swal.fire({
        icon: "warning",
        title: "Incomplete Attendance",
        text: "Please mark Present or Absent for all students."
    });

    if(firstUnmarkedRow)
    {
        $('html, body').animate({
            scrollTop: firstUnmarkedRow.offset().top - 100
        }, 500);
    }

    return;
}


    $.ajax({

        url: "save_attendance.php",

        type: "POST",

        data: {
            attendance_date: $("#attendance_date").val(),
            attendance: JSON.stringify(attendance)
        },

        success: function(response){

            if(response.trim() === "success")
            {
                Swal.fire(
                    "Success",
                    "Attendance Saved Successfully",
                    "success"
                );
            }
            else if(response.trim() === "error_future_date")
            {
                Swal.fire(
                    "Warning",
                    "Future dates are not allowed",
                    "warning"
                );
            }
            else
            {
                Swal.fire(
                    "Error",
                    "Failed to save attendance",
                    "error"
                );
            }

        }

    });

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

