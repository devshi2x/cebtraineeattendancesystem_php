<?php
include("auth.php");

include("./includes/connection.php");


$admin_id = $_SESSION['admin_id'];

$stmt = $conn->prepare("
    SELECT *
    FROM admin
    WHERE admin_id = ?
");

$stmt->bind_param("i", $admin_id);
$stmt->execute();

$result = $stmt->get_result();
$admin = $result->fetch_assoc();

$stmt->close();


$totalTrainees = 120;
$todayPresent = 95;
$todayAbsent = 25;

$attendanceRate = ($totalTrainees > 0)
    ? round(($todayPresent / $totalTrainees) * 100, 1)
    : 0;
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>CEB Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

.card i{
    font-size:22px;
}

#loadingOverlay{
    z-index:9999;
}

.fade-out{
    opacity:0;
    transition:opacity .4s ease;
    pointer-events:none;
}
</style>
</head>

<body>


<div id="loadingOverlay"
     class="position-fixed top-0 inset-s-0 w-100 h-100 d-flex justify-content-center align-items-center bg-white">

    <div class="text-center">
        <div class="spinner-border text-primary" role="status"></div>
        <div class="mt-2">Loading dashboard...</div>
    </div>

</div>

<?php include("includes/navbar.php"); ?>
<?php include("includes/sidebar.php"); ?>

<div class="content">


    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="mb-0">Dashboard</h3>

            <small class="text-muted">
                Welcome,
                <strong>
                    <?= htmlspecialchars($admin['admin_username']) ?>
                </strong>
            </small>
        </div>

        <a href="logout.php" class="btn btn-danger" id="logoutBtn">
    <i class="bi bi-box-arrow-right"></i>
    Logout
</a>

    </div>

   
    <div class="row g-3">

        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm p-3 text-center">
                <i class="bi bi-people text-primary"></i>
                <h6 class="mt-2">Total Employees</h6>
                <h3 id="totalTrainees"><?= $totalTrainees ?></h3>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm p-3 text-center">
                <i class="bi bi-person-check text-success"></i>
                <h6 class="mt-2">Today Present</h6>
                <h3 id="todayPresent"><?= $todayPresent ?></h3>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm p-3 text-center">
                <i class="bi bi-person-x text-danger"></i>
                <h6 class="mt-2">Today Absent</h6>
                <h3 id="todayAbsent"><?= $todayAbsent ?></h3>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm p-3 text-center">
                <i class="bi bi-graph-up text-warning"></i>
                <h6 class="mt-2">Attendance Rate</h6>
                <h3 id="attendanceRate"><?= $attendanceRate ?>%</h3>
            </div>
        </div>

    </div>


    <div class="row mt-4">

 
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm p-3">
                <h6>Today Attendance Overview</h6>
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

      
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm p-3">

                <h6 class="mb-3">Control Panel</h6>

                <p class="mb-1">
                    <i class="bi bi-calendar"></i>
                    <strong><?= date("l, d M Y") ?></strong>
                </p>

                <hr>

                <div class="d-flex justify-content-between">
                    <span>Total Employees</span>
                    <strong id="totalTrainees2"><?= $totalTrainees ?></strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Present</span>
                    <strong class="text-success" id="present2">
                        <?= $todayPresent ?>
                    </strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Absent</span>
                    <strong class="text-danger" id="absent2">
                        <?= $todayAbsent ?>
                    </strong>
                </div>

                <hr>

                <p class="mb-1">Attendance Progress</p>

                <div class="progress mb-3">
                    <div
                        id="attendanceProgress"
                        class="progress-bar bg-success"
                        role="progressbar"
                        style="width: <?= $attendanceRate ?>%;">

                        <?= $attendanceRate ?>%
                    </div>
                </div>

                <a href="mark_attendance.php" class="btn btn-primary w-100">
                    <i class="bi bi-check2-circle"></i>
                    Mark Attendance
                </a>

            </div>
        </div>

    </div>

</div>
<script>
const canvas = document.getElementById("attendanceChart");
const ctx = canvas.getContext("2d");

let chart = null;

function showNoData() {
    canvas.style.display = "none";

    // Prevent duplicate messages
    let existing = document.getElementById("noAttendanceMessage");
    if (!existing) {
        const message = document.createElement("div");
        message.id = "noAttendanceMessage";
        message.className = "text-center text-muted py-5";
        message.innerHTML = `
            <i class="bi bi-bar-chart fs-1"></i>
            <p class="mt-3 mb-0">No attendance data available for today.</p>
        `;
        canvas.parentElement.appendChild(message);
    }
}

function showChart(present, absent) {

    // Remove "No data" message if it exists
    const existing = document.getElementById("noAttendanceMessage");
    if (existing) existing.remove();

    canvas.style.display = "block";

    if (chart) {
        chart.destroy();
    }

    chart = new Chart(ctx, {
        type: "doughnut",
        data: {
            labels: ["Present", "Absent"],
            datasets: [{
                data: [present, absent],
                backgroundColor: [
                    "#198754",
                    "#dc3545"
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: "bottom"
                }
            }
        }
    });
}

let present = <?= $todayPresent ?>;
let absent = <?= $todayAbsent ?>;

if (present == 0 && absent == 0) {
    showNoData();
} else {
    showChart(present, absent);
}

const eventSource = new EventSource("attendance_sse.php");

let initialized = false;

eventSource.onmessage = function(event){

    const data = JSON.parse(event.data);

    if(!initialized){

        const overlay = document.getElementById("loadingOverlay");

        overlay.classList.add("fade-out");

        setTimeout(() => {
            overlay.style.display = "none";
        }, 400);

        initialized = true;
    }

    document.getElementById("totalTrainees").innerText = data.totalTrainees;
    document.getElementById("todayPresent").innerText = data.todayPresent;
    document.getElementById("todayAbsent").innerText = data.todayAbsent;
    document.getElementById("attendanceRate").innerText =
        data.attendanceRate + "%";

    document.getElementById("totalTrainees2").innerText =
        data.totalTrainees;

    document.getElementById("present2").innerText =
        data.todayPresent;

    document.getElementById("absent2").innerText =
        data.todayAbsent;

    const progress = document.getElementById("attendanceProgress");

    progress.style.width = data.attendanceRate + "%";
    progress.innerText = data.attendanceRate + "%";

  
    if (data.todayPresent == 0 && data.todayAbsent == 0) {
        if (chart) {
            chart.destroy();
            chart = null;
        }
        showNoData();
    } else {
        showChart(data.todayPresent, data.todayAbsent);
    }

};
</script>
<script>
document.getElementById("logoutBtn").addEventListener("click", function(e) {
    e.preventDefault();

    Swal.fire({
        title: "Logout?",
        text: "Are you sure you want to logout?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, logout",
        cancelButtonText: "Cancel"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "logout.php";
        }
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>