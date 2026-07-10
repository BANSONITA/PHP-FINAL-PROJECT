<?php

session_start();

include 'config/connection.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM tbl_user
        WHERE username='$username'
        AND password='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

    $row = mysqli_fetch_assoc($result);

    $_SESSION['id'] = $row['id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['name_kh'] = $row['name_kh'];
    $_SESSION['role'] = $row['role'];

    header("Location: dashboard.php");

}else{

    echo "<script>
            alert('Username or Password Incorrect');
            window.location='login.php';
          </script>";
}

?>