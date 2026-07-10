<?php


session_start();


if(!isset($_SESSION['username'])){

    header("Location: ../login.php");

    exit();

}



include "../config/connection.php";




if(isset($_POST['save'])){



$teacher_code = mysqli_real_escape_string(
$conn,
$_POST['teacher_code']
);



$name_kh = mysqli_real_escape_string(
$conn,
$_POST['name_kh']
);



$name_en = mysqli_real_escape_string(
$conn,
$_POST['name_en']
);



$gender = mysqli_real_escape_string(
$conn,
$_POST['gender']
);



$phone = mysqli_real_escape_string(
$conn,
$_POST['phone']
);



$email = mysqli_real_escape_string(
$conn,
$_POST['email']
);



$status = mysqli_real_escape_string(
$conn,
$_POST['status']
);





// Check duplicate teacher code

$check = mysqli_query($conn,

"
SELECT id 
FROM tbl_teacher
WHERE teacher_code='$teacher_code'
"

);



if(mysqli_num_rows($check)>0){


echo "

<script>

alert('Teacher Code already exists!');

window.location='add.php';

</script>

";


exit();


}





// Upload Photo


$photo="";



if(isset($_FILES['photo']) 
&& $_FILES['photo']['error']==0){



$photo = time()."_".$_FILES['photo']['name'];



$tmp = $_FILES['photo']['tmp_name'];



$folder="../assets/images/";



if(!is_dir($folder)){

    mkdir($folder,0777,true);

}



move_uploaded_file(
$tmp,
$folder.$photo
);



}







$sql="

INSERT INTO tbl_teacher

(

teacher_code,

name_kh,

name_en,

gender,

phone,

email,

photo,

status

)


VALUES

(

'$teacher_code',

'$name_kh',

'$name_en',

'$gender',

'$phone',

'$email',

'$photo',

'$status'

)


";






if(mysqli_query($conn,$sql)){



echo "

<script>

alert('Teacher Added Successfully!');

window.location='list.php';

</script>

";



}else{


echo mysqli_error($conn);


}



}



?>