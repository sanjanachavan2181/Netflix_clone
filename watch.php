<?php
include "connection.php";
$id = $_GET['id'];

$sql = "SELECT * FROM movie WHERE m_id='$id'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>".$row['title']."</h2>";
echo "<video width='600' controls>
        <source src='".$row['movie_link']."' type='video/mp4'>
      </video>";
?>