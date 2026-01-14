<?php
session_start();
include "connection.php";
$db = isset($con) ? $con : $con;

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Search: <?=htmlspecialchars($q)?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header">
  <a href="index.php" class="brand">NETFLIX</a>
  <div class="navlinks">
    <a href="index.php">Home</a>
  </div>
</div>

<div class="container">
  <h2>Search results for: "<?=htmlspecialchars($q)?>"</h2>

  <?php
  if($q == ''){
      echo "<p>Enter search text.</p>";
  } else {
      // simple search on title and description
      $q_esc = mysqli_real_escape_string($db, $q);
      $sql = "SELECT * FROM movie WHERE title LIKE '%$q_esc%' OR description LIKE '%$q_esc%' ORDER BY m_id DESC";
      $res = mysqli_query($db, $sql);

      if(mysqli_num_rows($res) == 0){
          echo "<p style='color:#bbb;'>No results found.</p>";
      } else {
          echo "<div class='grid'>";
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
          echo "</div>";
      }
  }
  ?>

  <div style="margin-top:20px;">
    <a href="index.php" style="color:#ddd">← Back to Home</a>
  </div>
</div>
</body>
</html>