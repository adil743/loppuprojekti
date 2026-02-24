<?php
session_start();

    // Tarkistetaan että käyttäjä on kirjautunut ja rooli on user tai admin
    if (
        !isset($_SESSION['rooli']) ||
        ($_SESSION['rooli'] !== 'user' && $_SESSION['rooli'] !== 'admin')
    ) {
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
    require "../yhteys.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- Sivun skaalaus mobiililaitteille -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS-tyylit -->
    <link rel="stylesheet" href="haku.css?v=2">

    <title>Document</title>
</head>
<body>

    <!-- Hakulomake -->
    <form method="post">
        <!-- Hakukentän otsikko -->
        <label>Haku</label>

        <!-- Hakusana -->
        <input type="text" class="haku" name="haku">

        <!-- Hakutavan valinta -->
        <div class="radio-group">
            <label>
                <input type="radio" name="hakutyyppi" value="nimi" checked>
                Nimi
            </label>
            <label>
                <input type="radio" name="hakutyyppi" value="ainesosa">
                Ainesosa
            </label>
        </div>

        <!-- Lähetysnappi -->
        <button type="submit" name="button">Lähetä</button>
    </form>

<?php
// Tarkistetaan onko Lähetä-nappia painettu
if (isset($_POST['button'])) {

    // Otetaan hakusana ja hakutyyppi
    $haku = $_POST['haku'];
    $hakutyyppi = $_POST['hakutyyppi'];

    // Haku drinkin nimen perusteella
    if ($hakutyyppi === "nimi") {
        $hakusql = "SELECT drinkki.id, drinkki.nimi, drinkki.ohje, juomalaji.nimi AS juomalaji FROM drinkki JOIN juomalaji ON drinkki.juomalaji_id = juomalaji.id WHERE drinkki.nimi LIKE '%$haku%' AND drinkki.hyvaksytty = 1";
    }
    // Haku ainesosan perusteella
    else if ($hakutyyppi === "ainesosa") {
        $hakusql = "SELECT DISTINCT drinkki.id, drinkki.nimi, drinkki.ohje, juomalaji.nimi AS juomalaji FROM drinkki JOIN juomalaji ON drinkki.juomalaji_id = juomalaji.id JOIN drinkinAinesosa ON drinkki.id = drinkinAinesosa.drinkki_id JOIN ainesosa ON drinkinAinesosa.ainesosa_id = ainesosa.id WHERE ainesosa.nimi LIKE '%$haku%' AND drinkki.hyvaksytty = 1";
    }

    // Suoritetaan hakukysely
    $tulos = $yhteys->query($hakusql);

    // Jos tuloksia löytyy
    if ($tulos && $tulos->num_rows > 0) {

        // Käydään kaikki hakutulokset läpi
        while ($row = $tulos->fetch_assoc()) {

            echo '<div class="result">';

            // Drinkin nimi
            echo "<b>Nimi:</b> " . $row['nimi'] . "<br>";

            // Juomalaji
            echo "<b>Juomalaji:</b> " . $row['juomalaji'] . "<br>";

            // Ainesosien otsikko
            echo "<b>Ainesosat:</b><br>";

            // Haetaan drinkin id
            $drinkki_id = $row['id'];

            // Haetaan drinkin ainesosat
            $sql = "SELECT ainesosa.nimi, drinkinAinesosa.maara FROM drinkinAinesosa JOIN ainesosa ON drinkinAinesosa.ainesosa_id = ainesosa.id WHERE drinkinAinesosa.drinkki_id = $drinkki_id ";
            $ainestulos = $yhteys->query($sql);

            // Tulostetaan ainesosat
            while ($aines = $ainestulos->fetch_assoc()) {
                echo $aines['nimi'] . " (" . $aines['maara'] . ")<br>";
            }

            // Drinkin ohje
            echo "<b>Ohje:</b><br>" . $row['ohje'] . "<br>";

            echo '</div>';
        }
    } else {
        // Jos ei löytynyt tuloksia
        echo "Ei tuloksia";
    }
}
?>
</body>
</html>