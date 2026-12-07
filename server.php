<?php
session_start();
include("connection.php");

// Only logged-in users can add cars


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {

    if (isset($_POST['name'], $_POST['year'], $_POST['price'])) {
        $name  = $_POST['name'];
        $year  = (int) $_POST['year'];
        $price = (float) $_POST['price'];

        $stmt = mysqli_prepare($conn, "INSERT INTO cars (name, year, price) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sid", $name, $year, $price);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index1.php?suc");
        } else {
            header("Location: index1.php?unc");
        }
        exit();
    }
}
?>