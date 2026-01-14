<?php
include "connection.php";
session_start();
if(!isset($_SESSION['admin']) || !isset($_GET['id'])){
    header("Location: admin_login.php");
    exit;
}

$m_id = (int)$_GET['id'];
// get image filename to remove
$q = "SELECT movie_image FROM movie WHERE m_id='$m_id'";
$r = mysqli_query($con, $q);
if(mysqli_num_rows($r) > 0){
    $row = mysqli_fetch_assoc($r);
    $img = $row['movie_image'];
    // delete DB record
    mysqli_query($con, "DELETE FROM movie WHERE m_id='$m_id'");
    // delete file if exists
    if($img != "" && file_exists("uploads/".$img)){
        @unlink("uploads/".$img);
    }
}

header("Location: admin_dashboard.php");
exit;
?>