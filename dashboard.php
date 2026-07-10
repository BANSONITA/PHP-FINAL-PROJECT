<?php

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<div class="main">

<div class="topbar">

<h3>Dashboard</h3>

<div>

<button onclick="darkMode()" class="btn btn-dark" text="right">

🌙

</button>

</div>

<div class="profile">

<img src="assets/images/profile.png">

</div>

</div>

<div class="content">

<div class="row">

<div class="col-md-3">

<div class="card-box bg1">

<h5>Total Teachers</h5>

<h2>50</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg2">

<h5>Present</h5>

<h2>45</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg3">

<h5>Overtime</h5>

<h2>8</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg4">

<h5>Reports</h5>

<h2>12</h2>

</div>

</div>

</div>

</div>

</div>

<?php
include 'layout/footer.php';
?>