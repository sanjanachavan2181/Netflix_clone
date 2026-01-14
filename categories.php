<?php
session_start();
include "connection.php";
$db = isset($conn) ? $conn : $con;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Categories</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header">
  <a href="home.php" class="brand">NETFLIX</a>
</div>

<div class="container">
  <h2>Categories</h2>

  <div class="categories">
  <?php
  $cCheck = @mysqli_query($db, "SHOW TABLES LIKE 'categories'");
  if($cCheck && mysqli_num_rows($cCheck) > 0){
      $cats = mysqli_query($db, "SELECT * FROM categories ORDER BY 1 ASC");
      while($c = mysqli_fetch_assoc($cats)){
          $cname = isset($c['name']) ? $c['name'] : (isset($c['category_name']) ? $c['category_name'] : (isset($c['cat_name']) ? $c['cat_name'] : (isset($c['title']) ? $c['title'] : 'Category')));
          $cid = isset($c['id']) ? $c['id'] : (isset($c['cat_id']) ? $c['cat_id'] : (isset($c['category_id']) ? $c['category_id'] : $cname));
          echo "<a class='cat-item' href='category_movies.php?id=".urlencode($cid)."'>".htmlspecialchars($cname)."</a>";
      }
  } else {
      // fallback - distinct categories from movie table
      $mres = mysqli_query($db, "SELECT DISTINCT category FROM movie ORDER BY category ASC");
      while($m = mysqli_fetch_assoc($mres)){
          $cval = $m['category'];
          if($cval == '') continue;
          echo "<a class='cat-item' href='category_movies.php?name=".urlencode($cval)."'>".htmlspecialchars($cval)."</a>";
      }
  }
  ?>
  </div>

  <div style="margin-top:20px;">
    <a href="home.php" style="color:#ddd;">← Back to Home</a>
  </div>
</div>
</body>
</html>