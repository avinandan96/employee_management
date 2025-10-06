<?php
$con=mysqli_connect("localhost","root","",'ankan');
$a=$_POST["n"];
$b=$_POST["e"];
$c=$_POST["d"];
$data="insert into std (Name,Email,birth) values('$a','$b','$c')";
mysqli_query($con,$data);
header("location:table.php");
?>