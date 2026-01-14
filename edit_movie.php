<?php
include "connection.php";
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: admin_dashboard.php");
    exit;
}

$m_id = (int)$_GET['id'];

// fetch movie
$q = "SELECT * FROM movie WHERE m_id='$m_id'";
$res = mysqli_query($con, $q);
if(mysqli_num_rows($res) == 0){
    echo "Movie not found.";
    exit;
}
$movie = mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $cat = $_POST['category'];
    $link = $_POST['ovie_link'];

    // handle new image
    if(!empty($_FILES['movie_image']['name'])){
        $img = $_FILES['movie_image']['name'];
        $tmp = $_FILES['movie_image']['tmp_name'];
        move_uploaded_file($tmp, "uploads/".$img);
        // remove old image file
        if($movie['movie_image'] != "" && file_exists("uploads/".$movie['movie_image'])){
            @unlink("uploads/".$movie['movie_image']);
        }
        $img_sql = ", movie_image='$img'";
    } else {
        $img_sql = "";
    }

    $update = "UPDATE movie SET title='$title', description='$desc', category='$cat', movie_link='$link' $img_sql WHERE m_id='$m_id'";
    mysqli_query($con, $update);
    header("Location: admin_dashboard.php");
    exit;
}
?>

<h2>Edit Movie</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" value="<?php echo htmlspecialchars($movie['title']); ?>"><br>
    <textarea name="description"><?php echo htmlspecialchars($movie['description']); ?></textarea><br>
    <input type="text" name="category" value="<?php echo htmlspecialchars($movie['category']); ?>"><br>
    <input type="text" name="movie_link" value="<?php echo htmlspecialchars($movie['Movie_link']); ?>"><br>
    Current Image:<br>
    <img src="uploads/<?php echo $movie['Movie_image']; ?>" width="120"><br>
    Change Image: <input type="file" name="movie_image"><br>
    <button type="submit" name="update">Update Movie</button>
</form>