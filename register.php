<?php
require 'db_connect.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Fandoms</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="fandomS.js"></script>

  <style>
   
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #ffffff, #e0e0ff);
      color: #222;
    }

    header {
      background-color: #f5f5ff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      border-bottom: 2px solid #8a2be2;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    header .logo {
      font-size: 1.8rem;
      color: #8a2be2;
      font-weight: bold;
    }

    nav a {
      margin: 0 1rem;
      text-decoration: none;
      color: #333;
      font-size: 0.95rem;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #8a2be2;
    }

    footer {
      text-align: center;
      padding: 1rem;
      font-size: 0.8rem;
      background-color: #f0f0f0;
      color: #666;
      border-top: 2px solid #8a2be2;
      margin-top: 5rem;
    }

    main {
      text-align: center;
      padding: 3% 10%;
    }

    .form-box {
      background: white;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      max-width: 400px;
      margin: 5% auto;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    input[type="submit"] {
      background-color: #8a2be2;
      color: white;
      border: none;
      padding: 10px 20px;
      margin-top: 10px;
      border-radius: 5px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color: #6a1bbd;
    }
  </style>
</head>
<body>

 <div data-include="header.php"></div>

  <main>
    <div class="form-box">
      <h2>Register</h2>
      <form>
        <input type="text" id="username" name="username" placeholder="Username" required><br>
        <input type="email" id="email" name="email" placeholder="Email" required><br>
        <input type="password" id="password" name="password" placeholder="Password" required><br>
        <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm Password" required><br>
        <input type="submit" value="Register">
      </form>
      <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
  </main>

  <div data-include="footer.php"></div>

</body>
</html>