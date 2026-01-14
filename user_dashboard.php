<?php
session_start();
include "connection.php";

if(!isset($_SESSION['u_id'])){
    header("location: login.php");
    exit();
}

$uid = $_SESSION['u_id'];

// Fetch user details
$u_sql = "SELECT * FROM users WHERE u_id = '$uid'";
$u_run = mysqli_query($conn, $u_sql);
$user = mysqli_fetch_assoc($u_run);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo $user['u_name']; ?></h2>
<p>Email: <?php echo $user['u_email']; ?></p>
<p>Member Since: <?php echo $user['u_created_at']; ?></p>

<hr>

<h3>Your Watchlist</h3>

<?php
$w_sql = "SELECT movies.* FROM watchlist 
          JOIN movies ON watchlist.m_id = movies.m_id 
          WHERE watchlist.u_id = '$uid'";
$w_run = mysqli_query($conn, $w_sql);

if(mysqli_num_rows($w_run) > 0){
    while($movie = mysqli_fetch_assoc($w_run)){
        echo "<div>";
        echo "<img src='".$movie['movie_image']."' width='120'><br>";
        echo "<b>".$movie['title']."</b><br>";
        echo $movie['category']."<br><br>";
        echo "</div>";
    }
} else {
    echo "No movies in watchlist.";
}
?>

<hr>

<h3>Your Favourites</h3>

<?php
$f_sql = "SELECT movies.* FROM favourites 
          JOIN movies ON favourites.m_id = movies.m_id 
          WHERE favourites.u_id = '$uid'";
$f_run = mysqli_query($conn, $f_sql);

if(mysqli_num_rows($f_run) > 0){
    while($movie = mysqli_fetch_assoc($f_run)){
        echo "<div>";
        echo "<img src='".$movie['movie_image']."' width='120'><br>";
        echo "<b>".$movie['title']."</b><br>";
        echo $movie['category']."<br><br>";
        echo "</div>";
    }
} else {
    echo "No favourite movies.";
}
?>

<br><br>
<a href="logout.php">Logout</a>

</body>
</html>