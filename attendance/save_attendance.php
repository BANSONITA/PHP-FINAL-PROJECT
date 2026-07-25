<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $attendance_date = mysqli_real_escape_string($conn, $_POST['attendance_date']);

    $teacher_ids = $_POST['teacher_id'];
    $check_ins = $_POST['check_in'];
    $check_outs = $_POST['check_out'];

    foreach ($teacher_ids as $teacher_id) {

        $teacher_id = mysqli_real_escape_string($conn, $teacher_id);

        $check_in = trim($check_ins[$teacher_id]);
        $check_out = trim($check_outs[$teacher_id]);

        // ==========================
        // AUTO STATUS
        // ==========================

        if (empty($check_in)) {

            $status = "Absent";

        } else {

            $checkInTime = strtotime($check_in);

            $presentTime = strtotime("08:00");

            $lateTime = strtotime("08:30");

            if ($checkInTime <= $presentTime) {

                $status = "Present";

            } elseif ($checkInTime <= $lateTime) {

                $status = "Late";

            } else {

                $status = "Absent";
            }
        }

        $check_in = mysqli_real_escape_string($conn, $check_in);
        $check_out = mysqli_real_escape_string($conn, $check_out);
        $status = mysqli_real_escape_string($conn, $status);

        // បង្ការការកត់ត្រាស្ទួនថ្ងៃដដែល
        $check = mysqli_query($conn,"
            SELECT id
            FROM tbl_attendance
            WHERE teacher_id='$teacher_id'
            AND attendance_date='$attendance_date'
        ");

        if(mysqli_num_rows($check) > 0){

            mysqli_query($conn,"
                UPDATE tbl_attendance
                SET
                    check_in='$check_in',
                    check_out='$check_out',
                    status='$status'
                WHERE teacher_id='$teacher_id'
                AND attendance_date='$attendance_date'
            ");

        }else{

            mysqli_query($conn,"
                INSERT INTO tbl_attendance
                (
                    teacher_id,
                    attendance_date,
                    check_in,
                    check_out,
                    status
                )
                VALUES
                (
                    '$teacher_id',
                    '$attendance_date',
                    '$check_in',
                    '$check_out',
                    '$status'
                )
            ");

        }

    }

    header("Location: reports.php");
    exit();

}else{

    header("Location: take_attendance.php");
    exit();
}