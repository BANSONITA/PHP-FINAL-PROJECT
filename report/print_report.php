<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$status = isset($_GET['status']) ? $_GET['status'] : "";

$sql = "
SELECT
    a.attendance_date,
    a.check_in,
    a.check_out,
    a.status,
    t.teacher_code,
    t.name_kh,
    t.name_en
FROM tbl_attendance a
INNER JOIN tbl_teacher t
ON a.teacher_id=t.id
WHERE a.attendance_date='$date'
";

if($status!=""){
    $sql .= " AND a.status='$status'";
}

$sql .= " ORDER BY t.teacher_code ASC";

$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>Print Attendance Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:30px;
}

@media print{

button{
display:none;
}

}

</style>

</head>

<body>

<div class="container">

<h2 class="text-center">

Teacher Attendance Report

</h2>

<p class="text-center">

Date :
<b><?php echo $date; ?></b>

</p>

<table class="table table-bordered">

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

$no=1;

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $row['teacher_code']; ?></td>

<td><?php echo $row['name_kh']; ?></td>

<td><?php echo $row['name_en']; ?></td>

<td><?php echo $row['attendance_date']; ?></td>

<td><?php echo $row['check_in']; ?></td>

<td><?php echo $row['check_out']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php

}

?>

</tbody>

</table>

<div class="text-center">

<button onclick="window.print()" class="btn btn-primary">

Print Report

</button>

<button onclick="window.history.back()" class="btn btn-secondary">

Back

</button>

</div>

</div>

</body>

</html>