<?php
include "include/header.php";
?>
    <div class="main" id="body">
        <div class="info">
            <span>Enter Your Details</span>
        <form action="add_user_action.php" method="post" enctype="multipart/form-data">
            NAME:<br>
            <input type="text" name="n" placeholder="Enter your full name"><br><br>
            E-MAIL:<br>
            <input type="email" name="e" placeholder="Enter your email"><br><br>
            Image:<br>
            <input type="file" name="i" placeholder="Choose a file"><br><br>
             PASSWORD:<br>
            <input type="password" name="p" placeholder="password"><br><br>
            <button type="submit">Submit</button>
        </form>
        </div>
    </div>
 