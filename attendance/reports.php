<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

// កែត្រង់នេះ៖ បើបើកមកដំបូងអត់ទាន់មានការ Filter ទេ ឱ្យវាស្មើទទេ "" ដើម្បីទាញ Data ទាំងអស់មកបង្ហាញ
$date = isset($_GET['date']) ? $_GET['date'] : "";
$status = isset($_GET['status']) ? $_GET['status'] : "";

// SQL
$sql = "
SELECT
    a.id,
    a.attendance_date,
    a.check_in,
    a.check_out,
    a.status,
    t.teacher_code,
    t.name_kh
FROM tbl_attendance a
INNER JOIN tbl_teacher t
ON a.teacher_id = t.id
WHERE 1=1
";

// បើមានជ្រើសរើសថ្ងៃខែ ទើបឱ្យវាចាប់លក្ខខណ្ឌបូកបន្ថែមទៅ SQL
if ($date != "") {
    $sql .= " AND a.attendance_date='$date'";
}

if ($status != "") {
    $sql .= " AND a.status='$status'";
}

$sql .= " ORDER BY a.attendance_date DESC, t.teacher_code ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa fa-file-alt text-primary"></i> Attendance Report</h2>
        <div>
            <a href="../attendance/take_attendance.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Take Attendance
            </a>
            <a href="export_excel.php?date=<?=$date?>&status=<?=$status?>" class="btn btn-success">
                <i class="fa fa-file-excel"></i> Export Excel
            </a>
            <a href="print_report.php?date=<?=$date?>&status=<?=$status?>" target="_blank" class="btn btn-secondary">
                <i class="fa fa-print"></i> Print Report
            </a>
        </div>
    </div>

    <!-- Filter Form Container -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="date" class="form-label fw-bold">Filter by Date</label>
                    <input type="date" name="date" id="date" class="form-control" value="<?php echo htmlspecialchars($date); ?>">
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label fw-bold">Filter by Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">-- All Statuses --</option>
                        <option value="Present" <?php if($status == 'Present') echo 'selected'; ?>>Present</option>
                        <option value="Late" <?php if($status == 'Late') echo 'selected'; ?>>Late</option>
                        <option value="Absent" <?php if($status == 'Absent') echo 'selected'; ?>>Absent</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-dark w-100"><i class="fa fa-filter"></i> Apply Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance Table Container -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Teacher</th>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <?php
                            echo htmlspecialchars($row['teacher_code']) . " - " . htmlspecialchars($row['name_kh']);
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['attendance_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['check_in'] ?? '---'); ?></td>
                        <td><?php echo htmlspecialchars($row['check_out'] ?? '---'); ?></td>
                        <td>
                            <?php
                            if ($row['status'] == "Present") {
                                echo '<span class="badge bg-success">Present</span>';
                            } elseif ($row['status'] == "Late") {
                                echo '<span class="badge bg-warning text-dark">Late</span>';
                            } else {
                                echo '<span class="badge bg-danger">' . htmlspecialchars($row['status']) . '</span>';
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr>
                            <td colspan='6' class='text-center text-danger py-4'>
                                <i class='fa fa-exclamation-triangle'></i> No Attendance Found
                            </td>
                          </tr>";
                }
                ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>