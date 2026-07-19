<?php

session_start();


if(!isset($_SESSION['username'])){

    header("Location: ../login.php");
    exit();

}


include "../config/connection.php";



$sql = "

SELECT *

FROM tbl_teacher

ORDER BY teacher_code ASC


";



$result = mysqli_query($conn,$sql);



?>



<!DOCTYPE html>

<html>


<head>


<title>
Teacher List
</title>



<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">



</head>



<body>



<div class="container mt-4">



<div class="d-flex justify-content-between mb-3">


<h2>
Teacher List
</h2>



<a href="add.php" class="btn btn-primary">

Add Teacher
   
</a>


</div>  





<table class="table table-bordered table-striped">



<thead class="table-dark">


<tr>


<th>ID</th>

<th>Photo</th>

<th>Teacher Code</th>

<th>Name KH</th>

<th>Name EN</th>

<th>Gender</th>

<th>Phone</th>

<th>Email</th>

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


<?php if($row['photo']!=""){ ?>


<img 

src="../assets/images/<?php echo $row['photo'];?>"

width="80"

height="80"

class="rounded">


<?php }else{ ?>


No Photo


<?php } ?>


</td>





<td>

<?php echo $row['teacher_code']; ?>

</td>




<td>

<?php echo $row['name_kh']; ?>

</td>




<td>

<?php echo $row['name_en']; ?>

</td>




<td>

<?php echo $row['gender']; ?>

</td>




<td>

<?php echo $row['phone']; ?>

</td>




<td>

<?php echo $row['email']; ?>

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