<?php
include("../config/db.php");

if(isset($_POST['reset']))
{
    $email=$_POST['email'];
    $newpass=password_hash($_POST['password'],PASSWORD_DEFAULT);

    mysqli_query($conn,
    "UPDATE users
    SET password='$newpass'
    WHERE email='$email'");

    echo "Password Updated";
}
?>

<form method="POST">

Email:
<input type="email" name="email"><br><br>

New Password:
<input type="password" name="password"><br><br>

<button name="reset">Reset Password</button>

</form>