<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location:login.php");
    exit();
}

$users=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));

$foods=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM foods"));

$orders=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM orders"));
?>

<h1>Admin Dashboard</h1>

<h3>Total Users: <?php echo $users; ?></h3>

<h3>Total Foods: <?php echo $foods; ?></h3>

<h3>Total Orders: <?php echo $orders; ?></h3>

<br>

<a href="view_food.php">Manage Foods</a>

<br><br>

<a href="orders.php">View Orders</a>