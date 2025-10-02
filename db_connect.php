<?php
$conn = new mysqli('localhost', 'root', '', 'fandomsdb');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
