<?php

include "../config/connection.php";

if(isset($_POST['update'])){

$id=$_POST['id'];
$teacher_code=$_POST['teacher_code'];
$name_kh=$_POST['name_kh'];
$name_en=$_POST['name_en'];
$gender=$_POST['gender'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$status=$_POST['status'];

$photo=$_FILES['photo']['name'];
$tmp=$_FILES['photo']['tmp_name'];

if($photo!=""){

move_uploaded_file($tmp,"../assets/images/".$photo);

$sql="UPDATE tbl_teacher SET

teacher_code='$teacher_code',
name_kh='$name_kh',
name_en='$name_en',
gender='$gender',
phone='$phone',
email='$email',
photo='$photo',
status='$status'

WHERE id='$id'";

}else{

$sql="UPDATE tbl_teacher SET

teacher_code='$teacher_code',
name_kh='$name_kh',
name_en='$name_en',
gender='$gender',
phone='$phone',
email='$email',
status='$status'

WHERE id='$id'";

}

if(mysqli_query($conn,$sql)){

header("Location:list.php");

}else{

echo mysqli_error($conn);

}

}

?>