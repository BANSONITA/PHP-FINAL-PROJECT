<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}



include "../config/connection.php";

$sql = "SELECT * FROM tbl_teacher ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h2>Teacher Management</h2>

        <div>
            <a href="../dashboard.php" class="btn btn-secondary">
                Dashboard
            </a>

            <a href="add.php" class="btn btn-primary">
                Add Teacher
            </a>
        </div>
    </div>

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

        <tr>
            <th>ID</th>
            <th>Photo</th>
            <th>Teacher Code</th>
            <th>Name (KH)</th>
            <th>Name (EN)</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Status</th>
            <th width="170">Action</th>
        </tr>

        </thead>

        <tbody>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>

            <tr>

                <td><?php echo $row['id']; ?></td>

                <td>

                    <?php
                    if($row['photo']==""){
                        echo "No Photo";
                    }else{
                    ?>

                        <img
                            src="../assets/images/<?php echo $row['photo']; ?>"
                            width="60">

                    <?php } ?>

                </td>

                <td><?php echo $row['teacher_code']; ?></td>

                <td><?php echo $row['name_kh']; ?></td>

                <td><?php echo $row['name_en']; ?></td>

                <td><?php echo $row['gender']; ?></td>

                <td><?php echo $row['phone']; ?></td>

                <td><?php echo $row['status']; ?></td>

                <td>

                    <a
                        href="edit.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a
                        href="delete.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this teacher?');">
                        Delete
                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>