<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/connection.php";


// កែពី ORDER BY teacher_code ASC មក ORDER BY id ASC វិញ
$sql = "SELECT * FROM tbl_teacher ORDER BY id ASC";
$result = mysqli_query($conn, $sql);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Teacher List</h2>
            <a href="add.php" class="btn btn-primary">Add Teacher</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th class="text-center">Photo</th>
                        <th>Teacher Code</th>
                        <th>Name KH</th>
                        <th>Name EN</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>

                            <!-- ផ្នែកបង្ហាញរូបថត -->
                            <td class="text-center">
                                <?php 
                                    $image_name = $row['photo'];
                                    // ផ្លូវទៅកាន់ Folder រូបថត
                                    $image_path = "../assets/images/" . $image_name;
                                    
                                    // ពិនិត្យមើលថាតើ photo មានឈ្មោះក្នុង DB និងមាន File ពិតប្រាកដក្នុង Folder ឬទេ
                                    if (!empty($image_name) && file_exists($image_path)) {
                                        $display_photo = $image_path;
                                    } else {
                                        // រូបថតជំនួស ប្រសិនបើគ្មានរូប ឬរក File មិនឃើញ
                                        // (ត្រូវប្រាកដថាអ្នកមាន file រូប avatar.png ក្នុង folder assets/images/)
                                        $display_photo = "../assets/images/profile.png"; 
                                    }
                                ?>
                                <img src="<?php echo $display_photo; ?>" 
                                     width="60" 
                                     height="60" 
                                     class="rounded-circle border object-fit-cover" 
                                     alt="Teacher Photo">
                            </td>

                            <td><?php echo htmlspecialchars($row['teacher_code']); ?></td>
                            <td><?php echo htmlspecialchars($row['name_kh']); ?></td>
                            <td><?php echo htmlspecialchars($row['name_en']); ?></td>
                            <td><?php echo htmlspecialchars($row['gender']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td>
                                <span class="badge <?php echo ($row['status'] == 'Active') ? 'bg-success' : 'bg-danger'; ?>">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>