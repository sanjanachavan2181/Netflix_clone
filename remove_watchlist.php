<?php
include "connection.php";
session_start();

// user not logged in OR no ID sent
if (!isset($_SESSION['u_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$w_id = intval($_GET['id']);         // watchlist id
$uid  = intval($_SESSION['u_id']);   // user id from session

// Check if this watchlist item actually belongs to this user
$check = "SELECT * FROM watchlist WHERE w_id='$w_id' AND u_id='$uid'";
$cres = mysqli_query($con, $check);

if (mysqli_num_rows($cres) > 0) {
    mysqli_query($con, "DELETE FROM watchlist WHERE w_id='$w_id' AND u_id='$uid'");
}

// Go back to watchlist page
header("Location: view_watchlist.php");
exit;
?>
