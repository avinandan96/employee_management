<?php
$con=mysqli_connect("localhost","root","",'employee_management');
$a=$_POST["n"];
$b=$_POST["e"];
$c=$_FILES["i"]["name"];
$d=$_POST["p"];
move_uploaded_file($_FILES['i']['tmp_name'],"uploads/".$c);
$data="insert into users (name,email,image,password) values('$a','$b','$c','$d')";
mysqli_query($con,$data);
header("location:user_list.php");
?>