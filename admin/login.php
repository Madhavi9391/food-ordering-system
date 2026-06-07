<?php
session_start();
include("../config/db.php");

if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];

    $result=mysqli_query($conn,
    "SELECT * FROM admin
    WHERE username='$username'
    AND password='$password'");

    if(mysqli_num_rows($result)>0)
    {
        $_SESSION['admin']=$username;
        header("Location:dashboard.php");
    }
    else
    {
        echo "Invalid Login";
    }
}
?>

<form method="POST">
<h2>Admin Login</h2>

Username:
<input type="text" name="username"><br><br>

Password:
<input type="password" name="password"><br><br>

<button name="login">Login</button>
</form>