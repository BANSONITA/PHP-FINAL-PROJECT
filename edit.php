<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

$id = $_GET['id'];

$sql = "SELECT * FROM tbl_teacher WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-warning">
<h3>Edit Teacher</h3>
</div>

<div class="card-body">

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<div class="mb-3">
<label>Teacher Code</label>
<input type="text" name="teacher_code" class="form-control"
value="<?php echo $row['teacher_code']; ?>" required>
</div>

<div class="mb-3">
<label>Name KH</label>
<input type="text" name="name_kh" class="form-control"
value="<?php echo $row['name_kh']; ?>" required>
</div>

<div class="mb-3">
<label>Name EN</label>
<input type="text" name="name_en" class="form-control"
value="<?php echo $row['name_en']; ?>">
</div>

<div class="mb-3">
<label>Gender</label>

<select name="gender" class="form-control">

<option value="Male"
<?php if($row['gender']=="Male") echo "selected"; ?>>
Male
</option>

<option value="Female"
<?php if($row['gender']=="Female") echo "selected"; ?>>
Female
</option>

</select>

</div>

<div class="mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control"
value="<?php echo $row['phone']; ?>">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?php echo $row['email']; ?>">
</div>

<div class="mb-3">
<label>Current Photo</label><br>

<?php
if($row['photo']!=""){
?>
<img src="../assets/images/<?php echo $row['photo']; ?>" width="100">
<?php
}
?>

</div>

<div class="mb-3">
<label>New Photo</label>
<input type="file" name="photo" class="form-control">
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-control">

<option value="Active"
<?php if($row['status']=="Active") echo "selected"; ?>>
Active
</option>

<option value="Inactive"
<?php if($row['status']=="Inactive") echo "selected"; ?>>
Inactive
</option>

</select>

</div>

<button type="submit" name="update" class="btn btn-success">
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