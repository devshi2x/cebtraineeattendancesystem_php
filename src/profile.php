<?php
include("auth.php");
include("./includes/connection.php");


if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "change_name") {

    $admin_id = $_SESSION['admin_id'];
    $new_name = trim($_POST["name"] ?? "");
    $current_password = $_POST["current_password"] ?? "";

    if (empty($new_name) || empty($current_password)) {
        $_SESSION["error"] = "All name or password fields are required.";
        header("Location: profile.php");
        exit();
    }

   
    $stmt = $conn->prepare("
        SELECT admin_password
        FROM admin
        WHERE admin_id = ?
    ");

    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin_check = $result->fetch_assoc();
    $stmt->close();

    if (!$admin_check || !password_verify($current_password, $admin_check["admin_password"])) {
        $_SESSION["error"] = "Incorrect password.";
        header("Location: profile.php");
        exit();
    }

    $stmt = $conn->prepare("
        UPDATE admin
        SET admin_username = ?
        WHERE admin_id = ?
    ");

    $stmt->bind_param("si", $new_name, $admin_id);

    if ($stmt->execute()) {
        $_SESSION["success"] = "Name updated successfully.";

        $_SESSION["admin_username"] = $new_name;
    } else {
        $_SESSION["error"] = "Failed to update name.";
    }

    $stmt->close();

    header("Location: profile.php");
    exit();
}


$admin_id = $_SESSION['admin_id'];

$stmt = $conn->prepare("
    SELECT admin_id, admin_username, created_at
    FROM admin
    WHERE admin_id = ?
    LIMIT 1
");

$stmt->bind_param("i", $admin_id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

$stmt->close();

if (!$row) {
    session_destroy();
    header("Location: ../index.php");
    exit();
}


$admin = [
    "id"     => $row["admin_id"],
    "name"   => $row["admin_username"],
    "role"   => "Admin",
    "joined" => $row["created_at"]
];


$success = $_SESSION["success"] ?? "";
$error   = $_SESSION["error"] ?? "";

unset($_SESSION["success"], $_SESSION["error"]);
?>

<!doctype html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CEB Admin Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.content{
    margin-left:250px;
    padding:20px;
}
@media(max-width:768px){
    .content{ margin-left:0; }
}
.profile-card{
    border-radius:12px;
}
.avatar{
    width:90px;
    height:90px;
    border-radius:50%;
    background:#0d6efd;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    font-weight:bold;
    margin:auto;
}
</style>

</head>

<body>

<?php include("includes/navbar.php"); ?>
<?php include("includes/sidebar.php"); ?>

<div class="content">

<h3 class="mb-4">Admin Profile</h3>

<div class="row">

<div class="col-lg-4 mb-3">

    <div class="card shadow-sm p-3 text-center profile-card">

        <div class="avatar mb-3">
            <?= strtoupper(substr($admin["name"], 0, 1)) ?>
        </div>

        <h5><?= htmlspecialchars($admin["name"]) ?></h5>

        <p class="text-muted"><?= htmlspecialchars($admin["role"]) ?></p>

        <hr>

        <p class="mb-0">
            <i class="bi bi-calendar"></i>
            <strong>Joined:</strong>
            <?= htmlspecialchars($admin["joined"]) ?>
        </p>

    </div>

</div>

<div class="col-lg-8">

<div class="card shadow-sm p-4">

<h5 class="mb-4">Edit Profile</h5>

<form method="POST" id="nameForm" class="mb-4">

    <input type="hidden" name="action" value="change_name">
    <input type="hidden" name="current_password" id="name_current_password">

    <label class="form-label">Name</label>

    <div class="input-group">

        <input type="text"
               name="name"
               class="form-control"
               value="<?= htmlspecialchars($admin['name']) ?>"
               required>

        <button type="button" class="btn btn-primary" id="changeNameBtn">
            <i class="bi bi-pencil-square"></i> Change Name
        </button>

    </div>
</form>

<hr>

<form method="POST" action="change_password.php">

    <div class="mb-3">
        <label class="form-label">Current Password</label>
        <input type="password" placeholder = "Enter the current password" name="current_password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">New Password</label>
        <input type="password"  placeholder = "Enter the new password" name="new_password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-warning w-100">
        <i class="bi bi-key"></i> Update Password
    </button>

</form>

</div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('changeNameBtn').addEventListener('click', function () {

    Swal.fire({
        title: 'Verify Password',
        input: 'password',
        inputPlaceholder: 'Enter current password',
        showCancelButton: true,
        confirmButtonText: 'Verify',
        preConfirm: (value) => {

            if (!value) {
                Swal.showValidationMessage("Password required");
            }

            return value;
        }
    }).then((result) => {

        if (result.isConfirmed) {

            document.getElementById('name_current_password').value = result.value;
            document.getElementById('nameForm').submit();
        }
    });

});
</script>

<?php if (!empty($success)): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: <?= json_encode($success) ?>,
    timer: 2000,
    showConfirmButton: false
});
</script>
<?php endif; ?>

<?php if (!empty($error)): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: <?= json_encode($error) ?>
});
</script>
<?php endif; ?>

</body>
</html>