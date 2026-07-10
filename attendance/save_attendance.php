<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: ../login.php");
    exit();

}


include "../config/connection.php";



if(isset($_POST['teacher_id'])){


    $date = $_POST['attendance_date'];



    foreach($_POST['teacher_id'] as $teacher_id){



        $check_in = $_POST['check_in'][$teacher_id] ?? NULL;

        $check_out = $_POST['check_out'][$teacher_id] ?? NULL;

        $status = $_POST['status'][$teacher_id];




        // Check duplicate attendance

        $check = mysqli_query($conn,

        "
        SELECT *
        FROM tbl_attendance
        WHERE teacher_id='$teacher_id'
        AND attendance_date='$date'
        "

        );



        if(mysqli_num_rows($check) > 0){


            // Update if already exist

            $update = mysqli_query($conn,

            "
            UPDATE tbl_attendance

            SET

            check_in='$check_in',

            check_out='$check_out',

            status='$status'


            WHERE teacher_id='$teacher_id'

            AND attendance_date='$date'

            "

            );



        }else{



            // Insert new attendance

            $insert = mysqli_query($conn,


            "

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

            "


            );



        }



    }



}



echo "

<script>

alert('Attendance Saved Successfully!');

window.location='report.php';

</script>

";



?>