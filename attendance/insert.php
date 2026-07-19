<?php

include "../config/connection.php";


if(isset($_POST['save'])){


    $teacher_id = $_POST['teacher_id'];
    $date       = $_POST['attendance_date'];
    $check_in   = $_POST['check_in'];
    $check_out  = $_POST['check_out'];
    $status     = $_POST['status'];



    $sql = "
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
        '$date',
        '$check_in',
        '$check_out',
        '$status'
    )
    ";



    $result = mysqli_query($conn,$sql);



    if($result){

        header("Location: list.php");
        exit();

    }else{

        echo "Insert Failed: ".mysqli_error($conn);

    }


}


?>