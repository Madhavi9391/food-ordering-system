<?php
include("../config/db.php");

if(isset($_POST['add']))
{
    $food_name = $_POST['food_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $sql = "INSERT INTO foods(food_name,price,description)
            VALUES('$food_name','$price','$description')";

    if(mysqli_query($conn,$sql))
    {
        echo "Food Added Successfully";
    }
}
?>

<form method="POST">
    <h2>Add Food Item</h2>

    Food Name:
    <input type="text" name="food_name"><br><br>

    Price:
    <input type="number" name="price"><br><br>

    Description:
    <textarea name="description"></textarea><br><br>

    <button name="add">Add Food</button>
</form>