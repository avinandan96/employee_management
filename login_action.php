<?php
$con=mysqli_connect("localhost","root","","employee_management");
$a=$_POST["e"];
$pa=$_POST["p"];
$data="select * from users where email='$a'";
$email=mysqli_query($con,$data);
$pu="select * from users where password='$pa'";
$pass=mysqli_query($con,$pu);
if(mysqli_num_rows($email)){
if(mysqli_num_rows($pass))
  header("location:admin/user_list.php");
else
header("location:login.php");
}
else
header("location:login.php");
?>
