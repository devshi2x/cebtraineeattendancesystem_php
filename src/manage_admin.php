<?php
include("./includes/connection.php");
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Manage Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
 <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet"
    />

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
<?php $pageTitle = "Manage Trainee"; ?>   
<?php include("auth.php");
$id = $_SESSION['admin_id'];
$result = mysqli_query($conn, "SELECT * FROM admin WHERE admin_id != $id");
include("includes/navbar.php"); 
?>
<?php include("./includes/sidebar.php"); ?>

<div class="content">

<h3>Manage Admin</h3>

<div class="card p-3 shadow-sm">

<table id="adminTable" class="table table-striped">
<thead class="table-dark">
<tr>
  <th>ID</th>
  <th>Username</th>
  <th>Action</th>
</tr>
</thead>

<tbody>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr id="row-<?php echo $row['admin_id']; ?>">

  <td><?php echo $row['admin_id']; ?></td>

  <td class="username"><?php echo $row['admin_username']; ?></td>

  <td>
    <button class="btn btn-warning btn-sm editBtn"
      data-id="<?php echo $row['admin_id']; ?>"
      data-username="<?php echo $row['admin_username']; ?>">
      Edit
    </button>

    <button class="btn btn-danger btn-sm deleteBtn"
      data-id="<?php echo $row['admin_id']; ?>">
      Delete
    </button>
  </td>

</tr>
<?php } ?>
</tbody>

</table>

</div>
</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function(){

  $('#adminTable').DataTable();


  $(document).on("click", ".editBtn", function(){

    let id = $(this).data("id");
    let username = $(this).data("username");

    Swal.fire({
      title: "Edit Admin",
      input: "text",
      inputValue: username,
      showCancelButton: true,
      confirmButtonText: "Update"
    }).then((result) => {

      if(result.isConfirmed){

        $.ajax({
          url: "update_admin.php",
          type: "POST",
          data: {
            id: id,
            username: result.value
          },

          success: function(res){

            if(res.trim() === "success"){

              $("#row-"+id+" .username").text(result.value);

           Swal.fire({
    icon: "success",
    title: "Updated!",
    text: "Username has been updated successfully.",
    timer: 1200,
    showConfirmButton: false
});

            } else {

              Swal.fire("Error", "Update failed", "error");
            }
          }
        });

      }

    });

  });


  $(document).ready(function(){

  let table = $('#adminTable').DataTable();

$(document).on("click", ".editBtn", function () {

    let id = $(this).data("id");
    let row = $("#row-" + id);

    let username = row.find(".username").text();

    Swal.fire({
        title: "Edit Admin",
        html: `
            <div class="mb-2 text-start">
                <label class="form-label">Username</label>
                <input id="swal-username" class="form-control" value="${username}">
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: "Update",
        preConfirm: () => {
            const username = document.getElementById("swal-username").value.trim();

            if (username === "") {
                Swal.showValidationMessage("You have to provide a username");
                return false;
            }

            return username;
        }
    }).then((result) => {

        if (!result.isConfirmed) return;

        $.ajax({
            url: "update_admin.php",
            type: "POST",
            data: {
                id: id,
                username: result.value
            },
            success: function (res) {

                if (res.trim() === "success") {

                    row.find(".username").text(result.value);
                    table.row(row).invalidate().draw(false);

                      Swal.fire({
    icon: "success",
    title: "Updated!",
    text: "Username has been updated successfully.",
    timer: 1200,
    showConfirmButton: false
});

                } else {
                    Swal.fire("Error", "Update failed", "error");
                }
            }
        });

    });

});


  $(document).on("click", ".deleteBtn", function(){

    let id = $(this).data("id");
    let row = $("#row-" + id);

    Swal.fire({
      title: "Are you sure?",
      text: "This admin will be deleted!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      confirmButtonText: "Yes, delete it!"
    }).then((result) => {

      if(result.isConfirmed){

        $.ajax({
          url: "delete_admin.php",
          type: "POST",
          data: { id: id },

          success: function(res){

            if(res.trim() === "success"){

              table.row(row).remove().draw(false);

              Swal.fire({
                icon: "success",
                title: "Deleted!",
                timer: 1200,
                showConfirmButton: false
              });

            } else {
              Swal.fire("Error", "Delete failed", "error");
            }

          }

        });

      }

    });

  });

});
});
</script>

</body>
</html>