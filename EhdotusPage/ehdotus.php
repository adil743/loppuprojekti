<?php
    session_start();

    $role = $_SESSION['rooli'] ?? 'guest';

    // Admin ei saa ehdottaa drinkkiä, vaan lisää drinkin suoraan lisäyssivulla
    if ($role === 'admin') {
        header('Location: ../ReseptLisPage/lisays.php');
        exit;
    }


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

    // Muuttuja virheille
    $virhe = false;

    // Viesti käyttäjälle
    $msg = "";
        
    // Haetaan kaikki ainesosat tietokannasta
    $fromsql = "SELECT id, nimi FROM ainesosa";
    $tulos = $yhteys->query($fromsql);
    
    // Haetaan kaikki juomalajit tietokannasta
    $juomalajisql = "SELECT id, nimi FROM juomalaji";
    $juomalajit = $yhteys->query($juomalajisql);

    // Tarkistetaan onko lomake lähetetty
    if(isset($_POST['button'])) {

        // Otetaan lomakkeen tiedot
        $nimi = $_POST['nimi'];
        $juomalaji = $_POST['juomalaji'];
        $aines = $_POST['aines'];
        $ohje = $_POST['ohje'];
        
        // Tarkistetaan että nimi ei ole tyhjä
        if(empty($nimi)) {
            $msg .= "<div class='msg err'>Nimi ei saa olla tyhjää!</div>";
            $virhe = true;
        }

        // Tarkistetaan onko nimi jo tietokannassa
        $checksql = "SELECT COUNT(*) AS maara FROM drinkki WHERE nimi = '$nimi'";
        $result = $yhteys->query($checksql);
        $row = $result->fetch_assoc();
        
        // Jos nimi on jo olemassa
        if($row['maara'] > 0) {
            $msg .= "<div class='msg err'>Nimi on jo tietokannassa!</div>";
            $virhe = true;
        }

        // Tarkistetaan että määrä on annettu
        if (empty(array_filter($_POST['inputMaara']))) {
            $msg .= "<div class='msg err'>Määrä ei saa olla tyhjää!</div>";
            $virhe = true;
        }

        // Tarkistetaan että juomalaji on valittu
        if (empty($juomalaji)) {
            $msg .= "<div class='msg err'>Valitse juomalaji!</div>";
            $virhe = true;
        }

        // Jos ei ole virheitä
        if (!$virhe) {

            // Lisätään drinkki tietokantaan
            $addsql = "INSERT INTO drinkki (nimi, juomalaji_id, ohje, hyvaksytty) VALUES ('$nimi', '$juomalaji', '$ohje', 0)";

            if ($yhteys->query($addsql)) {

                // Haetaan lisätyn drinkin id
                $drinkki_id = $yhteys->insert_id;

                // Käydään kaikki ainesosat läpi
                for ($i = 0; $i < count($aines); $i++) {

                    // Tarkistetaan että aines ja määrä on annettu
                    if (!empty($aines[$i]) && !empty($_POST['inputMaara'][$i])) {

                        $aines_id = $aines[$i];
                        $maara = $_POST['inputMaara'][$i];

                        // Lisätään aines drinkille
                        $sql = "INSERT INTO drinkinAinesosa (drinkki_id, ainesosa_id, maara) VALUES ('$drinkki_id', '$aines_id', '$maara')";
                        $yhteys->query($sql);
                    }
                }

                // Onnistumisviesti
                $msg = "<div class='msg ok'>Drinkki ja ainekset lisätty</div>";
            } else {
                // Virheviesti
                $msg = "<div class='msg err'>Virhe drinkin lisäyksessä!</div>";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- Sivun skaalaus mobiilille -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS-tyylit -->
    <link rel="stylesheet" href="./ehdotus.css">

    <title>Document</title>
</head>
<body>

    <!-- Lomake reseptin lisäämiseen -->
    <form method="post">

        <h1>Käyttäjälle</h1>
        <hr><br>

        <!-- Drinkin nimi -->
        <label>Nimi</label>
        <input type="text" name="nimi">

        <!-- Juomalajin valinta -->
        <label>Juomalaji</label>
        <select name="juomalaji">
            <option value="">Valitse juomalaji</option>

            <!-- Juomalajit tietokannasta -->
            <?php while ($j = $juomalajit->fetch_assoc()): ?>
                <option value="<?= $j['id'] ?>">
                    <?= $j['nimi'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <!-- Ainesosat -->
        <label>Raaka-aine:</label>
        <?php 
        // Haetaan ainesosien määrä
        $countselect = "SELECT COUNT(id) AS maara FROM ainesosa";
        $res = $yhteys->query($countselect);
        $row = $res->fetch_assoc();
        $maara = $row['maara'];

            // Ainesosien lista
            echo "<div id='aines-container'>";
                echo "<div class='aines-row'>";
                    echo "<select name='aines[]'>";
                        echo "<option value=''>Valitse</option>";

                        // Täytetään ainesosat tietokannasta
                        if ($tulos) {
                            $tulos->data_seek(0);
                            while ($rivi = $tulos->fetch_assoc()) {
                                echo "<option value='{$rivi['id']}'>{$rivi['nimi']}</option>";
                            }
                        }

                    echo "</select>";

                    // Ainesosan määrä
                    echo "<input type='text' name='inputMaara[]' placeholder='Määrä'>";
                echo "</div>";
            echo "</div>";

            // Napit rivien lisäämiseen ja poistamiseen
            echo "<button type='button' id='addRow'>+</button>";
            echo "<button type='button' id='removeRow'>-</button>";
            echo "<br><br>";
        ?>

        <!-- Ohjeet -->
        <label>Ohjeet</label>
        <textarea name="ohje"></textarea>

        <!-- Viestit käyttäjälle -->
        <div class="msg-container">
            <?= $msg ?>
        </div>

        <!-- Lähetysnappi -->
        <button type="submit" name="button">LISÄÄ RESEPTI</button>   

    </form> 

    <!-- JavaScript -->
    <script src="./lisays.js"></script>

</body>
</html>