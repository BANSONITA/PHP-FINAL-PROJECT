<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $attendance_date = $_POST['attendance_date'];

    foreach($_POST['teacher_id'] as $teacher_id){

        $teacher_id=(int)$teacher_id;

        $check_in=mysqli_real_escape_string($conn,$_POST['check_in'][$teacher_id]);

        $check_out=mysqli_real_escape_string($conn,$_POST['check_out'][$teacher_id]);

        $status=mysqli_real_escape_string($conn,$_POST['status'][$teacher_id]);

        mysqli_query($conn,"
            INSERT INTO tbl_attendance
            (teacher_id,attendance_date,check_in,check_out,status)
            VALUES
            ('$teacher_id','$attendance_date','$check_in','$check_out','$status')
        ");
    }

    header("Location: report.php");
    exit();

}

header("Location: take_attendance.php");
exit();