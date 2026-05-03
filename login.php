<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){
        $_SESSION['users']=$email;
        header("Location:index.php");
        exit();
    }else{
        $msg="Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-container">
    <div class="login-box">

        <h1>💰 Finance Tracker</h1>
        <p>Login to manage your finances</p>

        <form method="POST" onsubmit="return validateLogin()">
            <input type="email" id="email" name="email" placeholder="Enter Email">
            <input type="password" id="password" name="password" placeholder="Enter Password">

            <button type="submit" name="login">Login</button>
        </form>

        <?php
        if(isset($msg)){
            echo "<p style='color:red;'>$msg</p>";
        }
        ?>

        <div class="extra-links">
            <a href="register.php">Create Account</a>
             <a href="forgot.php">Forgot Password?</a>
        </div>

    </div>
</div>

<script src="script.js"></script>
</body>
</html>