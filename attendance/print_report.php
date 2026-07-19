<?php
include "../config/connection.php";

$date = isset($_GET['date']) ? $_GET['date'] : "";
$status = isset($_GET['status']) ? $_GET['status'] : "";

$sql = "SELECT
a.id,
a.attendance_date,
a.check_in,
a.check_out,
a.status,
t.teacher_code,
t.name_kh
FROM tbl_attendance a
INNER JOIN tbl_teacher t
ON a.teacher_id=t.id
WHERE 1=1";

if($date!=""){
    $sql.=" AND a.attendance_date='$date'";
}

if($status!=""){
    $sql.=" AND a.status='$status'";
}

$sql.=" ORDER BY a.attendance_date DESC";

$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Attendance Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
@media print{
button{
display:none;
}
}
</style>

</head>

<body class="container mt-4">

<button onclick="window.print()" class="btn btn-primary mb-3">
Print
</button>

<h2 class="text-center">Attendance Report</h2>

<table class="table table-bordered">

<thead>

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

<td><?=$row['id']?></td>

<td><?=$row['teacher_code']?> - <?=$row['name_kh']?></td>

<td><?=$row['attendance_date']?></td>

<td><?=$row['check_in']?></td>

<td><?=$row['check_out']?></td>

<td><?=$row['status']?></td>

</tr>

<?php } ?>

</tbody>

</table>

</body>
</html>