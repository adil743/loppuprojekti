<?php
    // Käynnistetään sessio (muistaa kirjautuneen käyttäjän)
    session_start();

    // Näytetään PHP-virheet (helpottaa virheiden etsimistä)
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    // Yhdistetään tietokantaan
    require '../yhteys.php';

    // Viesti virheille
    $msg = "";

    // Tarkistetaan että lomake on lähetetty
    if (isset($_POST['tunnus']) && isset($_POST['salasana'])) {

        // Otetaan käyttäjätunnus ja salasana lomakkeesta
        $tunnus = trim($_POST['tunnus']);
        $salasana = trim($_POST['salasana']);

        // Haetaan käyttäjä tietokannasta
        $sql = "SELECT id, salasana, rooli FROM kayttaja WHERE kayttajatunnus = '$tunnus'";
        $tulos = $yhteys->query($sql);

        // Tarkistetaan että käyttäjä löytyi
        if ($tulos && $tulos->num_rows === 1) {

            // Haetaan käyttäjän tiedot
            $rivi = $tulos->fetch_assoc();

            // Tarkistetaan salasana
            if (password_verify($salasana, $rivi['salasana'])) {

                // Tallennetaan käyttäjän tiedot sessioon
                $_SESSION['user_id'] = $rivi['id'];
                $_SESSION['tunnus'] = $tunnus;
                $_SESSION['rooli'] = $rivi['rooli'];

                // Jos käyttäjä on admin
                if ($rivi['rooli'] === 'admin') {
                    header("Location: ../NaviPage/naviAdmin.php");
                } else {
                    // Jos käyttäjä on tavallinen käyttäjä
                    header("Location: ../NaviPage/naviUser.php");
                }
                exit;

            } else {
                // Jos salasana on väärä
                $msg = "Väärä salasana";
            }

        } else {
            // Jos käyttäjää ei löydy
            $msg = "Käyttäjää ei löydy";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- Sivun skaalaus mobiililaitteille -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS-tyylit -->
    <link rel="stylesheet" href="munTyyli.css?v=2">

    <title>Document</title>
</head>
<body>

    <!-- Ylävalikko -->
    <nav>
        <ul>
            <li><a href="../RekisteriPage/rekisteri.php">Rekisteröidy</a></li>
        </ul>
    </nav>

    <!-- Kirjautumislomake -->
    <form method="post">
        <h1>Kirjaudu drinkkiarkistoon</h1>

        <!-- Käyttäjätunnus -->
        <input type="text" name="tunnus" placeholder="Käyttäjätunnus">

        <!-- Salasana -->
        <input type="password" name="salasana" placeholder="Salasana">

        <?php
        // Näytetään virheviesti jos sellainen on
        if (!empty($msg)) {
            echo "<div class='msg err'>$msg</div>";
        }
        ?>

        <!-- Kirjaudu-nappi -->
        <button type="submit">Kirjaudu</button>

        <!-- Linkki rekisteröitymiseen -->
        <p>
            Jos sinulla ei ole käyttäjätunnusta
            <a href="../RekisteriPage/rekisteri.php">
                sinun pitää rekistöröityä käyttäjäksi
            </a>
        </p>
    </form>

</body>
</html>