<?php
session_start();
include 'connection.php';

if(!isset($_SESSION['u_id'])){
    header("Location: login.php");
    exit();
}

$u_id = $_SESSION['u_id'];

// Fetch Categories
$cat_sql = "SELECT DISTINCT category FROM movie";
$cat_res = mysqli_query($con, $cat_sql);

// Search Movies
$search = "";
$category_filter = "";

$query = "SELECT * FROM movie WHERE 1";

if(isset($_GET['search']) && $_GET['search'] != ""){
    $search = $_GET['search'];
    $query .= " AND title LIKE '%$search%'";
}

if(isset($_GET['category']) && $_GET['category'] != ""){
    $category_filter = $_GET['category'];
    $query .= " AND category='$category_filter'";
}

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Netflix Clone - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
    body{
    background:#000;
    margin:0;
    padding:0;
    font-family:Arial;
    color:white;
}

/* HERO BANNER */
.hero{
    width:100%;
    height:90vh;
    background:url('assets/banner.jpg') no-repeat center center/cover;
    position:relative;
}

.overlay{
    width:100%;
    height:100%;
    position:absolute;
    background:rgba(0,0,0,0.6);
}

.hero-content{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    text-align:center;
    width:60%;
}

.hero-content h1{
    font-size:50px;
    font-weight:900;
}

.hero-content h3{
    margin-top:15px;
    font-size:22px;
}

.hero-form{
    margin-top:20px;
}

.hero-form input{
    padding:15px;
    width:50%;
    border:none;
    font-size:18px;
}

.hero-form a{
    padding:15px 25px;
    background:red;
    color:white;
    border:none;
    font-size:18px;
    cursor:pointer;
}

/* NAVBAR */
.nav{
    width:100%;
    background:#111;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:99;
}

.nav-left h2{
    color:red;
    margin:0;
    font-size:30px;
}

.nav-right a{
    color:white;
    margin-left:20px;
    text-decoration:none;
    font-size:18px;
}

/* MOVIE ROW */
.section-title{
    margin-left:40px;
    margin-top:40px;
    font-size:28px;
}

.movie-row{
    display:flex;
    overflow-x:auto;
    padding:20px;
}

.movie-row::-webkit-scrollbar{
    height:7px;
}

.movie-card{
    width:500px;
    margin-right:20px;
    background:#111;
    border-radius:8px;
    overflow:hidden;
}

.movie-card img{
    width:400px;
    height:500px;
    object-fit:cover;
}
.movie-card:hover{
    transform: scale(1.08);
    filter: brightness(1.2);
    cursor: pointer;
    
}

.movie-info{
    padding:10px;
    font-size:16px;
    text-align:center;
}

.movie-btns{
    display:flex;
    justify-content:space-around;
    padding:10px;
}

.movie-btns a{
    background:red;
    padding:5px 10px;
    color:white;
    text-decoration:none;
    border-radius:5px;
    font-size:14px;
}
/* CATEGORY SECTIONS */
.category {
    background: black;
    padding: 40px;
    color: white;
}

.category h2 {
    font-size: 28px;
    margin-bottom: 20px;
}

.category-row {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    padding-bottom: 10px;
}

.category-row img {
    height:250px;
    width:250px ;
    border-radius:3px;
    cursor: pointer;
    transition: 
        transform 0.25s ease,
        filter 0.25s ease,
        box-shadow 0.25s ease;

}

/* SOFT NETFLIX HOVER EFFECT */
.category-row img:hover {
    transform: scale(1.07);          /* slight zoom */
    filter: brightness(1.2);         /* light glow */
    box-shadow: 0 0 12px rgba(255, 255, 255, 0.35); /* soft light */
    z-index: 2;
}
.join-btn {
    display: inline-block;
    padding: 12px 30px;
    background: #e50914;
    color: #fff;
    font-size: 20px;
    font-weight: bold;
    border-radius: 4px;
    text-decoration: none;
    transition: 0.3s;
}

.join-btn:hover {
    background: #f6121d;
}
/* HIDE SCROLLBAR */
.category-row::-webkit-scrollbar {
    display: none;
}
.category-row {
    -ms-overflow-style: none; /* IE + Edge */
    scrollbar-width: none; /* Firefox */
}

/* ARROW BUTTONS */
.arrow-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0,0,0,0.5);
    color: white;
    font-size: 30px;
    width: 45px;
    height: 70px;
    border-radius: 4px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    z-index: 5;
}

.arrow-left { left: 10px; }
.arrow-right { right: 10px; }

.arrow-btn:hover {
    background: rgba(0,0,0,0.8);
}





    </style>
</head>

<body>

   
<!-- NAVBAR -->
<div class="nav">
    <div class="nav-left">
        <h2>NETFLIX</h2>
    </div>
    <div class="nav-right">
        <a href="index.php">Home</a>
        <a href="view_watchlist.php">Watchlist</a>
        <a href="view_favourites.php">Favourites</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- CATEGORY LIST -->
<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search movie..." value="<?php echo $search; ?>">
        <select name="category">
            <option value="">All Categories</option>
            <?php while($c = mysqli_fetch_assoc($cat_res)){ ?>
                <option value="<?php echo $c['category']; ?>" <?php if($category_filter == $c['category']) echo "selected"; ?>>
                    <?php echo $c['category']; ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit">Search</button>
    </form>
</div>
<!-- HERO SECTION -->
<section class="hero">

   <video autoplay muted loop playsinline class="hero-video">
    <source src="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4" type="video/mp4">
</video>


    <div class="hero-overlay"></div>

    

    <div class="hero-content">
        <h1>Unlimited movies, TV shows and more</h1>
        <h3>Watch anywhere. Cancel anytime.</h3>
       <button><a href="register.php" class="join-btn">Join Now</a></button>


    </div>
</section>


<!-- MOVIES ROW (Trending) -->
<h2 class="section-title">Trending Now</h2>
<div class="movie-row">
    <?php while($row = mysqli_fetch_assoc($result)){ ?>

    <div class="movie-card">

        <?php
        $img = $row['Movie_image'];

        if ($img == "" || !file_exists($img)) {
            $imgPath = "uploads/trend1.jpeg";
        } else {
            $imgPath = $img;
        }
        ?>

        <img src="<?php echo $imgPath; ?>">
        <div class="movie-info">
            <h3><?php echo $row['title']; ?></h3>
        </div>

        <div class="movie-btns">
            <a href="movie_detail.php?m_id=<?php echo $row['m_id']; ?>">View</a>
            <a href="add_watchlist.php?m_id=<?php echo $row['m_id']; ?>">Watchlist</a>
            <a href="add_fav.php?m_id=<?php echo $row['m_id']; ?>">❤️</a>
        </div>

    </div>

    <?php } ?>
</div>

 <!-- ========== HORROR ========== -->
<!-- ========== HORROR ========== -->
<section class="category">
    <h2>Horror</h2>

    <!-- Left Arrow -->
    <div class="arrow-btn arrow-left" onclick="scrollLeft('horrorRow')">◀</div>

    <!-- Movie Row -->
    <div class="category-row" id="horrorRow">

        <a href="movie_detail.php?m_id=1"><img src="uploads/horror1.jpeg"></a>
        <a href="movie_detail.php?m_id=2"><img src="uploads/horror2.jpg"></a>
        <a href="movie_detail.php?m_id=3"><img src="uploads/horror3.webp"></a>
        <a href="movie_detail.php?m_id=4"><img src="uploads/horror4.jpg"></a>
        <a href="movie_detail.php?m_id=5"><img src="uploads/horror5.jpeg"></a>

    </div>

    <!-- Right Arrow -->
    <div class="arrow-btn arrow-right" onclick="scrollRight('horrorRow')">▶</div>
</section>


<!-- ========== DRAMA ========== -->
<section class="category">
    <h2>Drama</h2>
    <div class="category-row">

        <a href="movie_detail.php?m_id=6"><img src="uploads/drama1.jpeg"></a>
        <a href="movie_detail.php?m_id=7"><img src="uploads/drama2.jpeg"></a>
        <a href="movie_detail.php?m_id=8"><img src="uploads/drama3.jpeg"></a>
        <a href="movie_detail.php?m_id=9"><img src="uploads/drama4.jpg"></a>
        <a href="movie_detail.php?m_id=10"><img src="uploads/drama5.jpg"></a>

    </div>
</section>


<!-- ========== LOVE ========== -->
<section class="category">
    <h2>Love</h2>
    <div class="category-row">

        <a href="movie_detail.php?m_id=11"><img src="uploads/love1.webp"></a>
        <a href="movie_detail.php?m_id=12"><img src="uploads/love2.jpeg"></a>
        <a href="movie_detail.php?m_id=13"><img src="uploads/love3.jpeg"></a>
        <a href="movie_detail.php?m_id=14"><img src="uploads/love4.jpg"></a>
        <a href="movie_detail.php?m_id=15"><img src="uploads/love5.jpg"></a>
        <a href="movie_detail.php?m_id=11"><img src="uploads/love1.webp"></a>
        <a href="movie_detail.php?m_id=12"><img src="uploads/love2.jpeg"></a>
        <a href="movie_detail.php?m_id=13"><img src="uploads/love3.jpeg"></a>
        <a href="movie_detail.php?m_id=14"><img src="uploads/love4.jpg"></a>
        <a href="movie_detail.php?m_id=15"><img src="uploads/love5.jpg"></a>


    </div>
</section>


<!-- ========== COMEDY ========== -->
<section class="category">
    <h2>Comedy</h2>
    <div class="category-row">

        <a href="movie_detail.php?m_id=16"><img src="uploads/comedy1.jpg"></a>
        <a href="movie_detail.php?m_id=17"><img src="uploads/comedy2.jpg"></a>
        <a href="movie_detail.php?m_id=18"><img src="uploads/comedy3.webp"></a>
        <a href="movie_detail.php?m_id=19"><img src="uploads/comedy6.jpeg"></a>
        <a href="movie_detail.php?m_id=20"><img src="uploads/comedy5.jpeg"></a>

    </div>
</section>

<!-- ===================== NETFLIX STYLE FOOTER ===================== -->
<footer style="background:#000; color:#999; padding:40px 12%; margin-top:40px;">

    <h3 style="color:#999; margin-bottom:20px;">
        Questions? Call <a href="#" style="color:#999;">000-800-919-1743</a>
    </h3>

    <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:20px;">

        <div>
            <p><a href="#" style="color:#999;">FAQ</a></p>
            <p><a href="#" style="color:#999;">Investor Relations</a></p>
            <p><a href="#" style="color:#999;">Privacy</a></p>
            <p><a href="#" style="color:#999;">Speed Test</a></p>
        </div>

        <div>
            <p><a href="#" style="color:#999;">Help Centre</a></p>
            <p><a href="#" style="color:#999;">Jobs</a></p>
            <p><a href="#" style="color:#999;">Cookie Preferences</a></p>
            <p><a href="#" style="color:#999;">Legal Notices</a></p>
        </div>

        <div>
            <p><a href="#" style="color:#999;">Account</a></p>
            <p><a href="#" style="color:#999;">Ways to Watch</a></p>
            <p><a href="#" style="color:#999;">Corporate Information</a></p>
            <p><a href="#" style="color:#999;">Only on Netflix</a></p>
        </div>

        <div>
            <p><a href="#" style="color:#999;">Media Centre</a></p>
            <p><a href="#" style="color:#999;">Terms of Use</a></p>
            <p><a href="#" style="color:#999;">Contact Us</a></p>
        </div>

    </div>

    <div style="margin-top:20px;">
        <select style="padding:8px 12px; background:#000; color:#fff; border:1px solid #555;">
            <option>English</option>
            <option>हिंदी</option>
        </select>
    </div>

    <p style="margin-top:20px; color:#999;">Netflix India</p>

</footer>
<!-- ===================== END FOOTER ===================== -->






</body>

</html>
