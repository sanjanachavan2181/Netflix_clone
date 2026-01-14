<?php
include "connection.php";
session_start();

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    // adjust column names if your admin table differs
    $sql = "SELECT * FROM admin WHERE a_email='$email' AND a_pass='$pass'";
    $res = mysqli_query($con, $sql);
    if(mysqli_num_rows($res) > 0){
        $admin = mysqli_fetch_assoc($res);
        $_SESSION['admin'] = $admin['a_email'];
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $err = "Invalid credentials.";
    }
}
?>
<h2>Admin Login</h2>
<?php if(isset($err)) echo "<p style='color:red;'>$err</p>"; ?>
<form method="POST">
    <input type="email" name="email" placeholder="Admin Email" required><br>
    <input type="password" name="pass" placeholder="Password" required><br>
    <button type="submit" name="login">Login</button>
</form>