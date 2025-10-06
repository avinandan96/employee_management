<?php
 $con=mysqli_connect("localhost","root","","employee_management");
 $id=$_GET['a'];
 $data="delete from users where id='$id'";
 mysqli_query($con,$data);
 header("location:user_list.php");
?>