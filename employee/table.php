<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="table.css">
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
                <a href="login.php"><li><i class="fa-regular fa-user"></i><span>Login</span></li></a>
                <a href="#"><li><i class="fa-solid fa-house"></i><span>Contact us</span></li></a>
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
        <div class="head">
         <a href="form.php"><button>Add new member</button></a>
        </div>
        <div class="data">
        <table>
            <tr style="background:#5e8ba5; color:#e9e6e6;">
                <th>id</th>
                <th>Name</th>
                <th>E-mail</th>
                <th>Date of Birth</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            <?php
            $con=mysqli_connect("localhost","root","","ankan");
            $a="select * from std";
            $data=mysqli_query($con,$a);
            $c=1;
            while($row=mysqli_fetch_assoc($data)){
                if($c%2==0){
                ?>
            <tr style="  background: rgb(178, 224, 241);">
               <td><?php echo $row['id'];?></td>
               <td><?php echo $row['Name'];?></td>
               <td><?php echo $row['Email'];?></td>
               <td><?php echo $row['birth'];?></td>
               <td><a href="edit.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-pen-to-square" style="font-size: 20px; color: green;"></i></a></td>
               <td><a href="delete.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-trash" style="font-size: 20px; color: red;"></i></a></td>
            </tr>
            <?php
            $c++;
            }
            else{
                ?>
               <tr style=" background: rgb(198, 231, 243);">
               <td><?php echo $row['id'];?></td>
               <td><?php echo $row['Name'];?></td>
               <td><?php echo $row['Email'];?></td>
               <td><?php echo $row['birth'];?></td>
               <td><a href="edit.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-pen-to-square" style="font-size: 20px; color: green;"></i></a></td>
               <td><a href="delete.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-trash" style="font-size: 20px; color: red;"></i></a></td>
            </tr> 
            <?php
            $c++;
            }
        }
            ?>
        </table>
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
 
