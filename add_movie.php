<?php
include "connection.php";

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $cat = $_POST['category'];
    $link = $_POST['movie_link'];

    // upload image
    $img = $_FILES['movie_image']['name'];
    $tmp = $_FILES['movie_image']['tmp_name'];
    move_uploaded_file($tmp, "uploads/".$img);

    $sql = "INSERT INTO movie (title, description, category, movie_link, movie_image)
            VALUES ('$title', '$desc', '$cat', '$link', '$img')";

    if(mysqli_query($con, $sql)){
        echo "Movie Added!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Movie Title"><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <input type="text" name="category" placeholder="Category ID"><br>
    <input type="text" name="movie_link" placeholder="Video Link"><br>
    <input type="file" name="movie_image"><br>
    <button type="submit" name="submit">Add Movie</button>
</form>