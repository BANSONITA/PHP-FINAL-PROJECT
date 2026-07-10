<?php


session_start();


if(!isset($_SESSION['username'])){

    header("Location: ../login.php");

    exit();

}



include "../config/connection.php";




$sql = "

SELECT

a.id,

a.attendance_date,

a.check_in,

a.check_out,

a.status,


t.teacher_code,

t.name_kh


FROM tbl_attendance a


INNER JOIN tbl_teacher t


ON a.teacher_id = t.id



ORDER BY a.attendance_date DESC



";



$result = mysqli_query($conn,$sql);



?>



<!DOCTYPE html>

<html>


<head>


<title>
Attendance Report
</title>



<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" 
rel="stylesheet">



</head>



<body>



<div class="container mt-4">



<div class="d-flex justify-content-between mb-3">


<h2>
Attendance Report
</h2>


<a href="add.php" class="btn btn-primary">

Take Attendance

</a>


</div>




<table class="table table-bordered table-striped">



<thead class="table-dark">


<tr>


<th>ID</th>

<th>Teacher</th>

<th>Date</th>

<th>Check In</th>

<th>Check Out</th>

<th>Status</th>



</tr>



</thead>




<tbody>



<?php while($row=mysqli_fetch_assoc($result)){ ?>



<tr>



<td>

<?php echo $row['id']; ?>

</td>




<td>

<?php 

echo $row['teacher_code'];

echo " - ";

echo $row['name_kh'];

?>

</td>




<td>

<?php echo $row['attendance_date']; ?>

</td>




<td>

<?php echo $row['check_in']; ?>

</td>




<td>

<?php echo $row['check_out']; ?>

</td>




<td>


<?php echo $row['status']; ?>


</td>



</tr>



<?php } ?>



</tbody>



</table>



</div>



</body>


</html>