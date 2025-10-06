<?php
$con=mysqli_connect("localhost","root","","employee_management");
$id=$_GET["id"];
$data="update leave_applycation set status=1 where id='$id'";
mysqli_query($con,$data);
?>