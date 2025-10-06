<?php
include "include/header.php";
?>
    <div class="main" id="body">
        <div class="main_view">
            <?php
            $con=mysqli_connect("localhost","root","","employee_management");
            $id=$_GET["a"];
            $data="select * from users where id='$id'";
            $sq=mysqli_query($con,$data);
            $row=mysqli_fetch_assoc($sq)
            ?>
            <div class="person">
                <div class="image"><img src="assets/image/uploads/<?php echo $row["image"];?>"></div>
                <h3><?php echo $row["name"];?></h3>
            </div>
            <div class="input">
                <input type="text" placeholder="Type a message">
            <div class="icon"><i class="fa-solid fa-paper-plane"></i></div>
            </div>
        </div>


        <div class="main_chat">
        <?php
         $con=mysqli_connect("localhost","root","","employee_management");
         $data="select * from users";
         $sq=mysqli_query($con,$data);
         while($row=mysqli_fetch_assoc($sq)){
        ?>
            <a href="chat_view.php?a=<?php echo $row["id"];?>"><div class="person">
                <div class="image"><img style="height:30px" src="assets/image/uploads/<?php echo $row["image"];?>"></div>
                <h3 style="color:#f3e7e7;"><?php echo $row["name"];?></h3>
            </div></a>
            <?php
            }
            ?>
        </div>
    </div>
