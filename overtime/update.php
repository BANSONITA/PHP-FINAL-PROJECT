<?php

include "../config/connection.php";

if(isset($_POST['update'])){

$id=$_POST['id'];
$teacher_id=$_POST['teacher_id'];
$overtime_date=$_POST['overtime_date'];
$start_time=$_POST['start_time'];
$end_time=$_POST['end_time'];
$reason=$_POST['reason'];

$start=strtotime($start_time);
$end=strtotime($end_time);

$total_hours=($end-$start)/3600;

$sql="UPDATE tbl_overtime SET

teacher_id='$teacher_id',
overtime_date='$overtime_date',
start_time='$start_time',
end_time='$end_time',
total_hours='$total_hours',
reason='$reason'

WHERE id='$id'";

if(mysqli_query($conn,$sql)){

header("Location:list.php");

}else{

echo mysqli_error($conn);

}

}
?>