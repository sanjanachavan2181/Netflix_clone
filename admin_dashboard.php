<?php
include "connection.php";
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}
?>
<h2>Admin Dashboard</h2>
<p><a href="add_movie.php">Add New Movie</a> | <a href="admin_logout.php">Logout</a></p>

<?php
// list all movies
$sql = "SELECT * FROM movie ORDER BY m_id DESC";
$res = mysqli_query($con, $sql);

echo "<table border='1' cellpadding='6'><tr>
        <th>ID</th><th>Title</th><th>Category</th><th>Image</th><th>Actions</th></tr>";
while($row = mysqli_fetch_assoc($res)){
    echo "<tr>
            <td>".$row['m_id']."</td>
            <td>".$row['title']."</td>
            <td>".$row['category']."</td>
            <td>";
            
    if(!empty($row['Movie_image']) && file_exists("uploads/".$row['Movie_image'])){
        echo "<img src='uploads/".$row['Movie_image']."' width='80'>";
    } else {
        echo "No Image";
    }

    echo "</td>
            <td>
                <a href='edit_Movie.php?id=".$row['m_id']."'>Edit</a> |
                <a href='delete_movie.php?id=".$row['m_id']."' 
                   onclick=\"return confirm('Delete this movie?')\">Delete</a>
            </td>
          </tr>";
}


echo "</table>";
?>