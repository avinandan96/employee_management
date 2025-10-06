<?php
$con=mysqli_connect("localhost","root","","ankan");
$id=$_GET['a'];
$da="delete from department where id='$id'";
mysqli_query($con,$da);
header("location:department.php");
?>