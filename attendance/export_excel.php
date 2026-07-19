<?php
include "../config/connection.php";

$date = isset($_GET['date']) ? $_GET['date'] : "";
$status = isset($_GET['status']) ? $_GET['status'] : "";

$sql = "SELECT
a.id,
a.attendance_date,
a.check_in,
a.check_out,
a.status,
t.teacher_code,
t.name_kh
FROM tbl_attendance a
INNER JOIN tbl_teacher t
ON a.teacher_id=t.id
WHERE 1=1";

if($date!=""){
    $sql.=" AND a.attendance_date='$date'";
}

if($status!=""){
    $sql.=" AND a.status='$status'";
}

$sql.=" ORDER BY a.attendance_date DESC";

$result=mysqli_query($conn,$sql);

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Attendance_Report.xls");

echo "<table border='1'>";

echo "<tr>
<th>ID</th>
<th>Teacher</th>
<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Status</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){

echo "<tr>";

echo "<td>".$row['id']."</td>";

echo "<td>".$row['teacher_code']." - ".$row['name_kh']."</td>";

echo "<td>".$row['attendance_date']."</td>";

echo "<td>".$row['check_in']."</td>";

echo "<td>".$row['check_out']."</td>";

echo "<td>".$row['status']."</td>";

echo "</tr>";

}

echo "</table>";
?>