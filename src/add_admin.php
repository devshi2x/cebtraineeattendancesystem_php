<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Add Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

<?php $pageTitle = "Add Admin"; ?>  
<?php include("auth.php");include("includes/navbar.php"); ?>
<?php include("./includes/sidebar.php"); ?>

<div class="content">

  <h3 class="text-center">Add Admin</h3>

  <div class="card shadow-sm p-4 mt-3 mx-auto" style="max-width: 500px;">

    <form id="adminForm">

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" placeholder="Enter the user name" id="username" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" placeholder="Enter password" id="password" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">
        Save Admin
      </button>

    </form>

  </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){

  $("#adminForm").submit(function(e){
    e.preventDefault();

    $.ajax({
      url: "save_admin.php",
      type: "POST",
      data: {
        username: $("#username").val(),
        password: $("#password").val()
      },

      success: function(response){

        if(response.trim() === "success"){

          Swal.fire({
            icon: "success",
            title: "Saved!",
            text: "Admin added successfully",
            timer: 1500,
            showConfirmButton: false
          });

          $("#adminForm")[0].reset();

        } else {

          Swal.fire({
            icon: "error",
            title: "Error",
            text: "Something went wrong!"
          });

        }

      }

    });

  });

});
</script>

</body>
</html>