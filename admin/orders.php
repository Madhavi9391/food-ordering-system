<?php
include("../config/db.php");

$result = mysqli_query($conn,
"SELECT users.name,
foods.food_name,
orders.quantity,
orders.total_price,
orders.order_date
FROM orders
JOIN users ON orders.user_id=users.id
JOIN foods ON orders.food_id=foods.id");
?>

<h2>All Orders</h2>

<table border="1">

<tr>
<th>User</th>
<th>Food</th>
<th>Quantity</th>
<th>Total</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['food_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['total_price']; ?></td>
<td><?php echo $row['order_date']; ?></td>
</tr>

<?php } ?>

</table>