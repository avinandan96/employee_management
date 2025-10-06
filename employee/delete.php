<?php
 $con=mysqli_connect("localhost","root","","ankan");
 $id=$_GET['a'];
 $data="delete from std where id='$id'";
 mysqli_query($con,$data);
 header("location:table.php");
?>