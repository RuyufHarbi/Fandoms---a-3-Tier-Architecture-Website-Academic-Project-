<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $game_id = intval($_POST['game_id']);
    $stmt    = $conn->prepare("DELETE FROM games WHERE id = ?");
    $stmt->bind_param('i', $game_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: GameInfo.php');
    exit;
}
?>