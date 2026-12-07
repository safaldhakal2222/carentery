<?php
session_start();
include("connection.php");

if ( isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql="SELECT * FROM login WHERE user_name='$username';";
    $res=mysqli_query($conn,$sql);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);

        if (password_verify($password, $row['pass'])) {
            $_SESSION['username']=$username;
            header("Location: index1.php?lsuc");
            exit();
        }
    }

    // Reaches here if username not found OR password wrong
    header("Location: login.php?unc");
    exit(); 
}
?>


<!DOCTYPE html>

<head>
    
    <title>Login Page</title>
    <link rel="stylesheet" href="login.css">
   
</head>
<body>



    <div class="login-container">

    <?php 
    
    
    
    if(isset($_GET['unc'])){

        echo '<div class="unsucess-message" id="successMessage">
                     login unsuccessfull!
          </div>';
    }
    ?>  

        <div class="heading">
            <h1>Welcome Back!</h1>
            <p>Login to your account</p>
        </div>

        <form action="login.php" method="POST">

            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username"
                       name="username"
                       placeholder="Enter your username"
                       required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password"
                       name="password"
                       placeholder="Enter your password"
                       required>
            </div>
            
            <button type="submit" name="login">Login</button>

            <p class="register">
                Don't have an account?
                <a href="reg.php">Register</a>
            </p>

        </form>

    </div>

</body>
</html>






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