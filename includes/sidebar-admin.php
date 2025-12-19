<aside>
    <nav class="sidenav">
        <div class="nav-tabs">
            <div class="profile-img">
                <div class="img-overlay"></div>
                <img src="<?= $employee['profile_photo'] ?>" id="profile-image" alt="profile-img"
                    onerror="this.onerror=null; this.src='assets/images/profile-picture.png';">
                <i class="fa-solid fa-camera"></i>
            </div>
            <div class="profile-head">
                <h4><?= $employee['name'] ?></h4>
                <!-- <h5>Emp Id: <?= $employee['emp_id'] ?></h5> -->
            </div>
            <a href="dashboard-admin" class="tab">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>
            <a href="manage-user" class="tab">
                <i class="fa-solid fa-user"></i> Manage User
            </a>
            <a href="manage-client" class="tab">
                <i class="fa-solid fa-user"></i> Manage Client
            </a>
            <a href="calendar" class="tab">
                <i class="fa-solid fa-calendar-days"></i> Calendar
            </a>
            <a href="profile" class="tab">
                <i class="fa-solid fa-user"></i> My Profile
            </a>
            <!-- <a href="report" class="tab">
                    <i class="fa-solid fa-clipboard-list"></i> Report
                </a> -->
            <a class="tab" id="logout-link">
                <i class="fa-solid fa-right-from-bracket"></i> Log Out
            </a>
        </div>
    </nav>
</aside>