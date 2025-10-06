<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="add_leave.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="left_slide" id="slide">
        <div class="logo">
            <div class="img"><img src="hh.jpg"></div>
            <h2 id="h">Admin</h2>
        </div>
        <div class="con">
            <ul id="oo">
                <a href="login.php"><li><i class="fa-regular fa-user"></i><span>Dashboard</span></li></a>
                <a href="user_list.php"><li><i class="fa-solid fa-users"></i><span>Users</span></li></a>
                <a href="#"><li><i class="fa-brands fa-chrome"></i><span>Student details</span></li></a>
                <a href="#"><li><i class="fa-brands fa-font-awesome"></i><span>Teachers details</span></li></a>
                <a href="#"><li><i class="fa-brands fa-phoenix-squadron"></i><span>Management</span></li></a>
                <a href="#"><li><i class="fa-solid fa-masks-theater"></i><span>About us</span></li></a>
                <a href="#"><li><i class="fa-solid fa-van-shuttle"></i><span>How can i help you</span></li></a>
               
            </ul>
        </div>
    </div>
    <div class="header" id="hh">
       <div class="sub_header"><a href="#" onclick="sort()"><i class="fa-solid fa-bars"></i></a></div>
       <div class="sub_header1">
         <i class="fa-solid fa-envelope"></i>
         <i class="fa-solid fa-comment"></i>
         <div class="image"><img src="men.jfif"></div><h3>Ankan Bar</h3>
       </div>
    </div>
    <div class="main" id="body">
        <div class="info">
            <span>Enter Your leave Details</span>
             <?php
            $con=mysqli_connect("localhost","root","","employee_management");
            $id=$_GET['a'];
            $se="select * from leave_applycation where id='$id'";
            $data=mysqli_query($con,$se);
            $row=mysqli_fetch_assoc($data);
            ?>
        <form action="edit_leave_action.php" method="post">
            FULL NAME:<br>
            <input name="n" value=<?php echo $row["name"];?>><br><br>
            START DATE:<br>
            <input name="s" value=<?php echo $row["s_date"];?>><br><br>
            END DATE:<br>
            <input name="e" value=<?php echo $row["e_date"];?>><br><br>
            TOTAL DAY:<br>
            <input name="t" value=<?php echo $row["t_day"];?>><br><br>
             REASON:<br>
            <input class="re" name="r" value=<?php echo $row["reason"];?>><br><br>
             STATUS:<br>
            <input  name="st" value=<?php echo $row["status"];?>><br><br>
            <input type="hidden" name="i"value=<?php echo $row["id"];?>><br>
            <button type="submit">Submit</button>
        </form>
        </div>
    </div>
    <!-- <div class="footer"></div> -->
</body>
<script>
    function sort(){
        if(slide.style.width=="5%"&&body.style.width=="95%"&&hh.style.width=="95%"&&h.style.display=="none"){
            document.getElementById("slide").style.width="16.6%";
            document.getElementById("hh").style.width="83.3%";
            document.getElementById("body").style.width="83.3%";
            document.getElementById("h").style.display="block";
        }
        else{
            document.getElementById("slide").style.width="5%";
            document.getElementById("hh").style.width="95%";
            document.getElementById("body").style.width="95%";
            document.getElementById("h").style.display="none";
        }

      
      let s=document.getElementById("oo");
      let u=s.getElementsByTagName('li').length;
    
    for(let i=0;i<u;i++){
        if(document.getElementsByTagName('span')[i].style.display=="none")
        document.getElementsByTagName('span')[i].style.display="block";
      
      else
      document.getElementsByTagName('span')[i].style.display="none";
      
    }
}
    
</script>
</html>
 
