<?php
// 1. Database Connection Setup
$host = "localhost";
$user = "root";
$pass = "";
$db = "teacher_attendance_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// 2. Updated Query matching your precise column layout
$query = "SELECT DISTINCT t.id, t.name_kh, t.name_en, t.phone, t.email, a.attendance_date, a.status 
          FROM tbl_attendance a
          INNER JOIN tbl_teacher t ON a.teacher_id = t.id
          WHERE DATE(a.attendance_date) = CURDATE() 
          AND a.status = 'Present'";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$total_present = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teachers Present Today</title>
    <!-- Google Fonts for a clean professional look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruuy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #eff6ff;
            --background: #f1f5f9;
            --surface: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --success-bg: #dcfce7;
            --success-text: #166534;
            --success-border: #bbf7d0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body { 
            font-family: 'Inter', 'Kantumruuy Pro', sans-serif; 
            background-color: var(--background);
            color: var(--text-main);
            padding: 40px 20px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .dashboard-header {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        @media (max-width: 640px) {
            .dashboard-header {
                grid-template-columns: 1fr;
            }
        }

        .title-area h2 { 
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.02em;
        }

        .title-area p {
            color: var(--text-muted);
            font-size: 0.925rem;
            margin-top: 4px;
        }

        .meta-badges {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .badge-card {
            background-color: var(--surface);
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.9rem;
            color: var(--text-main);
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .badge-card.count {
            background-color: var(--primary-light);
            border-color: #bfdbfe;
            color: var(--primary);
            font-weight: 600;
        }

        .card {
            background-color: var(--surface);
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            text-align: left;
            font-size: 0.925rem;
        }

        th { 
            background-color: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.06em;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
        }

        td { 
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
            vertical-align: middle;
            transition: background-color 0.15s ease;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        /* Custom Column Styles */
        .teacher-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar-placeholder {
            width: 36px;
            height: 36px;
            background-color: #e2e8f0;
            color: var(--text-muted);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .teacher-id {
            font-weight: 600;
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .name-kh {
            font-weight: 600;
            color: var(--text-main);
            font-size: 0.95rem;
        }
        
        .contact-link {
            color: var(--text-main);
            text-decoration: none;
        }
        
        .contact-muted {
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 600;
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
        }
        
        .status-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            background-color: var(--success-text);
            border-radius: 50%;
        }

        .time-display {
            font-variant-numeric: tabular-nums;
            color: var(--text-main);
        }

        .no-data { 
            padding: 60px 40px; 
            color: var(--text-muted); 
            text-align: center;
        }

        .no-data-icon {
            font-size: 2.5rem;
            margin-bottom: 16px;
            color: #cbd5e1;
        }
        
        .no-data p {
            font-size: 1.05rem;
            font-weight: 500;
            color: var(--text-main);
        }
        
        .no-data span {
            font-size: 0.875rem;
            color: var(--text-muted);
            display: block;
            margin-top: 4px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="dashboard-header">
            <div class="title-area">
                <h2>Teachers Present Today</h2>
                <p>Live attendance tracking roster information</p>
            </div>
            <div class="meta-badges">
                <div class="badge-card count">
                    👤 Present: <?php echo $total_present; ?>
                </div>
                <div class="badge-card">
                    📅 <?php echo date('Y-m-d'); ?>
                </div>
            </div>
        </div>

        <div class="card">
            <?php if ($total_present > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name (KH)</th>
                                <th>Name (EN)</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Date/Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="teacher-id">#<?php echo htmlspecialchars($row['id']); ?></td>
                                    <td>
                                        <div class="teacher-profile">
                                            <div class="avatar-placeholder">
                                                <?php 
                                                    // Generates initials from English Name if available, otherwise fallback
                                                    echo !empty($row['name_en']) ? strtoupper(substr(trim($row['name_en']), 0, 2)) : 'T'; 
                                                ?>
                                            </div>
                                            <span class="name-kh"><?php echo htmlspecialchars($row['name_kh']); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['name_en'] ?? '—'); ?></td>
                                    <td>
                                        <?php if(!empty($row['phone'])): ?>
                                            <a class="contact-link" href="tel:<?php echo htmlspecialchars($row['phone']); ?>"><?php echo htmlspecialchars($row['phone']); ?></a>
                                        <?php else: ?>
                                            <span class="contact-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if(!empty($row['email'])): ?>
                                            <a class="contact-link contact-muted" href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a>
                                        <?php else: ?>
                                            <span class="contact-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="time-display"><?php echo htmlspecialchars(date('h:i A', strtotime($row['attendance_date']))); ?></td>
                                    <td><span class="status-badge"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <div class="no-data-icon">📋</div>
                    <p>No records found</p>
                    <span>No teachers have been marked "Present" yet today.</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php
    // 3. Close Connection
    mysqli_close($conn);
    ?>
</body>
</html>