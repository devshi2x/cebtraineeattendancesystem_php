<?php
include("./includes/connection.php");
$result = mysqli_query($conn, "SELECT * FROM trainee");
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Trainee List</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
</head>

<body>

<?php $pageTitle = "Manage Trainee"; ?> 
<?php include("auth.php");
include("includes/navbar.php"); ?>
<?php include("includes/sidebar.php"); ?>

<div class="content p-3">

<h3>Trainee Records</h3>

<table id="traineeTable" class="table table-striped">
<thead class="table-dark">
<tr>
  <th>Name</th>
  <th>Address</th>
  <th>Contact</th>
  <th>Email</th>
  <th>Joined Date</th>
  <th>Duration(Month)</th>
  <th>Action</th>
</tr>
</thead>

<tbody>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr id="row-<?php echo $row['trainee_id']; ?>">

  <td class="name"><?php echo $row['trainee_name']; ?></td>
  <td class="address"><?php echo $row['trainee_address']; ?></td>
  <td class="contact"><?php echo $row['trainee_contact']; ?></td>
  <td class="email"><?php echo $row['trainee_email']; ?></td>
  <td class="joined"><?php echo $row['trainee_joineddate']; ?></td>
  <td class="duration"><?php echo $row['trainee_duration']; ?></td>

  <td>
    <button class="btn btn-warning btn-sm editBtn"
      data-id="<?php echo $row['trainee_id']; ?>">
      Edit
    </button>

    <button class="btn btn-danger btn-sm deleteBtn"
      data-id="<?php echo $row['trainee_id']; ?>">
      Delete
    </button>
  </td>

</tr>
<?php } ?>
</tbody>
</table>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function(){

  let table = $('#traineeTable').DataTable();


  $(document).on("click", ".editBtn", function(){

    let id = $(this).data("id");
    let row = $("#row-" + id);

    let name = row.find(".name").text();
    let address = row.find(".address").text();
    let contact = row.find(".contact").text();
    let email = row.find(".email").text();
    let joined = row.find(".joined").text();
    let duration = parseInt(row.find(".duration").text()); // IMPORTANT

    Swal.fire({
      title: "Edit Trainee",
      width: 700,
      showCancelButton: true,
      confirmButtonText: "Update",
      confirmButtonColor: "#198754",
      cancelButtonColor: "#6c757d",

      html: `
        <form class="text-start">

          <div class="mb-2">
            <label class="form-label fw-semibold">Name</label>
            <input id="name" class="form-control" value="${name}">
          </div>

          <div class="mb-2">
            <label class="form-label fw-semibold">Address</label>
            <input id="address" class="form-control" value="${address}">
          </div>

          <div class="mb-2">
            <label class="form-label fw-semibold">Contact</label>
            <input id="contact" class="form-control" value="${contact}">
          </div>

          <div class="mb-2">
            <label class="form-label fw-semibold">Email</label>
            <input id="email" class="form-control" value="${email}">
          </div>

          <div class="mb-2">
            <label class="form-label fw-semibold">Joined Date</label>
            <input id="joined" type="date" class="form-control" value="${joined}">
          </div>

          <div class="mb-2">
            <label class="form-label fw-semibold">Duration (Months)</label>
            <select id="duration" class="form-select">
              ${Array.from({length: 12}, (_, i) => {
                let val = i + 1;
                return `<option value="${val}" ${val == duration ? "selected" : ""}>
                          ${val} Month${val > 1 ? "s" : ""}
                        </option>`;
              }).join("")}
            </select>
          </div>

        </form>
      `,

      preConfirm: () => {

    const name = $("#name").val().trim();
    const address = $("#address").val().trim();
    const contact = $("#contact").val().trim();
    const email = $("#email").val().trim();
    const joined = $("#joined").val();
    const duration = $("#duration").val();

    if (name === "") {
        Swal.showValidationMessage("Please enter the trainee name.");
        return false;
    }

    if (address === "") {
        Swal.showValidationMessage("Please enter the address.");
        return false;
    }

    if (contact === "") {
        Swal.showValidationMessage("Please enter the contact number.");
        return false;
    }

    if (email === "") {
        Swal.showValidationMessage("Please enter the email address.");
        return false;
    }

    if (joined === "") {
        Swal.showValidationMessage("Please select the joined date.");
        return false;
    }

    return {
        name,
        address,
        contact,
        email,
        joined_date: joined,
        duration
    };
}

    }).then((result) => {

      if(result.isConfirmed){

        $.ajax({
          url: "save_trainee.php",
          type: "POST",
          data: {
            id: id,
            ...result.value
          },

          success: function(res){

            if(res.trim() === "success"){

              Swal.fire("Updated!", "Record updated successfully", "success");

              row.find(".name").text(result.value.name);
              row.find(".address").text(result.value.address);
              row.find(".contact").text(result.value.contact);
              row.find(".email").text(result.value.email);
              row.find(".joined").text(result.value.joined_date);
              row.find(".duration").text(result.value.duration);

              table.row(row).invalidate().draw(false);

            } else {
              Swal.fire("Error", "Update failed", "error");
            }

          }

        });

      }

    });

  });


  $(document).on("click", ".deleteBtn", function(){

    let id = $(this).data("id");
    let row = $("#row-" + id);

    Swal.fire({
      title: "Are you sure?",
      text: "This will be deleted permanently",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      confirmButtonText: "Delete"
    }).then((result) => {

      if(result.isConfirmed){

        $.ajax({
          url: "delete_trainee.php",
          type: "POST",
          data: { id: id },

          success: function(res){

            if(res.trim() === "success"){

              table.row(row).remove().draw(false);

              Swal.fire("Deleted!", "Record has been deleted", "success");

            } else {
              Swal.fire("Error", "Delete failed", "error");
            }

          }

        });

      }

    });

  });

});
</script>

</body>
</html>