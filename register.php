<?php
include "connection.php";

$message = "";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $sql = "INSERT INTO user (u_name, u_email, u_pass, u_created_at) 
            VALUES ('$name', '$email', '$pass', NOW())";

    $result = mysqli_query($con, $sql);

    if ($result) {
        $message = "Registered Successfully!";
    } else {
        $message = "Error: " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Netflix Clone</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('assets/netflix-bg.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 350px;
            padding: 40px;
            background: rgba(0, 0, 0, 0.78);
            border-radius: 10px;
            color: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
            text-align: center;
        }

        .container h2 {
            margin-bottom: 20px;
            font-size: 28px;
        }

        .container input {
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border-radius: 5px;
            border: none;
            background: #333;
            color: white;
            font-size: 16px;
        }

        .container button {
            width: 100%;
            padding: 14px;
            margin-top: 15px;
            background: #e50914;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
        }

        .container button:hover {
            background: #f6121d;
        }

        .message {
            margin-top: 10px;
            color: #00ff6a;
            font-size: 16px;
        }

        a {
            color: #ddd;
            text-decoration: none;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Create Account</h2>

    <?php if ($message != "") { ?>
        <p class="message"><?= $message ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="pass" placeholder="Enter Password" required>
        <button type="submit" name="submit">Register</button>
    </form>

    <p style="margin-top:15px;">
        Already have an account? <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>
