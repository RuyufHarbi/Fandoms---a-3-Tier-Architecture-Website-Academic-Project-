<?php
require 'db_connect.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = (int)$_POST['game_id'];
    $title        = $_POST['title'];
    $developer    = $_POST['developer'];
    $release_date = $_POST['release'];
    $genre        = $_POST['genre'];
    $platforms    = $_POST['platforms'];
    $highlights   = $_POST['highlights'];

    $stmt = $conn->prepare(
        "UPDATE games SET title=?, developer=?, release_date=?, genre=?, platforms=?, highlights=? WHERE id=?"
    );
    $stmt->bind_param(
        'ssssssi',
        $title,
        $developer,
        $release_date,
        $genre,
        $platforms,
        $highlights,
        $id
    );
    if (! $stmt->execute()) {
        die("Update failed: " . $stmt->error);
    }
    $stmt->close();
    header('Location: GameInfo.php');
    exit;
}

// Handle GET: fetch record for edit
if (!isset($_GET['id'])) {
    header('Location: GameInfo.php');
    exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare(
    "SELECT title, developer, release_date, genre, platforms, highlights FROM games WHERE id = ?"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (! $row) {
    die("Game not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Game - Fandoms</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .login-container {
      max-width: 400px;
      margin: 4rem auto;
      background-color: #f9f9ff;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .login-container h2 {
      color: #8a2be2;
      margin-bottom: 1.5rem;
      text-align: center;
    }

    .login-container form input,
    .login-container form textarea {
      width: 100%;
      padding: 0.6rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-family: inherit;
      font-size: 1rem;
    }

    .login-container input[type="submit"] {
      background-color: #8a2be2;
      color: white;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s;
      width: 100%;
      padding: 0.75rem;
      border-radius: 6px;
      font-size: 1rem;
    }

    .login-container input[type="submit"]:hover {
      background-color: #6b1bbf;
    }

    .login-container p {
      font-size: 0.9rem;
      color: #444;
      text-align: center;
    }

    .login-container a {
      color: #8a2be2;
      text-decoration: none;
    }

    .login-container a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div data-include="header.php"></div>
  <main>
    <div class="login-container">
      <h2>Edit “<?= htmlspecialchars($row['title']) ?>”</h2>
      <form method="POST">
        <input type="hidden" name="game_id" value="<?= $id ?>">

        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($row['title']) ?>" required><br>

        <label for="developer">Developer:</label><br>
        <input type="text" id="developer" name="developer" value="<?= htmlspecialchars($row['developer']) ?>" required><br>

        <label for="release">Release Date:</label><br>
        <input type="date" id="release" name="release" value="<?= htmlspecialchars($row['release_date']) ?>" required><br>

        <label for="genre">Genre:</label><br>
        <input type="text" id="genre" name="genre" value="<?= htmlspecialchars($row['genre']) ?>" required><br>

        <label for="platforms">Platforms:</label><br>
        <input type="text" id="platforms" name="platforms" value="<?= htmlspecialchars($row['platforms']) ?>" required><br>

        <label for="highlights">Highlights (one per line):</label><br>
        <textarea id="highlights" name="highlights" rows="4" required><?= htmlspecialchars($row['highlights']) ?></textarea><br>

        <input type="submit" value="Save Changes">
      </form>
      <p><a href="GameInfo.php">Cancel</a></p>
    </div>
  </main>
  <div data-include="footer.php"></div>
</body>
</html>