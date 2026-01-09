<?php

$name = $email = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST["name"];
    $email    = $_POST["email"];
    $password = $_POST["password"];
    $confirm  = $_POST["confirm_password"];

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $errors[] = "All fields are required.";
    }

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }


    if (empty($errors)) {
        $print_name  = htmlspecialchars($name);
        $print_email = htmlspecialchars($email);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }
        .container {
            width: 400px;
            background: #fff;
            padding: 20px;
            margin: 50px auto;
            border-radius: 5px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }
        .error {
            color: red;
            background: #ffe6e6;
            padding: 8px;
            margin-bottom: 10px;
        }
        .success {
            color: green;
            background: #e6ffe6;
            padding: 10px;
        }
        button {
            padding: 10px;
            width: 100%;
            background: #007bff;
            color: white;
            border: none;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>User Registration</h2>

    <!-- Display Errors -->
    <?php
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<div class='error'>$error</div>";
        }
    }
    ?>

    <!-- Display Success -->
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) {
        echo "<div class='success'>";
        echo "<h3>Registration Successful</h3>";
        echo "Name: $print_name <br>";
        echo "Email: $print_email";
        echo "</div>";
    }
    ?>

    <!-- Registration Form -->
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Enter Name">
        <input type="email" name="email" placeholder="Enter Email">
        <input type="password" name="password" placeholder="Enter Password">
        <input type="password" name="confirm_password" placeholder="Confirm Password">
        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
