<?php

include("auth.php");
include("includes/connection.php");


if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete_account") {



    $admin_id = $_SESSION['admin_id'];
    $current_password = $_POST["current_password"] ?? "";

    if (empty($current_password)) {
        $_SESSION["error"] = "Password field is empty.";
        header("Location: settings.php");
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
        header("Location: settings.php");
        exit();
    }

        $stmt = $conn->prepare("DELETE FROM admin WHERE admin_id = ?");

        if ($stmt) {

            $stmt->bind_param("i",$admin_id);

            if ($stmt->execute()) {
                $_SESSION["success"] = "Account deleted successfully.";
            } else {
                $_SESSION["error"] = "Failed to Delete account.";
            }
            
            $stmt->close();
          
            

        } else {

            $_SESSION["error"] = "Database error.";
        }
    

    header("Location: " . $_SERVER["PHP_SELF"]);
    session_destroy();
    header("Location:../index.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "update_payment") {

    $payment_amount = trim($_POST["payment_amount"] ?? "");

    $admin_id = $_SESSION['admin_id'];
    $current_password = $_POST["current_password"] ?? "";

    if (empty($current_password)) {
        $_SESSION["error"] = "Payment field is empty.";
        header("Location: settings.php");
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
        header("Location: settings.php");
        exit();
    }



    if ($payment_amount === "" || !is_numeric($payment_amount)) {

        $_SESSION["error"] = "Please enter a valid payment amount.";

    } else {

        $stmt = $conn->prepare("UPDATE settings SET payment_amount = ?");

        if ($stmt) {

            $stmt->bind_param("d", $payment_amount);

            if ($stmt->execute()) {
                $_SESSION["success"] = "Payment amount updated successfully.";
            } else {
                $_SESSION["error"] = "Failed to update payment amount.";
            }

            $stmt->close();

        } else {

            $_SESSION["error"] = "Database error.";
        }
    }

    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}


$payment_amount = "";

$stmt = $conn->prepare("SELECT payment_amount FROM settings LIMIT 1");

if ($stmt) {

    $stmt->execute();
    $stmt->bind_result($payment_amount);
    $stmt->fetch();
    $stmt->close();
}


$success = $_SESSION["success"] ?? "";
$error   = $_SESSION["error"] ?? "";

unset($_SESSION["success"], $_SESSION["error"]);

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


$admin = [
    "name"   => $row['admin_username'],
    "role"   => "Admin",
    "joined" => $row['created_at']
];
?>
<!doctype html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CEB Admin Settings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.content{
    margin-left:250px;
    padding:20px;
}
@media(max-width:768px){
    .content{
        margin-left:0;
    }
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

<h3 class="mb-4">Admin Settings</h3>

<div class="row">


<div class="col-lg-4 mb-3">

    <div class="card shadow-sm p-3 text-center profile-card">

        <div class="avatar mb-3">
            <?= strtoupper(substr($admin["name"],0,1)) ?>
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

<form method="POST" id="paymentForm">

    <input type="hidden" name="action" id="action" value="">
    <input
        type="hidden"
        name="current_password"
        id="current_password"
    >

    <label class="form-label">Payment (Rs.)</label>

    <div class="input-group">

        <input
            type="number"
            name="payment_amount"
            class="form-control"
            placeholder="Enter valid payment amount"
            value="<?= htmlspecialchars($payment_amount) ?>"
            min="0"
            step="0.01"
            required
        >

        <button
            type="button"
            class="btn btn-primary"
            id="changePaymentBtn"
        >
            <i class="bi bi-pencil-square"></i>
            Change
        </button>

    </div>

    <hr>

    <p>Other options</p>

    <button
        type="button"
        class="btn btn-danger"
        id="deleteAccountBtn"
    >
        <i class="bi bi-trash3"></i>
        Delete Account
    </button>

</form>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>


document.getElementById('changePaymentBtn').addEventListener('click', function () {

    Swal.fire({
        title: 'Verify Password',
        input: 'password',
        inputPlaceholder: 'Enter current password',
        showCancelButton: true,
        confirmButtonText: 'Verify',
        preConfirm: (value) => {
            if (!value) Swal.showValidationMessage('Password required');
            return value;
        }
    }).then((result) => {

        if (result.isConfirmed) {
            document.getElementById('action').value = 'update_payment';
            document.getElementById('current_password').value = result.value;
            document.getElementById('paymentForm').submit();
        }
    });
});

document.getElementById('deleteAccountBtn').addEventListener('click', function () {

    Swal.fire({
        title: 'Verify Password',
        input: 'password',
        html: `
        <div style="text-align:left;font-size:14px;color:#545454;">
            <p><strong>Warning:</strong> This action is irreversible.</p>
            <ul>
                <li>All saved data will be removed.</li>
                <li>You cannot undo this action.</li>
            </ul>
        </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Delete',
        inputPlaceholder: 'Enter current password',
        preConfirm: (value) => {
            if (!value) Swal.showValidationMessage('Password required');
            return value;
        }
    }).then((result) => {

        if (result.isConfirmed) {
            document.getElementById('action').value = 'delete_account';
            document.getElementById('current_password').value = result.value;
            document.getElementById('paymentForm').submit();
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