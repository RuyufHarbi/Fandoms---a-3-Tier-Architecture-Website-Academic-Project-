<?php
require 'db_connect.php';

// now $conn exists:
$sql    = "SELECT * FROM games ORDER BY release_date DESC";
$result = $conn->query($sql);
if ($result === false) {
    die("Query error: " . htmlspecialchars($conn->error));}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Games Information</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <?php include 'header.php'; ?>
  <main>
    <h1>Games Information</h1>
    <section class="games-grid">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="game-card">
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <p><strong>Developer:</strong> <?= htmlspecialchars($row['developer']) ?></p>
            <p><strong>Release Date:</strong> <?= htmlspecialchars($row['release_date']) ?></p>
            <p><strong>Genre:</strong> <?= htmlspecialchars($row['genre']) ?></p>
            <p><strong>Platforms:</strong> <?= htmlspecialchars($row['platforms']) ?></p>
            <ul>
              <?php foreach (explode("\n", $row['highlights']) as $hl): ?>
                <?php if (trim($hl) !== ''): ?>
                  <li><?= htmlspecialchars($hl) ?></li>
                <?php endif; ?>
              <?php endforeach; ?>
            </ul>
            <!-- EDIT form, styled like your delete form -->
<form action="edit_game.php" method="GET" style="display:inline-block; margin-right:10px;">
  <input type="hidden" name="id" value="<?= $row['id'] ?>">
  <button type="submit">Edit</button>
</form>

<!-- DELETE form -->
<form action="delete_game.php" method="POST" style="display:inline-block;">
  <input type="hidden" name="game_id" value="<?= $row['id'] ?>">
  <button type="submit" onclick="return confirm('Delete this game?')">Delete</button>
</form>

          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No games found in the database.</p>
      <?php endif; ?>
      <?php $result->free(); $conn->close(); ?>
    </section>

   <!-- ADD form -->
<section class="add-game">
  <h2>Add a New Game</h2>
  <form action="add_game.php" method="POST">
    <input type="text"   name="title"      placeholder="Game Title" required><br>
    <input type="text"   name="developer"  placeholder="Developer"  required><br>
    <input type="date"   name="release"                 required><br>
    <input type="text"   name="genre"      placeholder="Genre"      required><br>
    <input type="text"   name="platforms"  placeholder="Platforms"  required><br>
    <textarea name="highlights" placeholder="Game Highlights (one per line)" required></textarea><br>
    <button type="submit">Add Game</button>
  </form>
</section>

  </main>
  <?php include 'footer.php'; ?>
</body>
</html>
