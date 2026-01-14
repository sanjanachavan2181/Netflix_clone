<?php
include "connection.php";

$id = $_GET['id'];

$sql = "SELECT * FROM movies WHERE id=$id";
$res = mysqli_query($con, $sql);
$movie = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
<title>Playing: <?php echo $movie['title']; ?></title>
<style>
body{
    margin:0;
    padding:0;
    background:#000;
}

video{
    width:100%;
    height:100vh;
    object-fit:cover;
}
</style>
</head>
<body>

<video controls autoplay>
    <source src="uploads/<?php echo $movie['video']; ?>" type="video/mp4">
</video>

</body>
</html>
