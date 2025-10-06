<?php
$con=mysqli_connect("localhost","root","",'ankan');
$a=$_POST["de"];

$data="insert into department (department_name) values('$a')";
mysqli_query($con,$data);
header("location:department.php");
?>