<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

$id=$_GET['id'];

$sql="SELECT * FROM tbl_overtime WHERE id='$id'";
$result=mysqli_query($conn,$sql);
$data=mysqli_fetch_assoc($result);

$teacher=mysqli_query($conn,"SELECT * FROM tbl_teacher");
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Overtime</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-warning">

<h3>Edit Overtime</h3>

</div>

<div class="card-body">

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

<div class="mb-3">

<label>Teacher</label>

<select name="teacher_id" class="form-control">

<?php while($row=mysqli_fetch_assoc($teacher)){ ?>

<option value="<?= $row['id']; ?>"

<?php
if($row['id']==$data['teacher_id'])
echo "selected";
?>

>

<?= $row['teacher_code']; ?> - <?= $row['name_kh']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Date</label>

<input
type="date"
name="overtime_date"
class="form-control"
value="<?= $data['overtime_date']; ?>">

</div>

<div class="mb-3">

<label>Start Time</label>

<input
type="time"
name="start_time"
class="form-control"
value="<?= $data['start_time']; ?>">

</div>

<div class="mb-3">

<label>End Time</label>

<input
type="time"
name="end_time"
class="form-control"
value="<?= $data['end_time']; ?>">

</div>

<div class="mb-3">

<label>Reason</label>

<textarea
name="reason"
class="form-control"><?= $data['reason']; ?></textarea>

</div>

<button class="btn btn-success" name="update">

Update

</button>

<a href="list.php" class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</body>
</html>