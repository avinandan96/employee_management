<?php
 $con=mysqli_connect("localhost","root","","employee_management");
 $id=$_GET['a'];
 $data="delete from leave_applycation where id='$id'";
 mysqli_query($con,$data);
 header("location:leave_list.php");
?>