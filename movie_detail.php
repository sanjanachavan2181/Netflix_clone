<?php
session_start();
include "connection.php";

if(!isset($_GET['m_id'])){
    die("Movie ID missing!");
}

$id = intval($_GET['m_id']);
$sql = mysqli_query($con, "SELECT * FROM movie WHERE m_id='$id'");
$movie = mysqli_fetch_assoc($sql);

$video = $movie['Movie_link'];

// YouTube link convert
if (strpos($video, "youtube") !== false || strpos($video, "youtu.be") !== false) {
    $video = str_replace("watch?v=", "embed/", $video);
    $video = str_replace("youtu.be/", "youtube.com/embed/", $video);
}
?>
<!DOCTYPE html>
<html>
<head>
<style>

body{
    margin:0;
    background:black;
    color:white;
    font-family:Arial;
}

.banner{
    height:450px;
    background:url("<?php echo $movie['Movie_image']; ?>") no-repeat center/cover;
    position:relative;
}

.banner-overlay{
    width:100%;
    height:450px;
    position:absolute;
    background:linear-gradient(to top, black, transparent);
}

.movie-info{
    position:absolute;
    bottom:40px;
    left:40px;
}

.movie-title{
    font-size:45px;
    font-weight:bold;
}

.btn{
    padding:12px 25px;
    background:rgba(255,255,255,0.2);
    border:none;
    color:white;
    font-size:18px;
    cursor:pointer;
    border-radius:5px;
}

.btn-play{
    background:red;
}

.video-box{
    width:80%;
    margin:40px auto;
}

</style>
</head>

<body>

<!-- BANNER -->
<div class="banner">
    <div class="banner-overlay"></div>

    <div class="movie-info">
        <div class="movie-title"><?php echo $movie['title']; ?></div>

        <button class="btn btn-play" onclick="document.getElementById('player').scrollIntoView();">
            ▶ Play
        </button>

        <a href="add_fav.php?m_id=<?php echo $movie['m_id']; ?>">
            <button class="btn">❤️ Add to Favourites</button>
        </a>
    </div>
</div>

<!-- PLAYER -->
<div class="video-box" id="player">
    <iframe width="100%" height="450" 
            src="<?php echo $video; ?>" 
            frameborder="0" allowfullscreen>
    </iframe>
</div>

<!-- DESCRIPTION -->
<div style="width:80%; margin:auto; font-size:18px; line-height:25px;">
    <h2>Description</h2>
    <p><?php echo $movie['Description']; ?></p>
</div>

</body>
</html>
