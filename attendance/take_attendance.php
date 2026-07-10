<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

include "config/connection.php";

$teachers = mysqli_query($conn,"
        SELECT *
        FROM tbl_teacher
        WHERE status='Active'
        ORDER BY teacher_code ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Take Attendance</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Take Attendance</h2>

<form action="save_attendance.php" method="POST">

<div class="mb-3">

<label>Date</label>

<input
type="date"
name="attendance_date"
class="form-control"
value="<?php echo date('Y-m-d');?>"
required>

</div>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Teacher Code</th>
<th>Name KH</th>
<th>Check In</th>
<th>Check Out</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php
$i=1;

while($row=mysqli_fetch_assoc($teachers)){
?>

<tr>

<td><?php echo $i++; ?></td>

<td><?php echo $row['teacher_code']; ?></td>

<td><?php echo $row['name_kh']; ?></td>

<td>
<input
type="time"
name="check_in[<?php echo $row['id'];?>]"
class="form-control">
</td>

<td>
<input
type="time"
name="check_out[<?php echo $row['id'];?>]"
class="form-control">
</td>

<td>

<input
type="hidden"
name="teacher_id[]"
value="<?php echo $row['id']; ?>">

<select
name="status[<?php echo $row['id'];?>]"
class="form-control">

<option value="Present">Present</option>
<option value="Absent">Absent</option>
<option value="Late">Late</option>

</select>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<button
type="submit"
class="btn btn-success">

Save Attendance

</button>

<a
href="../dashboard.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</body>
</html>