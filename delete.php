<?php

include "../config/connection.php";

$id=$_GET['id'];

$sql="DELETE FROM tbl_teacher WHERE id='$id'";

if(mysqli_query($conn,$sql)){

header("Location:list.php");

}else{

echo mysqli_error($conn);

}

?>