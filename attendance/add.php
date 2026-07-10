<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: ../login.php");
    exit();

}


?>


<!DOCTYPE html>
<html>

<head>

<title>Add Teacher</title>


<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">


</head>


<body>


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-primary text-white">

<h3>
Add Teacher
</h3>

</div>



<div class="card-body">


<form action="insert.php" method="POST" enctype="multipart/form-data">



<div class="mb-3">

<label>
Teacher Code
</label>


<input

type="text"

name="teacher_code"

class="form-control"

placeholder="Example: T001"

required


>


</div>




<div class="mb-3">

<label>
Name Khmer
</label>


<input

type="text"

name="name_kh"

class="form-control"

required


>


</div>




<div class="mb-3">

<label>
Name English
</label>


<input

type="text"

name="name_en"

class="form-control"


>


</div>




<div class="mb-3">


<label>
Gender
</label>


<select name="gender" class="form-control">


<option value="Male">
Male
</option>


<option value="Female">
Female
</option>


</select>


</div>





<div class="mb-3">


<label>
Phone
</label>


<input

type="text"

name="phone"

class="form-control"


>


</div>





<div class="mb-3">


<label>
Email
</label>


<input

type="email"

name="email"

class="form-control"


>


</div>




<div class="mb-3">


<label>
Photo
</label>


<input

type="file"

name="photo"

class="form-control"


>


</div>





<div class="mb-3">


<label>
Status
</label>


<select name="status" class="form-control">


<option value="Active">
Active
</option>


<option value="Inactive">
Inactive
</option>


</select>


</div>





<button 
type="submit"

name="save"

class="btn btn-success">

Save Teacher

</button>



<a href="list.php" class="btn btn-secondary">

Back

</a>




</form>



</div>



</div>



</div>



</body>


</html>