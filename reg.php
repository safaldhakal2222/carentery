
<!DOCTYPE html>


<head>
    

    <title>Registration Page</title>

    <link rel="stylesheet" href="reg.css">
</head>

<body>

    <div class="register-container">
        <?php
        
        if(isset($_GET['suc'])){
            
            echo '<div class="success-message" id="successMessage">
                     registratiion successfull !!
          </div>';
        }
        elseif(isset($_GET['unc'])){
            
            echo '<div class="unsucess-message" id="successMessage">
                     registratiion unsuccessfull!
          </div>';
        }
        elseif(isset($_GET['alr'])){
            
            echo '<div class="unsucess-message" id="successMessage">
                     Account already exist !!!
          </div>';
        }
        ?>

        <div class="heading">
            <h1>Create Account</h1>
            <p>Register to get started</p>
        </div>

        <form action="reg.php" method="POST">

            <div class="input-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname"
                       name="fname"
                       placeholder="Enter your full name"
                       required>
            </div>

            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username"
                       name="uname"
                       placeholder="Choose a username"
                       required>
            </div>

            <div class="input-group">
                <label for="email">Email Address</label>
                <input type="email" id="email"
                       name="email"
                       placeholder="Enter your email"
                       required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password"
                       name="password"
                       placeholder="Create a password"
                       required>
            </div>

            

            <button type="submit" name="register">
                Register
            </button>

            <p class="login">
                Already have an account?
                <a href="login.php">Login</a>
            </p>

        </form>

    </div>

</body>
</html>

<?php 
include("connection.php");
if($_SERVER['REQUEST_METHOD']=='POST' & isset($_POST['register']))
{
    $fname=$_POST['fname'];
    $username=$_POST['uname'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $pass_hash=password_hash($password,PASSWORD_DEFAULT);
    $sql="SELECT * FROM regestion WHERE username='$username' OR email='$email';";
    $run=mysqli_query($conn,$sql);
    
    if(mysqli_num_rows($run)==0){

        $sql="INSERT INTO regestion (fname,username,email,pass) values ('$fname','$username','$email','$pass_hash');";
        $run=mysqli_query($conn,$sql);
        
        $sql1="INSERT INTO login (user_name,pass) values ('$username','$pass_hash');";
        $run1=mysqli_query($conn,$sql1);   

        if($run){
            header("location: reg.php?suc");
            exit();
        }
        else{
            header("location: reg.php?unc");
            exit();
        }
    }       
    else{
        header("location: reg.php?alr");
        exit();
    }
}
?>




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
