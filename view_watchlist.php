<?php
session_start();
include "connection.php";

// Check login
if(!isset($_SESSION['u_id'])){
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['u_id']; // logged in user ID

$sql = "SELECT w.w_id, w.m_id, w.added_at, m.title, m.movie_image
        FROM watchlist w
        JOIN movie m ON w.m_id = m.m_id
        WHERE w.u_id = '$uid'
        ORDER BY w.added_at DESC";

$result = mysqli_query($con, $sql);
?>
<h2>Your Watchlist</h2>
<?php
if(mysqli_num_rows($result) == 0){
    echo "Watchlist is empty.";
} else {
    while($row = mysqli_fetch_assoc($result)){
        $img = $row['movie_image'];  // FIX: correct column name
        
        echo "<div style='margin:15px;'>
                <img src='uploads/$img' width='120'><br>
                <b>".$row['title']."</b><br>
                Added: ".$row['added_at']."<br>
                <a href='watch.php?id=".$row['m_id']."'>Watch</a> |
                <a href='remove_watchlist.php?id=".$row['w_id']."' onclick=\"return confirm('Remove from watchlist?')\">Remove</a>
              </div>";
    }
}
?>
