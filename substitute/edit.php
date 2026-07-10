<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

$id = $_GET['id'];

$sql = "SELECT * FROM tbl_substitute WHERE id='$id'";
$result = mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($result);

$teacher = mysqli_query($conn,"SELECT * FROM tbl_teacher WHERE status='Active'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Substitute</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-warning">
<h3>Edit Substitute Teacher</h3>
</div>

<div class="card-body">

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

<div class="mb-3">
<label>Absent Teacher</label>

<select name="absent_teacher" class="form-control">

<?php while($row=mysqli_fetch_assoc($teacher)){ ?>

<option value="<?= $row['id']; ?>"
<?= ($row['id']==$data['absent_teacher'])?'selected':'';?>>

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

<select name="substitute_teacher" class="form-control">

<?php while($row=mysqli_fetch_assoc($teacher2)){ ?>

<option value="<?= $row['id']; ?>"
<?= ($row['id']==$data['substitute_teacher'])?'selected':'';?>>

<?= $row['teacher_code']; ?> - <?= $row['name_kh']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">
<label>Class</label>
<input type="text"
name="class_name"
class="form-control"
value="<?= $data['class_name']; ?>">
</div>

<div class="mb-3">
<label>Subject</label>
<input type="text"
name="subject_name"
class="form-control"
value="<?= $data['subject_name']; ?>">
</div>

<div class="mb-3">
<label>Date</label>
<input type="date"
name="substitute_date"
class="form-control"
value="<?= $data['substitute_date']; ?>">
</div>

<div class="mb-3">
<label>Note</label>
<textarea
name="note"
class="form-control"><?= $data['note']; ?></textarea>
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