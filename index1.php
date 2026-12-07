<?php 
session_start();
$user=$_SESSION['username'];
if($user==TRUE){

}
else{
    header("location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Car Details</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>
 <?php
include("connection.php");
                     if(isset($_GET['suc'])){
                     echo '<div class="success-message" id="successMessage">
                     Data submitted successfully!
          </div>';
    }
    elseif(isset($_GET['unc'])){
        echo '<div class="unsucess-message" id="successMessage">
                     Data submitted unsuccessfull !!
          </div>';
    }
    if(isset($_GET['lsuc'])){
        echo '<div class="success-message" id="successMessage">
                     login successfully!
          </div>';
    }
    ?>
    
    <div class="container">
<div align="right">
                    <a href="logout.php" class="view-btn">logout</a>
                    </div>
        <div class="heading">
            <h1>Enter Your Car Details</h1>
            <p>Fill in the information about your car</p>
        </div>

        

        <form action="server.php" method="POST">

            <div class="input-group">
                <label for="name">Car Name:</label>
                <input type="text" name="name" id="name" placeholder="Enter your car name" required>
            </div>

            <div class="input-group">
                <label for="year">Car Manufacturing Year:</label>
                <input type="date" name="year" id="year" required>
            </div>

            <div class="input-group">
                <label for="price">Car Price:</label>
                <input type="number" name="price" id="price" placeholder="Enter your car price" min="0" step="0.01"
                    required>
            </div>

            <div class="button  -group">
                <button type="submit" name="submit">
                    Submit Details
                   
                </button>
            </div>
            <br>
                <div class="button-group" >
                     <div align="left">
                    <a href="login.php" class="view-btn">login</a>
                    </div>
                    <div align="right">
                    <a href="data.php" class="view-btn">View Car Details</a>
                    </div>
                
                </div>
                
                
        </form>

    </div>


    <!-- Footer Section -->
    <footer class="footer">

        <h2>Contact Us</h2>

        <p>Email: safaldhakal2222@gmail.com</p>

        <p>Phone: +977 9766049224</p>

        <div class="footer-bottom">
            © 2026 Car Details. All Rights Reserved.
        </div>

    </footer>

</body>
<script>

    setTimeout(function() {

        let message = document.getElementById("successMessage");

        if (message) {
            message.style.opacity = "0";

            setTimeout(function() {
                message.remove();
            }, 250);
        }

    }, 1500);




</script>
</html>