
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

<?php
include("auth.php");
include("includes/navbar.php");
include("./includes/sidebar.php");
?>

<div class="content">

    <h3 class="text-center">Issue Payment Form</h3>

    <div class="card shadow-sm p-4 mt-3">

        <form id="paymentForm">

         
            <div class="row mb-3">

         
                <div class="col-md-6">

                    <label class="form-label">Month</label>

                    <select id="month" class="form-control" required>

                        <option value="" selected>
                            Select Month
                        </option>

                        <option value="January">January</option>
                        <option value="February">February</option>
                        <option value="March">March</option>
                        <option value="April">April</option>
                        <option value="May">May</option>
                        <option value="June">June</option>
                        <option value="July">July</option>
                        <option value="August">August</option>
                        <option value="September">September</option>
                        <option value="October">October</option>
                        <option value="November">November</option>
                        <option value="December">December</option>

                    </select>

                </div>

          
                <div class="col-md-6">

                    <label class="form-label">Year</label>

                    <select id="year" class="form-control" required>

                        <option value="" selected>
                            Select Year
                        </option>

                        <?php
                        $current = date("Y");

                        for($y = $current; $y >= $current - 5; $y--)
                        {
                            echo "<option value='$y'>$y</option>";
                        }
                        ?>

                    </select>

                </div>

            </div>

       
            <div id="tableSection" style="display:none;">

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

                        <tbody id="traineeBody"></tbody>

                    </table>

                </div>

                <br/>

                <button type="submit" class="btn btn-success w-100">

                    <i class="bi bi-printer"></i>
                    Issue Payment Form

                </button>

            </div>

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

   $("#month, #year").on("change", function () {

    let month = $("#month").val();
    let year  = $("#year").val();

    if(month && year)
    {
        $.ajax({
            url: "get_trainees.php",
            type: "POST",
            data: {
                month: month,
                year: year
            },
            success: function(response){

                table.clear().destroy();

                $("#traineeBody").html(response);

                table = $('#traineeTable').DataTable({
                    pageLength: 25,
                    lengthMenu: [10,25,50,100],
                    ordering: true,
                    searching: true,
                    responsive: true
                });

                $("#tableSection").slideDown();
            }
        });
    }
    else
    {
        $("#tableSection").slideUp();
    }

});

});



$("#paymentForm").submit(function(e){

    e.preventDefault();

    let selected = [];

    $('#traineeTable')
    .find('.trainee_checkbox:checked')
    .each(function () {

        selected.push($(this).val());

    });

    let month = $("#month").val();
    let year = $("#year").val();

   
    if(month === "" || year === "")
    {
        Swal.fire(
            "Warning",
            "Please select Month and Year",
            "warning"
        );

        return;
    }


    if(selected.length === 0)
    {
        Swal.fire(
            "Warning",
            "Please select at least one trainee",
            "warning"
        );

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

                Swal.fire(
                    "Success",
                    "Payment Forms Generated Successfully",
                    "success"
                );

             
                $("#paymentForm")[0].reset();

               
                $("#tableSection").slideUp();

             
                $(".trainee_checkbox").prop("checked", false);

                $("#selectAll").prop("checked", false);

            }
            else
            {
                Swal.fire(
                    "Error",
                    response,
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

