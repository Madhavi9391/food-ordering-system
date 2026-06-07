<?php
include("../config/db.php");

$search="";

if(isset($_GET['search']))
{
    $search=$_GET['search'];

    $result=mysqli_query($conn,
    "SELECT * FROM foods
    WHERE food_name LIKE '%$search%'");
}
else
{
    $result=mysqli_query($conn,
    "SELECT * FROM foods");
}
?>

<h2>Food Menu</h2>

<form method="GET">
<input type="text"
name="search"
placeholder="Search food">

<button>Search</button>
</form>

<br>

<table border="1">

<tr>
<th>Name</th>
<th>Price</th>
<th>Description</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['food_name']; ?></td>
<td><?php echo $row['price']; ?></td>
<td><?php echo $row['description']; ?></td>
</tr>

<?php } ?>

</table>