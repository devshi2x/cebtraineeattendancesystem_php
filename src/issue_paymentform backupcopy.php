<?php
include("./includes/connection.php");
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Issue Payment Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
</head>

<body>

<?php include("auth.php");
include("includes/navbar.php"); ?>
<?php include("./includes/sidebar.php"); ?>

<div class="content">

<h3 class="text-center">Issue Payment Form</h3>

<div class="card shadow-sm p-4 mt-3">

<form id="paymentForm">

<div class="row mb-3">

    <div class="col-md-6">
        <label class="form-label">Month</label>
        <select id="month" class="form-control" required>
            <option value="">Select Month</option>
            <option>January</option>
            <option>February</option>
            <option>March</option>
            <option>April</option>
            <option>May</option>
            <option>June</option>
            <option>July</option>
            <option>August</option>
            <option>September</option>
            <option>October</option>
            <option>November</option>
            <option>December</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Year</label>
        <select id="year" class="form-control" required>
            <?php
            $current = date("Y");
            for($y = $current; $y >= $current-5; $y--)
            {
                echo "<option>$y</option>";
            }
            ?>
        </select>
    </div>

</div>

<div class="table-responsive">
<table id="traineeTable" class="table table-bordered">

<thead>
<tr>
    <th width="50">
        <input type="checkbox" id="selectAll">
    </th>
    <th>Trainee Name</th>
</tr>
</thead>

<tbody>

<?php
$result = mysqli_query($conn,"SELECT * FROM trainee ORDER BY trainee_name");

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td class="text-center">
        <input type="checkbox"
               class="trainee_checkbox"
               value="<?php echo $row['trainee_id']; ?>">
    </td>

    <td>
        <?php echo $row['trainee_name']; ?>
    </td>
</tr>

<?php } ?>

</tbody>
</table>
</div>

<br/>

<button type="submit" class="btn btn-success w-100">
    <i class="bi bi-printer"></i> Issue Payment Form
</button>

</form>

</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>

let table;

$(document).ready(function () {

    table = $('#traineeTable').DataTable({
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        ordering: true,
        searching: true,
        responsive: true
    });

    $("#selectAll").on("click", function () {
        $(".trainee_checkbox").prop("checked", this.checked);
    });

});

$("#paymentForm").submit(function(e){

    e.preventDefault();

    let selected = [];

    $('#traineeTable').find('.trainee_checkbox:checked').each(function () {
        selected.push($(this).val());
    });

    let month = $("#month").val();
    let year = $("#year").val();

    if(month === "" || year === "")
    {
        Swal.fire("Warning", "Please select Month and Year", "warning");
        return;
    }

    if(selected.length === 0)
    {
        Swal.fire("Warning", "Please select at least one trainee", "warning");
        return;
    }

    $.ajax({
        url: "script_issuepaymentform.php",
        type: "POST",
        data: {
            trainees: JSON.stringify(selected),
            monthname: month,
            yearname: year
        },
        success: function(response){

            if(response.trim() === "success")
            {
                Swal.fire("Success", "Payment Forms Generated Successfully", "success");
                $("#paymentForm")[0].reset();
            }
            else
            {
                Swal.fire("Error", response, "error");
            }

        }
    });

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>