<?php
$con=mysqli_connect("localhost","root","",'employee_management');
$a=$_POST["n"];
$b=$_POST["s"];
$c=$_POST["e"];
$d=$_POST["t"];
$e=$_POST["r"];
$f=$_POST["st"];
$id=$_POST["i"];
$data="update leave_applycation set name='$a',s_date='$b',e_date='$c',t_day='$d',reason='$e',status='$f' where id='$id'";
mysqli_query($con,$data);
header("location:leave_list.php");
?>
