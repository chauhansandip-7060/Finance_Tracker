<?php
include("db.php");

if(isset($_POST['register'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check existing email
    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Email already exists');</script>";
    }else{

        $sql = "INSERT INTO users(name,email,password)
                VALUES('$name','$email','$password')";

        if(mysqli_query($conn,$sql)){
            echo "<script>
                    alert('Account Created Successfully');
                    window.location='login.php';
                  </script>";
            exit();
        }else{
            echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-container">
    <div class="login-box">

        <h1>💰 Finance Tracker</h1>
        <p>Create your account</p>

        <form method="POST" onsubmit="return validateRegister()">
            <input type="text" id="name" name="name" placeholder="Enter Name" required>
            <input type="email" id="email" name="email" placeholder="Enter Email" required>
            <input type="password" id="password" name="password" placeholder="Enter Password" required>

            <button type="submit" name="register">Create Account</button>
        </form>

        <div class="extra-links">
            <a href="login.php">Already have account? Login</a>
        </div>

    </div>
</div>

<script src="script.js"></script>
</body>
</html>