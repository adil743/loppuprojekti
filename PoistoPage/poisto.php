<?php
    session_start();


    // Tarkistetaan että käyttäjä on admin
    if (!isset($_SESSION['rooli']) || $_SESSION['rooli'] !== 'admin') {
        // Jos ei ole admin, ei ole oikeuksia
        echo "Ei oikeuksia";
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

    // Yhdistetään tietokantaan
    require "../yhteys.php";

    // Viestimuuttuja
    $msg = "";

    // Haetaan kaikki drinkit tietokannasta aakkosjärjestyksessä
    $sql = "SELECT id, nimi FROM drinkki ORDER BY nimi";
    $tulos = $yhteys->query($sql);
    
    // Tarkistetaan onko Poista-nappia painettu
    if(isset($_POST['poista'])) {

        // Otetaan poistettavan drinkin id
        $poista = (int)$_POST['poista'];

        // Poistetaan drinkki tietokannasta
        $delete = "DELETE FROM drinkki WHERE id = $poista";
        $yhteys->query($delete);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- Sivun skaalaus mobiililaitteille -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS-tyylit -->
    <link rel="stylesheet" href="./poisto.css">

    <title>Document</title>
</head>
<body>

     <!-- Lomake drinkkien poistamiseen -->
     <form method="POST">
    <?php
        // Näytetään mahdollinen viesti
        echo $msg;

        // Tarkistetaan että drinkkejä löytyy
        if ($tulos && $tulos->num_rows > 0) {

            // Käydään kaikki drinkit läpi
            while($rivi = $tulos->fetch_assoc()) {

                // Otetaan drinkin tiedot
                $id = $rivi['id'];
                $nimi = $rivi['nimi'];

                // Tulostetaan drinkin nimi ja poistonappi
                echo "<div><hr>";
                echo "<b>Drinkki:</b> {$nimi} ";
                echo "<button type='submit' name='poista' value='$id'>Poista</button>";
                echo "</div><hr>";
            }
        } else {
            // Jos drinkkejä ei ole
            echo $msg .= "<div>Ei drinkkejä</div>";
        }
    ?>
    </form>
        
</body>
</html>