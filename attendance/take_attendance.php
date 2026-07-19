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
                value="<?= date('Y-m-d') ?>"
                required>

        </div>

        <table class="table table-bordered">

            <thead class="table-dark">

            <tr>

                <th>Teacher</th>

                <th>Check In</th>

                <th>Check Out</th>

                <th>Status</th>

            </tr>

            </thead>

            <tbody>

            <?php while($t=mysqli_fetch_assoc($teachers)){ ?>

                <tr>

                    <td>

                        <?= $t['teacher_code']." - ".$t['name_kh']; ?>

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

                        <select
                            class="form-select"
                            name="status[<?= $t['id']; ?>]">

                            <option value="Present">Present</option>

                            <option value="Late">Late</option>

                            <option value="Absent">Absent</option>

                        </select>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

        <button class="btn btn-primary">

            Save Attendance

        </button>

        <a href="report.php" class="btn btn-secondary">

            Back

        </a>

    </form>

</div>

</body>
</html>