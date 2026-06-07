<?php
session_start();
include("../config/db.php");

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password,$row['password']))
        {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];

            header("Location: ../user/dashboard.php");
        }
        else
        {
            echo "Invalid Password";
        }
    }
    else
    {
        echo "User Not Found";
    }
}
?>

<form method="POST">
    <h2>Login</h2>

    Email:
    <input type="email" name="email"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    <button name="login">Login</button>
<br><br><a href="forgot_password.php">Forgot Password?</a>
</form>