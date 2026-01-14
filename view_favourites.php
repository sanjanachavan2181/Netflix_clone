<?php
session_start();
include "connection.php";

// user not logged in
if (!isset($_SESSION['u_id'])) {
    header("Location: login.php");
    exit;
}

$uid = intval($_SESSION['u_id']);

// fetch favourites with movie info
$sql = "SELECT f.fav_id, f.m_id, m.title, m.movie_image
        FROM favourites f
        JOIN movie m ON f.m_id = m.m_id
        WHERE f.u_id = '$uid'
        ORDER BY f.fav_id DESC";

$result = mysqli_query($con, $sql);
?>
<h2>Your Favourites</h2>
<?php
if (mysqli_num_rows($result) == 0) {
    echo "No favourites yet.";
} else {
    while ($row = mysqli_fetch_assoc($result)) {

        echo "<div style='margin:15px;'>
                <img src='uploads/".$row['movie_image']."' width='120'><br>
                <b>".$row['title']."</b><br>
                <a href='watch.php?id=".$row['m_id']."'>Watch</a> |
                <a href='remove_fav.php?id=".$row['fav_id']."' onclick=\"return confirm('Remove favourite?')\">Remove</a>
              </div>";
    }
}
?>
