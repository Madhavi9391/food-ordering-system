<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../auth/login.php");
    exit();
}
?>

<h1>Welcome <?php echo $_SESSION['name']; ?></h1>

<br><br>
<a href="menu.php">View Food Menu</a>
<br><br>
<a href="place_order.php">Place Order</a>
<br><br>
<a href="order_history.php">My Orders</a>
<br><br>
<a href="../auth/logout.php">Logout</a>