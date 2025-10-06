<?php
include "include/header.php";
?>
    <div class="main" id="body">
        <div class="info">
            <span>Enter Your Details</span>
            <?php
            $con=mysqli_connect("localhost","root","","employee_management");
            $id=$_GET['a'];
            $se="select * from users where id='$id'";
            $data=mysqli_query($con,$se);
            $row=mysqli_fetch_assoc($data);
            ?>
        <form action="edit_user_action.php" method="post" enctype="multipart/form-data">
            NAME:<br>
            <input name="n" value=<?php echo $row['name']?>><br><br>
            E-MAIL:<br>
            <input name="e" value=<?php echo $row['email']?>><br><br>
            IMAGE:<br>
            <input type="file" name="i" value=<?php echo $row['image'];?>>
            password:<br>
            <input  name="d" value=<?php echo $row['password']?>><br><br>
            <input  type="hidden" name="id" value=<?php echo $row['id']?>><br><br>
            <button type="submit">Submit</button>
        </form>
        </div>
    </div>
 