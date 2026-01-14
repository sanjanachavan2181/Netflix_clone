<?php
include 'connection.php';

$sql = "SELECT * FROM movie";
$result = mysqli_query($con, $sql);

echo "<h3>All Movies</h3>";

while($row = mysqli_fetch_assoc($result)){
    echo "<div>";
    echo "<img src='".$row['poster']."' width='150'><br>";
    echo "<b>".$row['title']."</b><br>";
    echo $row['category']."<br>";

    // Add to watchlist button
    echo "<a href='watchlist_add.php?id=".$row['id']."'>Add to Watchlist</a>";

    echo "</div><br>";
}
?>