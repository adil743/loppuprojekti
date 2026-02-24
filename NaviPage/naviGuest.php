<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../NaviPage/naviUser.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <nav>
      <a href="haku.php">Haku</a>
    | <a href="kirjaudu.php">Kirjaudu</a>
    | <a href="../RekisteriPage/rekisteri.php">Rekisteröidy</a> 
</nav>
</body>
</html>