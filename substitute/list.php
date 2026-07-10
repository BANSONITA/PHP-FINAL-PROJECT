<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../teacher/login.php");
    exit();
}

include "../config/connection.php";

$sql = "SELECT * FROM tbl_substitute
        ORDER BY substitute_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Substitute List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h2>Teacher Substitute List</h2>

        <a href="add.php" class="btn btn-primary">
            + Add Substitute
        </a>
    </div>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Absent Teacher</th>
            <th>Substitute Teacher</th>
            <th>Class</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Note</th>
            <th width="170">Action</th>
        </tr>
        </thead>

        <tbody>

        <?php
        $i = 1;

        while($row = mysqli_fetch_assoc($result)){
        ?>

        <tr>

            <td><?= $i++; ?></td>

            <td><?= $row['absent_teacher']; ?></td>

            <td><?= $row['substitute_teacher']; ?></td>

            <td><?= $row['class_name']; ?></td>

            <td><?= $row['subject_name']; ?></td>

            <td><?= $row['substitute_date']; ?></td>

            <td><?= $row['note']; ?></td>

            <td>

                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="delete.php?id=<?= $row['id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this record?');">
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