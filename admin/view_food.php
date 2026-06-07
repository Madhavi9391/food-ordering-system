<?php
include("../config/db.php");

$result = mysqli_query($conn,"SELECT * FROM foods");
?>

<h2>Manage Food Items</h2>

<a href="add_food.php">Add New Food</a>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Actions</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['food_name']; ?></td>
<td><?php echo $row['price']; ?></td>

<td>
<a href="edit_food.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a href="delete_food.php?id=<?php echo $row['id']; ?>">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>