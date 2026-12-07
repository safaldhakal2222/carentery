<?php 
session_start();
$user=$_SESSION['username'];
if($user==TRUE){

}
else{
    header("location: login.php");
}
?>
<?php 
if(!isset($_SESSION['username'])){
    header("location: login.php");
    exit();
}
?>
<?php
$conn=mysqli_connect('localhost','root','','college');
if(!$conn){
    die("some technical issue occured . >>>".mysqli_connect_error());
}

$id=$_GET['id'];
$sql="DELETE FROM cars WHERE id =$id";


if(mysqli_query($conn,$sql)){
    header("location: data.php");
    exit();
}
else{
    echo "delete unsucess >>>>".mysqli_error();
}
?>