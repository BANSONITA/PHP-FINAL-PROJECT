<?php
session_start();
include "../config/connection.php";

$sql = "SELECT
o.*,
t.teacher_code,
t.name_kh

FROM tbl_overtime o

INNER JOIN tbl_teacher t

ON o.teacher_id=t.id

ORDER BY overtime_date DESC";

$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Overtime Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Overtime Report</h2>

<table class="table table-bordered">

<tr class="table-dark">

<th>No</th>
<th>Teacher</th>
<th>Date</th>
<th>Start</th>
<th>End</th>
<th>Total Hours</th>
<th>Reason</th>

</tr>

<?php

$i=1;

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?= $i++; ?></td>

<td><?= $row['teacher_code']; ?> - <?= $row['name_kh']; ?></td>

<td><?= $row['overtime_date']; ?></td>

<td><?= $row['start_time']; ?></td>

<td><?= $row['end_time']; ?></td>

<td><?= $row['total_hours']; ?></td>

<td><?= $row['reason']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>