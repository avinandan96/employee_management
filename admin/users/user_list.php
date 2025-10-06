<?php
include "include/header.php";
?>
<table id="employeeTable">
  <thead>
    <tr>
        <th>id</th>
        <th>Name</th>
        <th>E-mail</th>
        <th>Image</th>
        <th>Password</th>         
        <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php
            $con=mysqli_connect("localhost","root","","employee_management");
            $a="select * from users";
            $data=mysqli_query($con,$a);
            
            $a=1;
            while($row=mysqli_fetch_assoc($data)){
                
                ?>
    <tr>
      <td data-label="Name"><?php echo $a;$a++;?></td>
      <td data-label="Position"><?php echo $row['name'];?></td>
      <td data-label="Office"><?php echo $row['email'];?></td>
      <td data-label="Age"><img style="width:60px; height:50px;" src="assets/image/uploads/<?php echo $row['image'];?>"></td>
      <td data-label="Start date"><?php echo $row['password'];?></td>
      <td data-label="Action">
        <div class="action-icons">
          <a href="edit_user.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-pen-to-square" style="font-size: 20px; color: green;"></i></a>
          <a href="delete_user.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-trash" style="font-size: 20px; color: red;"></i></a>
        </div>
      </td>
    </tr>
    <?php
            
            }
        
            ?>
    
  </tbody>
</table>

