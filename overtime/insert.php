<?php

include "../config/connection.php";

if(isset($_POST['save'])){

    $teacher_id = $_POST['teacher_id'];
    $overtime_date = $_POST['overtime_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $reason = $_POST['reason'];

    $start = strtotime($start_time);
    $end = strtotime($end_time);

    $total_hours = ($end - $start) / 3600;

    $sql = "INSERT INTO tbl_overtime
    (
        teacher_id,
        overtime_date,
        start_time,
        end_time,
        total_hours,
        reason
    )

    VALUES
    (
        '$teacher_id',
        '$overtime_date',
        '$start_time',
        '$end_time',
        '$total_hours',
        '$reason'
    )";

    if(mysqli_query($conn,$sql)){
        header("Location: list.php");
exit();
    }else{
        echo mysqli_error($conn);
    }

}
?>