<?php
    session_start();


    if (!isset($_SESSION['rooli']) || $_SESSION['rooli'] !== 'admin') {
        header("Location: ../LoginPage/login.php");
        exit;
    }
    $role = $_SESSION['rooli'] ?? 'guest';

    switch ($role) {
        case 'admin':
            include __DIR__ . '/../NaviPage/naviAdmin.php';
            break;

        case 'user':
            include __DIR__ . '/../NaviPage/naviUser.php';
            break;

        default:
            include __DIR__ . '/../NaviPage/naviGuest.php';
    }

    // Näytetään PHP-virheet (helpottaa virheiden etsimistä)
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    // Yhdistetään tietokantaan
    require '../yhteys.php';

    // Viesti käyttäjälle (virhe tai onnistuminen)
    $msg = "";

    // Jos lisäys onnistui, näytetään viesti
    if(isset($_GET['ok'])) {
        $msg = "<div class='msg ok'>Lisätty!</div>";
    }

    // Tarkistetaan onko Lisää-nappia painettu
    if(isset($_POST['lisaa_btn'])) {

        // Otetaan syötetty ainesosan nimi
        $lisaa_input = $_POST['lisaa_input'];

        // Tarkistetaan että kenttä ei ole tyhjä
        if(empty($lisaa_input)) {
            $msg = "<div class='msg err'>Kenttä ei saa olla tyhjää</div>";
        } else {

            // Tarkistetaan onko aines jo tietokannassa
            $checksql = "SELECT COUNT(*) AS maara FROM ainesosa WHERE nimi = '$lisaa_input'";
            $result = $yhteys->query($checksql);
            $row = $result->fetch_assoc();

            // Jos aines on jo olemassa
            if ($row['maara'] > 0) {
                $msg = "<div class='msg err'>Aines on jo olemassa</div>";
            } else {

                // Lisätään uusi aines tietokantaan
                $addsql = "INSERT INTO ainesosa (nimi) VALUES ('$lisaa_input')";

                if($yhteys->query($addsql)) {
                    // Ohjataan takaisin sivulle onnistumisviestin kanssa
                    header("Location: ainesLis.php?ok=done");
                    exit;
                } else {
                    // Virhe jos lisäys ei onnistunut
                    $msg = "<div class='msg err'>Virhe!</div>";
                }
            }
        } 
    }

    // Haetaan kaikki ainesosat tietokannasta
    $aineset = $yhteys->query("SELECT * FROM ainesosa");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- Sivun skaalaus mobiililaitteille -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>

    <!-- CSS-tyylit -->
    <link rel="stylesheet" href="ainesLis.css">
</head>
<body>

    <!-- Sivun otsikko -->
    <h1>Aineosan lisäys</h1>

    <!-- Viestien näyttö -->
    <div class="msg-container">
        <?= $msg ?>
    </div>

    <!-- Lomake ainesosan lisäämiseen -->
    <form method="post">
        <input class="lisaa_input" name="lisaa_input">
        <button class="lisaa_btn" type="submit" name="lisaa_btn">Lisää</button>
    </form>

    <!-- Lista lisätyistä ainesosista -->
    <h2> Lisätyt ainekset: </h2>

    <?php while ($rivi = $aineset->fetch_assoc()): ?>
        <!-- Tulostetaan ainesosan nimi -->
        <p><?= $rivi['nimi'] ?></p>
    <?php endwhile; ?>

    <!-- JavaScript -->
    <script src="ainesLis.js"></script>

</body>
</html>