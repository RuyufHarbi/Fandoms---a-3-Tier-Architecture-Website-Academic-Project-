<?php
require 'db_connect.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Fandoms</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div data-include="header.php"></div>

  <main>
 
    <div class="login-container">
      <h2>Login</h2>

      <form method="post" action="">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br>

        <input type="submit" value="Login">
      </form>

      <p>Don't have an account? <a href="register.php">Register here</a>.</p>

      <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
          $username = $_POST['username'];
          $password = $_POST['password'];

          $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
           
  header("Location: Game HomePage.php");
exit();


          } else {
              echo "<p class='msg error'>Invalid username or password</p>";
          }
      }
      ?>
    </div>
  </main>
  <?php include 'footer.php'; ?>
</body>
</html>