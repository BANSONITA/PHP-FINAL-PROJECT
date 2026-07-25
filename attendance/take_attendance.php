<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

$teachers = mysqli_query($conn, "SELECT id, teacher_code, name_kh FROM tbl_teacher ORDER BY teacher_code");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Take Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3 class="mb-0">Take Attendance</h3>

        </div>

        <div class="card-body">

            <form action="save_attendance.php" method="POST">

                <div class="mb-3">

                    <label class="form-label">Attendance Date</label>

                    <input
                        type="date"
                        name="attendance_date"
                        class="form-control"
                        value="<?= date('Y-m-d') ?>"
                        required>

                </div>

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>

                            <th>Teacher Code</th>
                            <th>Teacher Name</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php while($t = mysqli_fetch_assoc($teachers)){ ?>

                        <tr>

                            <td><?= $t['teacher_code']; ?></td>

                            <td>

                                <?= $t['name_kh']; ?>

                                <input
                                    type="hidden"
                                    name="teacher_id[]"
                                    value="<?= $t['id']; ?>">

                            </td>

                            <td>

                                <input
                                    type="time"
                                    class="form-control"
                                    name="check_in[<?= $t['id']; ?>]">

                            </td>

                            <td>

                                <input
                                    type="time"
                                    class="form-control"
                                    name="check_out[<?= $t['id']; ?>]">

                            </td>

                            <td>

                                <span class="badge bg-secondary">
                                    Auto
                                </span>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

                <button type="submit" class="btn btn-success">

                    Save Attendance

                </button>

                <a href="reports.php" class="btn btn-secondary">

                    Back

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>