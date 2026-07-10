<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../teacher/login.php");
    exit();
}

include "../config/connection.php";

$sql = "SELECT id, teacher_code, name_kh
        FROM tbl_teacher
        WHERE status='Active'
        ORDER BY teacher_code ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Teacher Overtime</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Add Teacher Overtime</h3>
        </div>

        <div class="card-body">

            <form action="insert.php" method="POST">

                <!-- Teacher -->
                <div class="mb-3">
                    <label class="form-label">Teacher</label>

                    <select name="teacher_id" class="form-select" required>

                        <option value="">-- Select Teacher --</option>

                        <?php while($row = mysqli_fetch_assoc($result)){ ?>

                        <option value="<?= $row['id']; ?>">
                            <?= $row['teacher_code']; ?> - <?= $row['name_kh']; ?>
                        </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- Date -->
                <div class="mb-3">
                    <label class="form-label">Overtime Date</label>

                    <input type="date"
                           name="overtime_date"
                           class="form-control"
                           required>
                </div>

                <!-- Start -->
                <div class="mb-3">
                    <label class="form-label">Start Time</label>

                    <input type="time"
                           name="start_time"
                           class="form-control"
                           required>
                </div>

                <!-- End -->
                <div class="mb-3">
                    <label class="form-label">End Time</label>

                    <input type="time"
                           name="end_time"
                           class="form-control"
                           required>
                </div>

                <!-- Reason -->
                <div class="mb-3">
                    <label class="form-label">Reason</label>

                    <textarea
                        name="reason"
                        class="form-control"
                        rows="3"></textarea>
                </div>

                <button type="submit"
                        name="save"
                        class="btn btn-success">
                    Save
                </button>

                <a href="list.php"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>