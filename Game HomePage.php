<?php
require 'db_connect.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fandoms - Game Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.css" />
</head>

<body>
<div data-include="header.php"></div>

  <main>
    <h1>Welcome to Fandoms</h1>

    <div class="slider">
      <div class="slider-track" id="sliderTrack"></div>
    </div>

    <div class="reviews">
      <div class="review-box">
        <h3>⭐ "An awesome site to find new games!"</h3>
        <p>I love how Fandoms makes it easy to explore trending games and read honest reviews. – Sara</p>
      </div>
      <div class="review-box">
        <h3>⭐ "Great interface and tons of game info"</h3>
        <p>This is my go-to platform when I’m searching for what to play next. – Ahmed</p>
      </div>
    </div>
  </main>

  <div data-include="footer.php"></div>

  <script src="fandomS.js"></script>
</body>
</html>
