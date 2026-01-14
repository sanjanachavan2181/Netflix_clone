<?php
session_start();
include "connection.php";

// check login
if (!isset($_SESSION['u_id'])) {
    header("Location: login.php");
    exit;
}

$uid = intval($_SESSION['u_id']);
$movie = intval($_GET['m_id']);

if ($movie <= 0) {
    die("Movie ID missing!");
}

// check duplicate
$check = mysqli_query($con, "SELECT * FROM favourites WHERE u_id='$uid' AND m_id='$movie'");

if (mysqli_num_rows($check) > 0) {
    header("Location: ".$_SERVER['HTTP_REFERER']."?msg=already_added");
    exit;
}

// insert
$sql = "INSERT INTO favourites (u_id, m_id) VALUES ('$uid', '$movie')";

if (mysqli_query($con, $sql)) {
    header("Location: ".$_SERVER['HTTP_REFERER']."?msg=added");
    exit;
} else {
    echo "DB ERROR: " . mysqli_error($con);
}
?>
