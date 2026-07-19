<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";

// 1. Safely grab the ID as a clean string parameter (allowing text IDs like OT-104 or T001)
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, trim($_GET['id'])) : '';

$data = null;
if (!empty($id)) {
    // Tries to query by 'id'. If your primary key column is actually named 'overtime_id', swap 'id=' to 'overtime_id=' below.
    $sql = "SELECT * FROM tbl_overtime WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $data = mysqli_fetch_assoc($result);
    }
}

// 2. Fallback check: If the record wasn't found, keep the form alive with blank fields instead of blocking the page
$record_exists = ($data !== null);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Overtime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .card-header {
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            background-color: #2563eb !important;
            color: white;
            padding: 18px 24px;
        }
        .card-header h3 {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 600;
        }
        .card-body {
            padding: 28px;
        }
        .form-label {
            font-weight: 500;
            color: #475569;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }
        .form-control, .form-select {
            border: 1px solid #cbd5e1;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .btn-success {
            background-color: #16a34a;
            border: none;
        }
        .btn-success:hover {
            background-color: #15803d;
        }
    </style>
</head>

<body>

<div class="container mt-5" style="max-width: 700px;">

    <?php if (!$record_exists): ?>
        <!-- Non-blocking alert showing at the top if database row mismatch happens -->
        <div class="alert alert-warning border-0 shadow-sm mb-4 d-flex align-items-center gap-2" role="alert">
            <span>⚠️ <strong>Notice:</strong> Data matching ID #<?= htmlspecialchars($_GET['id'] ?? 'Unknown'); ?> was not found. Form defaults loaded.</span>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3>Edit Overtime Record</h3>
        </div>
        <div class="card-body">
            <form action="update.php" method="POST">
                
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['id'] ?? $id); ?>">

                <div class="mb-3">
                    <label class="form-label">Teacher</label>
                    <select name="teacher_id" class="form-select">
                        <?php 
                        $teacher = mysqli_query($conn, "SELECT * FROM tbl_teacher");
                        while($row = mysqli_fetch_assoc($teacher)){ 
                        ?>
                            <option value="<?= $row['id']; ?>" <?= ($row['id'] == ($data['teacher_id'] ?? '')) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['teacher_code'] ?? $row['id']); ?> - <?= htmlspecialchars($row['name_kh']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input 
                        type="date" 
                        name="overtime_date" 
                        class="form-control" 
                        value="<?= htmlspecialchars($data['overtime_date'] ?? $data['attendance_date'] ?? ''); ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Time</label>
                        <input 
                            type="time" 
                            name="start_time" 
                            class="form-control" 
                            value="<?= htmlspecialchars($data['start_time'] ?? ''); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Time</label>
                        <input 
                            type="time" 
                            name="end_time" 
                            class="form-control" 
                            value="<?= htmlspecialchars($data['end_time'] ?? ''); ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Reason</label>
                    <textarea 
                        name="reason" 
                        rows="3"
                        class="form-control"><?= htmlspecialchars($data['reason'] ?? ''); ?></textarea>
                </div>

                <div class="d-flex gap-2 justify-content-end">
                    <a href="list.php" class="btn btn-light border">Cancel</a>
                    <button class="btn btn-success" name="update">Update Record</button>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>