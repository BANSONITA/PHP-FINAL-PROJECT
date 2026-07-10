<?php

include "../config/connection.php";

if(isset($_POST['update'])){

$id=$_POST['id'];
$absent_teacher=$_POST['absent_teacher'];
$substitute_teacher=$_POST['substitute_teacher'];
$class_name=$_POST['class_name'];
$subject_name=$_POST['subject_name'];
$substitute_date=$_POST['substitute_date'];
$note=$_POST['note'];

if($absent_teacher==$substitute_teacher){

echo "<script>
alert('Absent Teacher and Substitute Teacher cannot be the same.');
history.back();
</script>";

exit();

}

$sql="UPDATE tbl_substitute SET

absent_teacher='$absent_teacher',
substitute_teacher='$substitute_teacher',
class_name='$class_name',
subject_name='$subject_name',
substitute_date='$substitute_date',
note='$note'

WHERE id='$id'";

if(mysqli_query($conn,$sql)){

header("Location:list.php");

}else{

echo mysqli_error($conn);

}

}

?>