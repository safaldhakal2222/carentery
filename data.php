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



// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'college');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve all car records
$sql = "SELECT * FROM cars";
$result = mysqli_query($conn, $sql);

?>

<html>
<head>
    
    <title>View Car Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="heading">
        <h1>Car Details</h1>
        <p>All registered cars are displayed below.</p>
    </div>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>SN</th>
            <th>Car Name</th>
            <th>Manufacturing Year</th>
            <th>Car Price</th>
            <th>Delete</th>
        </tr>

        <?php
        $count=1;
        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $count++; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['year']); ?></td>
            <td><?php echo "Rs. ".htmlspecialchars($row['price']); ?></td>
            <td><a href="delete.php?id=<?php echo $row['id']; ?>"
               >
               🗑️ 
            </a>
        </td>
        </tr>

        <?php
            }

        } else {
            echo "<tr><td colspan='4'>No car records found.</td></tr>";
        }
        ?>

    </table>

    <br>

    <div class ="button-group">
    <a href="index1.php" class="view-btn">Add Another Car</a>
        
</div>
</div>


</body>
</html>

<?php
mysqli_close($conn);
?>
