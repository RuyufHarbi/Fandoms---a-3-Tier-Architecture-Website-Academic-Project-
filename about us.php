<?php
require 'db_connect.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="style.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Us - Fandoms</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <script src="fandomS.js"></script>
  <style>
    .about-us-section {
      display: flex;
      flex-direction: column;
      gap: 2rem;
      padding: 3rem 10%;
    }

    .about-block {
      background: linear-gradient(135deg, #f5f5ff, #e8e8ff);
      border-left: 6px solid #8a2be2;
      padding: 1.5rem 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .about-block:hover {
      transform: translateY(-5px);
    }

    .about-block h2 {
      color: #8a2be2;
      margin-bottom: 0.8rem;
    }

    .about-block p {
      font-size: 1.05rem;
      line-height: 1.7;
      color: #333;
    }
  </style>
</head>

<body>
  <div data-include="header.php"></div>

  <main>
    <section class="about-us-section">
      <div class="about-block">
        <h2>About Us</h2>
        <p>
          Welcome to <strong>Fandoms</strong> — your ultimate destination for everything about video games! Whether you’re a hardcore gamer, casual player, or just curious about the latest titles, we’ve got something for everyone.
        </p>
      </div>

      <div class="about-block">
        <h2>Our Mission</h2>
        <p>
          We provide up-to-date information on trending games, in-depth reviews, gameplay tips, developer interviews, release dates, and much more.
        </p>
      </div>

      <div class="about-block">
        <h2>Who We Are</h2>
        <p>
          Founded by passionate gamers, our team believes gaming is more than a hobby — it’s a culture, a lifestyle, and a powerful form of storytelling and art.
        </p>
      </div>
    </section>
  </main>

  <div data-include="footer.php"></div>
</body>
</html>
