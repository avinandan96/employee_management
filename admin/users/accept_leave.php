<?php
include "include/header.php";
?>
    <div class="main" id="body">
        <div class="head">
         <a href="add_leave.php"><button>Apply leave</button></a>
        </div>
        <div class="data">
        <table>
            <tr style="background:#5e8ba5; color:#e9e6e6;">
                <th>id</th>
                <th>Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Total Day</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            <?php
            $con=mysqli_connect("localhost","root","","employee_management");
            $a="select * from leave_applycation";
            $data=mysqli_query($con,$a);
            $c=1;
            while($row=mysqli_fetch_assoc($data)){
                if($c%2==0){
                ?>
            <tr style="  background: rgb(139, 212, 238);">
               <td><?php echo $row['id'];?></td>
               <td><?php echo $row['name'];?></td>
               <td><?php echo $row['s_date'];?></td>
               <td><?php echo $row['e_date'];?></td>
               <td><?php echo $row['t_day'];?></td>
               <td><?php echo $row['reason'];?></td>

               <td><a href="action_approve.php?id=<?php echo $row["id"];?>"><button class="b1">Approve</button></a><a href="action_approve.php?id=<?php echo $row["id"];?>"><button class="b2">Regect</button></a></td>

               <td><a href="edit_leave.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-pen-to-square" style="font-size: 20px; color: green;"></i></a></td>
               <td><a href="delete_user.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-trash" style="font-size: 20px; color: red;"></i></a></td>
            </tr>
            <?php
            $c++;
            }
            else{
                ?>
                <tr style=" background: rgb(198, 231, 243);">
                   <td><?php echo $row['id'];?></td>
                   <td><?php echo $row['name'];?></td>
                   <td><?php echo $row['s_date'];?></td>
                   <td><?php echo $row['e_date'];?></td>
                   <td><?php echo $row['t_day'];?></td>
                   <td><?php echo $row['reason'];?></td>

                   <td><a href="action_approve.php?id=<?php echo $row["id"];?>"><button class="b1">Approve</button></a><a href="action_approve.php?id=<?php echo $row["id"];?>"><button class="b2">Regect</button></a></td>

                   <td><a href="edit_leave.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-pen-to-square" style="font-size: 20px; color: green;"></i></a></td>
                   <td><a href="leave_delete.php?a=<?php echo $row['id'];?>"><i class="fa-solid fa-trash" style="font-size: 20px; color: red;"></i></a></td>
                </tr> 
            <?php
            $c++;
            }
        }
            ?>
        </table>
        </div>
    </div>
