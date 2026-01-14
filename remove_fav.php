<?php
session_start();
include "connection.php";

// check login
if (!isset($_SESSION['u_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: view_favourites.php");
    exit;
}

$fav_id = intval($_GET['id']);
$uid = intval($_SESSION['u_id']);   // correct session value

// check if favourite belongs to logged in user
$check = mysqli_query($con, 
    "SELECT * FROM favourites WHERE fav_id='$fav_id' AND u_id='$uid'"
);

if (mysqli_num_rows($check) > 0) {
    mysqli_query($con, 
        "DELETE FROM favourites WHERE fav_id='$fav_id' AND u_id='$uid'"
    );
}

// return to same page
header("Location: view_favourites.php");
exit;
?>
