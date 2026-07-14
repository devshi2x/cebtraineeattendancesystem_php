<style>
body{
    overflow-x:hidden;
    background:#f8fafc;
}

.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:#0f172a;
    color:#fff;
    overflow-y:auto;
    box-shadow:4px 0 20px rgba(0,0,0,.15);
    z-index:1000;
}


.logo-section{
    text-align:center;
    padding:25px 15px;
    background:linear-gradient(135deg,#1e293b,#0f172a);
    border-bottom:1px solid rgba(255,255,255,.08);
}

.sidebar-logo{
    width:90px;
    height:90px;
    object-fit:contain;
    margin-bottom:10px;
}

.brand{
    font-size:20px;
    font-weight:700;
    color:#fff;
    letter-spacing:1px;
}


.menu-link{
    display:flex;
    align-items:center;
    gap:12px;
    margin:6px 12px;
    padding:12px 15px;
    color:#cbd5e1;
    text-decoration:none;
    border-radius:12px;
    transition:.3s;
}

.menu-link:hover{
    background:#1e293b;
    color:#fff;
    transform:translateX(5px);
}

.menu-link i{
    font-size:18px;
}


.submenu{
    margin:0 15px 10px;
}

.submenu a{
    display:block;
    color:#94a3b8;
    text-decoration:none;
    padding:10px 15px 10px 50px;
    border-radius:10px;
    transition:.3s;
    font-size:14px;
}

.submenu a:hover{
    background:#1e293b;
    color:#fff;
}



.sidebar-footer{
    text-align:center;
    color:#94a3b8;
    font-size:14px;
    padding:18px 10px;
    margin-top:100px;
    border-top:1px solid rgba(255,255,255,.08);
}


.content{
    margin-left:260px;
    padding:25px;
}


.mobile-menu-btn{
    position:fixed;
    top:3px;
    left:0px;
    z-index:1100;
}


.offcanvas{
    background:#0f172a !important;
}

.offcanvas-header{
    border-bottom:1px solid rgba(255,255,255,.08);
}


@media(max-width:768px){

    .sidebar{
        display:none;
    }

    .content{
        margin-left:0;
        padding-top:70px;
    }

    .sidebar-logo{
        width:70px;
        height:70px;
    }
}

</style>



<button class="btn btn-dark d-md-none mobile-menu-btn"
        data-bs-toggle="offcanvas"
        data-bs-target="#mobileSidebar">

    <i class="bi bi-list fs-4"></i>

</button>




<div class="sidebar d-none d-md-block" id="sidebarAccordion">


    <div class="logo-section">

        <img src="../assets/ceblogo.png"
             alt="Logo"
             class="sidebar-logo">

        <div class="brand">
            CEB<br>
            Labour Distribution System
        </div>

    </div>



    <a class="menu-link" href="dashboard.php">

        <i class="bi bi-speedometer2"></i>
        Dashboard

    </a>



    <a class="menu-link"
       data-bs-toggle="collapse"
       href="#traineeMenu">

        <i class="bi bi-people"></i>
        Trainee

    </a>


    <div class="collapse submenu"
         id="traineeMenu"
         data-bs-parent="#sidebarAccordion">

        <a href="add_trainee.php">Add Trainee</a>
        <a href="manage_trainee.php">Manage Trainee</a>

    </div>




    <a class="menu-link"
       data-bs-toggle="collapse"
       href="#adminMenu">

        <i class="bi bi-person-gear"></i>
        Admin

    </a>


    <div class="collapse submenu"
         id="adminMenu"
         data-bs-parent="#sidebarAccordion">

        <a href="add_admin.php">Add Admin</a>
        <a href="manage_admin.php">Manage Admin</a>

    </div>





    <a class="menu-link"
       data-bs-toggle="collapse"
       href="#attendanceMenu">

        <i class="bi bi-calendar-check"></i>
        Attendance

    </a>


    <div class="collapse submenu"
         id="attendanceMenu"
         data-bs-parent="#sidebarAccordion">

        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="view_attendance.php">View Attendance</a>
        <a href="report_attendance.php">Attendance Report</a>

    </div>





    <a class="menu-link" href="issue_paymentform.php">

        <i class="bi bi-printer"></i>
        Issue Payment Form

    </a>



  


</div>




<div class="offcanvas offcanvas-start text-bg-dark"
     tabindex="-1"
     id="mobileSidebar">


    <div class="offcanvas-header flex-column position-relative">


        <img src="assets/images/logo.png"
             alt="Logo"
             class="sidebar-logo mb-2">


        <h5 class="fw-bold text-white">
            ADMIN PANEL
        </h5>


        <button type="button"
                class="btn-close btn-close-white position-absolute top-0 inset-e-0 m-3"
                data-bs-dismiss="offcanvas">
        </button>


    </div>




    <div class="offcanvas-body" id="mobileSidebarAccordion">


        <a class="menu-link text-white" href="dashboard.php">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>



        <a class="menu-link text-white"
           data-bs-toggle="collapse"
           href="#mTrainee">

            <i class="bi bi-people"></i>
            Trainee

        </a>


        <div class="collapse submenu"
             id="mTrainee"
             data-bs-parent="#mobileSidebarAccordion">

            <a href="add_trainee.php">Add Trainee</a>
            <a href="manage_trainee.php">Manage Trainee</a>

        </div>




        <a class="menu-link text-white"
           data-bs-toggle="collapse"
           href="#mAdmin">

            <i class="bi bi-person-gear"></i>
            Admin

        </a>


        <div class="collapse submenu"
             id="mAdmin"
             data-bs-parent="#mobileSidebarAccordion">

            <a href="add_admin.php">Add Admin</a>
            <a href="manage_admin.php">Manage Admin</a>

        </div>




        <a class="menu-link text-white"
           data-bs-toggle="collapse"
           href="#mAttendance">

            <i class="bi bi-calendar-check"></i>
            Attendance

        </a>


        <div class="collapse submenu"
             id="mAttendance"
             data-bs-parent="#mobileSidebarAccordion">

            <a href="mark_attendance.php">Mark Attendance</a>
            <a href="view_attendance.php">View Attendance</a>
            <a href="report_attendance.php">Attendance Report</a>

        </div>




        <a class="menu-link text-white" href="issue_paymentform.php">

            <i class="bi bi-printer"></i>
            Issue Payment Form

        </a>



        



    </div>

</div>