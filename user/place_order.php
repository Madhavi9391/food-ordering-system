<?php
session_start();
include("../config/db.php");

if(isset($_POST['order']))
{
    $user_id = $_SESSION['user_id'];
    $food_id = $_POST['food_id'];
    $quantity = $_POST['quantity'];

    $food = mysqli_query($conn,
    "SELECT * FROM foods WHERE id='$food_id'");

    $row = mysqli_fetch_assoc($food);

    $total_price = $row['price'] * $quantity;

    mysqli_query($conn,
    "INSERT INTO orders(user_id,food_id,quantity,total_price)
    VALUES('$user_id','$food_id','$quantity','$total_price')");

    echo "Order Placed Successfully";
}

$result = mysqli_query($conn,"SELECT * FROM foods");
?>

<h2>Place Order</h2>

<form method="POST">

Food:
<select name="food_id">

<?php while($food=mysqli_fetch_assoc($result)){ ?>

<option value="<?php echo $food['id']; ?>">
<?php echo $food['food_name']; ?>
</option>

<?php } ?>

</select>

<br><br>

Quantity:
<input type="number" name="quantity" min="1" required>

<br><br>

<button name="order">Place Order</button>

</form>