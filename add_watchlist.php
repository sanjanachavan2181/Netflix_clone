<?php
session_start();
include "connection.php";

// Ensure user is logged in
if(!isset($_SESSION['u_id'])){
    header("Location: login.php");
    exit();
}

$uid_real = $_SESSION['u_id'];     // logged in user ID

// movie ID from URL
if(!isset($_GET['m_id'])){
    header("Location: index.php?msg=no_movie_id");
    exit();
}

$movie = $_GET['m_id'];

// Prevent duplicate entries
$check = mysqli_query($con, "SELECT * FROM watchlist WHERE u_id='$uid_real' AND m_id='$movie'");
if(mysqli_num_rows($check) > 0){
    header("Location: index.php?msg=already_added");
    exit();
}

// Insert into watchlist
$sql = "INSERT INTO watchlist (u_id, m_id, added_at)
        VALUES ('$uid_real', '$movie', NOW())";

mysqli_query($con, $sql);

header("Location: index.php?msg=added");
exit();
?>

