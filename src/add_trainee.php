<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>CEB Add Trainee</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</head>

<body>


<?php $pageTitle = "Add Trainee"; ?> 

<?php include("auth.php");
include("includes/navbar.php"); 
?> 
<?php include("./includes/sidebar.php"); ?>


<div class="content">

  <h3 class="text-center">Add Trainee</h3>

  <div class="card shadow-sm p-4 mt-3">

   <form id="traineeForm">

  <div class="row">


    <div class="col-md-6">

      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" id="name" placeholder="Enter the trainee name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Contact (+94)</label>
        <input type="tel" id="contact" class="form-control" placeholder="Enter contact number" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" id="email" placeholder="Enter the trainee email"class="form-control">
      </div>

    </div>

  
    <div class="col-md-6">

      <div class="mb-3">
        <label class="form-label">Joined Date</label>
        <input type="date" id="joined_date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Duration (Month)</label>

      <select class="form-select" id="duration" required>
  <option value="" disabled selected>Select duration</option>

  <?php for($i=1;$i<=12;$i++){ ?>
    <option value="<?php echo $i; ?>">
      <?php echo $i; ?> Month
    </option>
  <?php } ?>

  <option value="custom">Other (Custom)</option>
</select>

<div class="mb-3" id="customDurationBox" style="display:none;">
   <br/>
  <label class="form-label">Custom Duration (Months)</label>
  <input type="number" id="custom_duration" name="duration_custom" class="form-control" min="1" placeholder="Enter months (e.g. 24, 48)">
</div>

      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea id="address" placeholder="State your address" class="form-control" rows="3" required></textarea>
      </div>

    </div>

    
    <div class="col-12">
      <button type="submit" class="btn btn-primary w-100 mt-2">
        Add Trainee
      </button>
    </div>

  </div>

</form>

  </div>

</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
$("#duration").on("change", function () {
  if ($(this).val() === "custom") {
    $("#customDurationBox").show();
  } else {
    $("#customDurationBox").hide();
    $("#custom_duration").val("");
  }
});

  $("#traineeForm").submit(function (e) {
    e.preventDefault();

  
    let name = $("#name").val().trim();
    let contact = $("#contact").val().trim();
    let email = $("#email").val().trim();
    let joined_date = $("#joined_date").val();

   
    if (name === "" || contact === "" || joined_date === "" || address === "") {
      Swal.fire({
        icon: "warning",
        title: "Missing Fields",
        text: "Name, Contact and Joined Date and Address are required"
      });
      return;
    }

   let duration = $("#duration").val();

if (duration === "custom") {
  duration = $("#custom_duration").val().trim();

  if (duration === "" || duration <= 0) {
    Swal.fire({
      icon: "warning",
      title: "Invalid Duration",
      text: "Please enter a valid custom duration"
    });
    return;
  }
}

    if (!/^\d{9}$/.test(contact)) {
      Swal.fire({
        icon: "error",
        title: "Invalid Contact",
        text: "Contact must be exactly 9 digits"
      });
      return;
    }

    if (email !== "") {
      email = email.toLowerCase();

      let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        Swal.fire({
          icon: "error",
          title: "Invalid Email",
          text: "Please enter a valid email address"
        });
        return;
      }
    }

    let today = new Date();
    let joined = new Date(joined_date);

    if (isNaN(joined.getTime())) {
      Swal.fire({
        icon: "error",
        title: "Invalid Date",
        text: "Please select a valid joined date"
      });
      return;
    }

    if (joined > today) {
      Swal.fire({
        icon: "warning",
        title: "Invalid Date",
        text: "Joined date cannot be in the future"
      });
      return;
    }

    $.ajax({
      url: "add_traineescript.php",
      type: "POST",
      data: {
        name: name,
        contact: contact,
        email: email,
        joined_date: joined_date,
        duration: duration,
        address: $("#address").val().trim()
      },

      success: function (response) {

        if (response.trim() === "success") {

  Swal.fire({
    icon: "success",
    title: "Saved!",
    text: "Trainee added successfully",
    timer: 1500,
    showConfirmButton: false
  });

  $("#traineeForm")[0].reset();


  $("#customDurationBox").hide();


  $("#custom_duration").val("");

}
      }
    });

  });

});
</script>

</body>
</html>