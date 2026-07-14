<nav class="navbar navbar-dark navbar-custom px-3 shadow-sm"
     style="background:#0f172a;">
    <div class="container-fluid">

       <span class="navbar-brand mb-0 h1">
    <?php echo isset($pageTitle) ? $pageTitle : "Dashboard"; ?>
</span>

        <div class="dropdown ms-auto">
            <a class="nav-link text-white dropdown-toggle d-flex align-items-center"
               href="#"
               role="button"
               data-bs-toggle="dropdown">

                <i class="bi bi-person-circle fs-4"></i>
            </a>

           
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="settings.php">Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
    <a class="dropdown-item text-danger" href="logout.php" id="logoutLink">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</li>
            </ul>
        </div>

    </div>
</nav>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const logoutLink = document.getElementById("logoutLink");

    if (logoutLink) {
        logoutLink.addEventListener("click", function (e) {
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
                    window.location.href = logoutLink.href;
                }
            });
        });
    }
});
</script>