<?php
include("../config/db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM foods WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $food_name = $_POST['food_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    mysqli_query($conn,
    "UPDATE foods SET
    food_name='$food_name',
    price='$price',
    description='$description'
    WHERE id=$id");

    header("Location:view_food.php");
}
?>

<form method="POST">
Food Name:
<input type="text" name="food_name"
value="<?php echo $row['food_name']; ?>"><br><br>

Price:
<input type="number" name="price"
value="<?php echo $row['price']; ?>"><br><br>

Description:
<textarea name="description"><?php echo $row['description']; ?></textarea><br><br>

<button name="update">Update</button>
</form>