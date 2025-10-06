<?php
$con=mysqli_connect("localhost","root","","employee_management");
$id=$_POST['id'];
$a=$_POST['n'];
$b=$_POST['e'];
$c=$_FILES['i']['name'];
$d=$_POST['d'];
move_uploaded_file($_FILES['i']['tmp_name'],"assets/image/uploads/".$d);
$data="update users set name='$a',email='$b',image='$c',password='$d' where id='$id'";
mysqli_query($con,$data);
header("location:user_list.php");
?>