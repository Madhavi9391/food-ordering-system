<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,
"SELECT foods.food_name,
orders.quantity,
orders.total_price,
orders.order_date
FROM orders
JOIN foods
ON orders.food_id = foods.id
WHERE orders.user_id='$user_id'");
?>

<h2>My Orders</h2>

<table border="1">

<tr>
<th>Food</th>
<th>Quantity</th>
<th>Total Price</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['food_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['total_price']; ?></td>
<td><?php echo $row['order_date']; ?></td>
</tr>

<?php } ?>

</table>