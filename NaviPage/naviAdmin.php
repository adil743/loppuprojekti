<?php

if (!isset($_SESSION['rooli']) || $_SESSION['rooli'] !== 'admin') {
    header("Location: ../LoginPage/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../NaviPage/naviAdmin.css">
    <title>Document</title>
</head>
<body>
    <h1>Admin</h1>

<nav class="navi">
    <a href="../HakuPage/haku.php">Haku</a>
     <a href="../LisaysPage/ainesLis.php">Aines lisäys</a>
     <a href="../JuomalajiPage/JuomalajiPage.php">Juomalaji lisäys</a>
     <a href="../PoistaKayttajaPage/poistakayttaja.php">Poista käyttäjä</a>
     <a href="../PoistoPage/poisto.php">Poista</a>
     <a href="../ReseptLisPage/lisays.php">Reseptin lisays</a>
     <a href="../HyvaksyPage/hyvaksy.php">Hyväksy</a>
     <a href="../EhdotusPage/ehdotus.php">Ehdotus</a>
     <a href="../LogoutPage/logout.php">
    Kirjaudu ulos
</a>
</nav><br>

</body>
</html>