<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');


$sql = "
SELECT 
    a.id,
    a.attendance_date,
    a.check_in,
    a.check_out,
    a.status,

    t.teacher_code,
    t.name_kh,
    t.name_en

FROM tbl_attendance a

INNER JOIN tbl_teacher t

ON a.teacher_id = t.id

WHERE a.attendance_date = '$date'

ORDER BY t.teacher_code ASC
";


$result = mysqli_query($conn,$sql);

?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Attendance Report</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>


<div class="container mt-5">


<div class="card">


<div class="card-header bg-primary text-white">

<h4 class="mb-0">
Teacher Attendance Report
</h4>

</div>



<div class="card-body">


<form method="GET" class="row mb-4">


<div class="col-md-4">

<label class="form-label">
Select Date
</label>


<input 
type="date" 
name="date" 
class="form-control"
value="<?php echo $date; ?>"
>


</div>



<div class="col-md-2 d-flex align-items-end">


<button class="btn btn-primary">
Search
</button>


</div>


</form>





<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>No</th>

<th>Teacher Code</th>

<th>Name Khmer</th>

<th>Name English</th>

<th>Date</th>

<th>Check In</th>

<th>Check Out</th>

<th>Status</th>


</tr>


</thead>



<tbody>


<?php


if(mysqli_num_rows($result) > 0){


$i = 1;


while($row = mysqli_fetch_assoc($result)){


?>


<tr>


<td>
<?php echo $i++; ?>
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
<?php echo $row['attendance_date']; ?>
</td>


<td>
<?php echo $row['check_in']; ?>
</td>


<td>
<?php echo $row['check_out']; ?>
</td>


<td>

<?php

if($row['status']=="Present"){

echo "<span class='badge bg-success'>Present</span>";

}
elseif($row['status']=="Late"){

echo "<span class='badge bg-warning'>Late</span>";

}
else{

echo "<span class='badge bg-danger'>";
echo $row['status'];
echo "</span>";

}

?>


</td>


</tr>



<?php

}

}

else{


echo "

<tr>

<td colspan='8' class='text-center text-danger'>

No Attendance Data Found

</td>

</tr>

";


}


?>


</tbody>


</table>


</div>


</div>


</div>



</body>

</html>