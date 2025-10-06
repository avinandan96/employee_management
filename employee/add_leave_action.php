<?php
$con=mysqli_connect("localhost","root","",'employee_management');
$a=$_POST["n"];
$b=$_POST["s"];
$c=$_POST["e"];
$e=$_POST["r"];

function dayCount($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $interval = $start->diff($end);
    $days=$interval->days;
    return ($start>$end) ? -$days : $days;
}

// Echo the result
$days=dayCount($b,$c);

$data="insert into leave_applycation (name,s_date,e_date,t_day,reason) values('$a','$b','$c','$days','$e')";
mysqli_query($con,$data);
header("location:leave_list.php");
?>
