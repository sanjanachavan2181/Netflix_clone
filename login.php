<?php
session_start();
include "connection.php";

// If already logged in, don't show login page
// if (isset($_SESSION['u_id'])) {
//     header("Location: index.php");
//     exit;
// }

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $pass  = $_POST['pass'];

    $sql = "SELECT * FROM user WHERE u_email='$email' AND u_pass='$pass'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        $_SESSION['u_id']    = $row['u_id'];
        $_SESSION['u_email'] = $row['u_email'];

        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: url('net.jpg') no-repeat center center/cover;
            height: 100vh;
        }

        /* Blur background layer */
        .blur-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(8px);
            background: rgba(0, 0, 0, 0.5);
        }

        /* Login card */
        .login-box {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 320px;
            padding: 30px;
            transform: translate(-50%, -50%);
            background: rgba(0,0,0,0.7);
            border-radius: 10px;
            color: white;
            text-align: center;
            box-shadow: 0 0 10px black;
        }

        .login-box input {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
        }

        .login-box button {
            width: 95%;
            padding: 12px;
            background: red;
            border: none;
            color: white;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .login-box button:hover {
            background: darkred;
        }

        .error {
            color: #ff4444;
            margin-bottom: 10px;
        }
    </style>

</head>
<body>

<div class="blur-bg"></div>

<div class="login-box">
    <h2>Login</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="pass" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>

