<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $attendance_date = mysqli_real_escape_string($conn, $_POST['attendance_date']);
    $teacher_ids = $_POST['teacher_id'];
    $check_ins = $_POST['check_in'];
    $check_outs = $_POST['check_out'];
    $statuses = $_POST['status'];

    foreach ($teacher_ids as $teacher_id) {
        $teacher_id = mysqli_real_escape_string($conn, $teacher_id);
        $check_in = mysqli_real_escape_string($conn, $check_ins[$teacher_id]);
        $check_out = mysqli_real_escape_string($conn, $check_outs[$teacher_id]);
        $status = mysqli_real_escape_string($conn, $statuses[$teacher_id]);

        $query = "INSERT INTO tbl_attendance (teacher_id, attendance_date, check_in, check_out, status) 
                  VALUES ('$teacher_id', '$attendance_date', '$check_in', '$check_out', '$status')";
                  
        mysqli_query($conn, $query);
    }

    // === កែប្រែត្រង់ចំណុចនេះ ===
    // ថយក្រោយ ១ folder រួចចូលទៅកាន់ទំព័រ report.php នៅក្នុង folder Attendance វិញ
    header("Location: ../attendance/reports.php"); 
    exit();

} else {
    // កែប្រែត្រង់ចំណុចនេះដូចគ្នា ឱ្យថយក្រោយទៅរកទំព័រ take_attendance.php
    header("Location: ../Attendance/take_attendance.php");
    exit();
}
?>