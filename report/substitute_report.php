<?php
session_start();
include "../config/connection.php";

$sql="SELECT

s.*,
t1.name_kh AS absent_teacher,
t2.name_kh AS substitute_teacher

FROM tbl_substitute s

INNER JOIN tbl_teacher t1
ON s.absent_teacher=t1.id

INNER JOIN tbl_teacher t2
ON s.substitute_teacher=t2.id

ORDER BY substitute_date DESC";

$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Substitute Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Substitute Report</h2>

<table class="table table-bordered">

<tr class="table-dark">

<th>No</th>
<th>Date</th>
<th>Absent Teacher</th>
<th>Substitute Teacher</th>
<th>Class</th>
<th>Subject</th>

</tr>

<?php

$i=1;

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?= $i++; ?></td>

<td><?= $row['substitute_date']; ?></td>

<td><?= $row['absent_teacher']; ?></td>

<td><?= $row['substitute_teacher']; ?></td>

<td><?= $row['class_name']; ?></td>

<td><?= $row['subject_name']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>