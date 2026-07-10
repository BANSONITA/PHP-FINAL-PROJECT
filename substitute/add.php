<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

$teacher = mysqli_query($conn,"SELECT * FROM tbl_teacher WHERE status='Active'");
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Substitute Teacher</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-primary text-white">
<h3>Assign Substitute Teacher</h3>
</div>

<div class="card-body">

<form action="insert.php" method="POST">

<div class="mb-3">
<label>Absent Teacher</label>

<select name="absent_teacher" class="form-control" required>

<option value="">Select Teacher</option>

<?php while($row=mysqli_fetch_assoc($teacher)){ ?>

<option value="<?= $row['id']; ?>">
<?= $row['teacher_code']; ?> - <?= $row['name_kh']; ?>
</option>

<?php } ?>

</select>

</div>

<?php
$teacher2=mysqli_query($conn,"SELECT * FROM tbl_teacher WHERE status='Active'");
?>

<div class="mb-3">

<label>Substitute Teacher</label>

<select name="substitute_teacher" class="form-control" required>

<option value="">Select Teacher</option>

<?php while($row=mysqli_fetch_assoc($teacher2)){ ?>

<option value="<?= $row['id']; ?>">
<?= $row['teacher_code']; ?> - <?= $row['name_kh']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Class</label>

<input
type="text"
name="class_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Subject</label>

<input
type="text"
name="subject_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Date</label>

<input
type="date"
name="substitute_date"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Note</label>

<textarea
name="note"
class="form-control"></textarea>

</div>

<button class="btn btn-success" name="save">

Save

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