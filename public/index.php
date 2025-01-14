<?php
include '../private/db_connection.php';
session_start();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unitt</title>
  <link rel="stylesheet" href="./assets/css/generalStyle.css">
  <link rel="stylesheet" href="./assets/css/navbar.css">
  <link rel="icon" href="../assets/img/unitt_logo_white.png" type="image/png">
  <link rel="stylesheet" href="./assets/css/footer.css">
  <link rel="stylesheet" href="./assets/css/index.css">
</head>

<body>
  <?php include "./components/navbar.php" ?>

  <main>
    <div class="text-container">
      <div class="description">
        <p class="normal-text">UNITT</p>
        <p class="animated-text">Unify Your Learning</p>
      </div>
      <a href="./auth/SignInUp.php" class="button">Step In</a>
    </div>
    <div class="hero-container">
      <img src="./assets/img/heros/indexhero.svg" alt="hero-img" />
    </div>
  </main>

  <?php include "./components/footer.php" ?>
</body>

</html>
