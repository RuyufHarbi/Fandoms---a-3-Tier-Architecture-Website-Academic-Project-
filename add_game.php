<?php
require_once __DIR__ . '/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title']);
    $developer    = trim($_POST['developer']);
    $release_date = $_POST['release'];
    $genre        = trim($_POST['genre']);
    $platforms    = trim($_POST['platforms']);
    $highlights   = trim($_POST['highlights']);

    $stmt = $conn->prepare(
      "INSERT INTO games 
         (title, developer, release_date, genre, platforms, highlights)
       VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
      'ssssss',
      $title, $developer, $release_date,
      $genre, $platforms, $highlights
    );
    if (! $stmt->execute()) {
      die("Insert failed: " . $stmt->error);
    }
    header('Location: GameInfo.php');
    exit;
}
?>