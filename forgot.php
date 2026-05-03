<?php
include("db.php");

if(isset($_POST['reset'])){

    $email = $_POST['email'];
    $newPassword = $_POST['password'];

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        mysqli_query($conn,
        "UPDATE users
         SET password='$newPassword'
         WHERE email='$email'");

        echo "<script>
                alert('Password Updated Successfully');
                window.location='login.php';
              </script>";
        exit();

    }else{
        echo "<script>alert('Email not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-container">
    <div class="login-box">

        <h1>🔐 Reset Password</h1>
        <p>Enter your email and new password</p>

        <form method="POST" onsubmit="return validateForgot()">

            <input type="email"
                   id="email"
                   name="email"
                   placeholder="Enter Email"
                   required>

            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Enter New Password"
                   required>

            <button type="submit" name="reset">
                Reset Password
            </button>

        </form>

        <div class="extra-links">
            <a href="login.php">Back to Login</a>
        </div>

    </div>
</div>

<script src="script.js"></script>
</body>
</html>