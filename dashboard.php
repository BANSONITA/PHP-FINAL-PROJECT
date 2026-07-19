<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include 'config/connection.php';

// ===========================
// Total Teachers
// ===========================
$sqlTeacher = "SELECT COUNT(*) AS total FROM tbl_teacher";
$resultTeacher = mysqli_query($conn, $sqlTeacher);
$teacher = mysqli_fetch_assoc($resultTeacher);

// ===========================
// Present Today (FIXED LOGIC)
// ===========================
$sqlPresent = "SELECT COUNT(DISTINCT teacher_id) AS total
               FROM tbl_attendance
               WHERE DATE(attendance_date) = CURDATE()
               AND status='Present'";

$resultPresent = mysqli_query($conn, $sqlPresent);
$present = mysqli_fetch_assoc($resultPresent);

// ===========================
// Overtime
// ===========================
$sqlOvertime = "SELECT COUNT(*) AS total FROM tbl_overtime";
$resultOvertime = mysqli_query($conn, $sqlOvertime);
$overtime = mysqli_fetch_assoc($resultOvertime);

// ===========================
// Total Attendance Reports Today (FIXED LOGIC)
// ===========================
// កែត្រង់នេះ៖ ថែមលក្ខខណ្ឌថ្ងៃខែ ដើម្បីរាប់រាល់ទិន្នន័យវត្តមានទាំងអស់ (ទោះមក ច្បាប់ ឬអវត្តមាន) តែគិតក្នុងថ្ងៃនេះប៉ុណ្ណោះ
$sqlReport = "SELECT COUNT(*) AS total 
              FROM tbl_attendance 
              WHERE DATE(attendance_date) = CURDATE()";
$resultReport = mysqli_query($conn, $sqlReport);
$report = mysqli_fetch_assoc($resultReport);

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<div class="main">

    <div class="topbar">

        <h3>Dashboard</h3>

        <!-- <div>
            <button onclick="darkMode()" class="btn btn-dark">
                🌙
            </button>
        </div> -->

        <div class="profile">
            <img src="assets/images/profile.png" width="45">
        </div>

    </div>

    <div class="content">

        <div class="row">

            <!-- Total Teachers -->
            <div class="col-md-3 mb-3">
                <a href="/teacher_attendance/Attendance/list.php" style="text-decoration:none;">
                    <div class="card-box bg1 text-white p-4 rounded shadow">
                        <h5>Total Teachers</h5>
                        <h2><?php echo $teacher['total']; ?></h2>
                    </div>
                </a>
            </div>

            <!-- Present -->
            <!-- Present -->
                    <div class="col-md-3 mb-3">
                        <a href="/teacher_attendance/attendance/present.php" style="text-decoration:none;">
                            <div class="card-box bg2 text-white p-4 rounded shadow">
                                <h5>Present Today</h5>
                                <h2><?php echo $present['total']; ?></h2>
                            </div>
                        </a>
                    </div>

            <!-- Overtime -->
            <div class="col-md-3 mb-3">
                <a href="/teacher_attendance/overtime/add.php" style="text-decoration:none;">
                    <div class="card-box bg3 text-white p-4 rounded shadow">
                        <h5>Overtime</h5>
                        <h2><?php echo $overtime['total']; ?></h2>
                    </div>
                </a>
            </div>

            <!-- Reports -->
            <div class="col-md-3 mb-3">
                <a href="/teacher_attendance/attendance/reports.php" style="text-decoration:none;">
                    <div class="card-box bg4 text-white p-4 rounded shadow">
                        <h5>Attendance Reports</h5>
                        <h2><?php echo $report['total']; ?></h2>
                    </div>
                </a>
            </div>

        </div>

    </div>

</div>

<?php
include 'layout/footer.php';
?>