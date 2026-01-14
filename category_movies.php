<?php
session_start();
include "connection.php";
$db = isset($conn) ? $conn : $con;

$movies_sql = "";
$heading = "Category";

if(isset($_GET['id'])){
    // If categories table exists, we try to find category name via id
    $cid = mysqli_real_escape_string($db, $_GET['id']);
    $catExists = @mysqli_query($db, "SHOW TABLES LIKE 'categories'");
    if($catExists && mysqli_num_rows($catExists) > 0){
        // attempt to find name column
        $cres = mysqli_query($db, "SELECT * FROM categories WHERE id = '$cid' LIMIT 1");
        if(mysqli_num_rows($cres) > 0){
            $crow = mysqli_fetch_assoc($cres);
            $cname = isset($crow['name']) ? $crow['name'] : (isset($crow['category_name']) ? $crow['category_name'] : (isset($crow['cat_name']) ? $crow['cat_name'] : 'Category'));
            $heading = $cname;
            // try to find matching column in movie (category may store name or id)
            // we will search both
            $movies_sql = "SELECT * FROM movie WHERE category = '".mysqli_real_escape_string($db,$cname)."' OR category = '$cid' ORDER BY m_id DESC";
        } else {
            // not found; fall back to searching movies where category equals id or name
            $movies_sql = "SELECT * FROM movie WHERE category = '$cid' ORDER BY m_id DESC";
            $heading = "Category";
        }
    } else {
        // categories table not found - maybe 'category' in movie stores a name
        $movies_sql = "SELECT * FROM movie WHERE category = '".mysqli_real_escape_string($db, $cid)."' ORDER BY m_id DESC";
        $heading = $cid;
    }
} elseif(isset($_GET['name'])){
    $cname = mysqli_real_escape_string($db, $_GET['name']);
    $movies_sql = "SELECT * FROM movie WHERE category = '$cname' ORDER BY m_id DESC";
    $heading = $cname;
} else {
    // no category specified - show all
    $movies_sql = "SELECT * FROM movie ORDER BY m_id DESC";
    $heading = "All Movies";
}

?>
<!DOCTYPE html>
<html>
<head>
  <title><?=htmlspecialchars($heading)?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header">
  <a href="home.php" class="brand">NETFLIX</a>
</div>

<div class="container">
  <h2><?=htmlspecialchars($heading)?></h2>

  <div class="grid">
    <?php
    $res = mysqli_query($db, $movies_sql);
    if(mysqli_num_rows($res) == 0){
        echo "<p style='color:#bbb;'>No movies found in this category.</p>";
    } else {
        while($row = mysqli_fetch_assoc($res)){
            $img = !empty($row['movie_image']) ? "uploads/".htmlspecialchars($row['movie_image']) : "placeholder.png";
            echo "<div class='card'>
                    <a href='movie_details.php?id=".$row['m_id']."' style='text-decoration:none;color:inherit;'>
                      <img src='". $img ."' alt='".htmlspecialchars($row['title'])."'>
                      <h4>".htmlspecialchars($row['title'])."</h4>
                    </a>
                    <small>".htmlspecialchars($row['category'])."</small>
                    <div class='actions'>
                      <a class='watch' href='movie_details.php?id=".$row['m_id']."'>▶ Watch</a>
                    </div>
                  </div>";
        }
    }
    ?>
  </div>

  <div style="margin-top:20px;">
    <a href="categories.php" style="color:#ddd;">← Back to Categories</a>
  </div>
</div>
</body>
</html>