<?php
$conn = mysqli_connect("localhost", "root", "", "student_database") 
or die("Connection Failed");

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // STEP 1: Get user by email
    $query = "SELECT * FROM login WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_assoc($result);

    // STEP 2: Check password
    if ($row && password_verify($password, $row['password'])) {
        header("Location:verify.php");
        
    } else {
        echo mysqli_error($conn);
    }
}
?>











<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login form</title>
</head>
<body>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #fff;
            padding: 30px;
            width: 300px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
        }

        input:focus {
            border-color: #007bff;
        }

        .buttons {
            text-align: center;
            margin-top: 10px;
        }

        button.login {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button.login:hover {
            background: #0056b3;
        }
    </style>
     <div class="container">
    <h2>LOGIN FORM</h2>
    
    <form name="form" action="" method="POST">
    <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"   placeholder="Enter Name">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password"  name="password"  placeholder="Enter Email">

        </div>
         <div class="buttons">
            
            <button type="submit" class="login" name="login">Login</button>
        </div>
</body>
</html>