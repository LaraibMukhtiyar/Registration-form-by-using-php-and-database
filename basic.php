<?php

$conn = mysqli_connect("localhost", "root", "", "student_database")
or die("Connection Failed");

if (isset($_POST['signup'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];

    // Hash password
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO login (name, email, password)
            VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {

        header("Location: login.php");
        exit();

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
    <link rel="stylesheet" type="text/css" href="style.css">
    <a href="login.php"></a>
    <title>Registration form</title>
</head>
<body>
    <div class="container">
    <h2>REGISTRATION FORM</h2>

    <form name="form" action="" method="POST">

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name"   placeholder="Enter Name">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email"  name="email"  placeholder="Enter Email">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter Password">
        </div>

        <div class="buttons">
            <button type="submit" name="signup" class="signup">Sign Up</button>
            <button type="submit" class="login">Login</button>
        </div>
    </form>
</div>


 






</body>
</html>