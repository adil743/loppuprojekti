<?php 

    // Näytetään PHP-virheet (helpottaa testaamista)
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    // Yhdistetään tietokantaan
    require '../yhteys.php';

    // Viesti käyttäjälle (virhe tai onnistuminen)
    $msg = "";

    // Jos rekisteröinti onnistui, näytetään viesti
    if(isset($_GET['ok'])) {
        $msg = "<div class='msg ok'>Käyttäjätunnus tehty!</div>";
    }

    // Otetaan lomakkeen tiedot (jos ei ole, asetetaan tyhjäksi)
    $tunnus = $_POST['tunnus'] ?? "";
    $password = $_POST['password'] ?? "";
    $email = $_POST['email'] ?? "";

    // Tarkistetaan onko Rekisteröidy-nappia painettu
    if(isset($_POST['button'])) {

        // Salataan salasana
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Tarkistetaan että käyttäjätunnus ei ole tyhjä
        if(empty($tunnus)) {
            $msg = "<div class='msg err'>Käyttäjätunnus ei saa olla tyhjää</div>";
        }

        // Tarkistetaan onko käyttäjätunnus jo tietokannassa
        $checksql = "SELECT COUNT(*) AS maara FROM kayttaja WHERE kayttajatunnus = '$tunnus'";
        $result = $yhteys->query($checksql);
        $row = $result->fetch_assoc();

        // Jos käyttäjätunnus löytyy jo
        if($row['maara'] > 0) {
            $msg = "<div class='msg err'>Käyttäjätunnus on jo tietokannassa</div>";
        } else {
            // Lisätään uusi käyttäjä tietokantaan
            $stmt = $yhteys->prepare(
                "INSERT INTO kayttaja (kayttajatunnus, salasana, sahkoposti, rooli) 
                 VALUES (?, ?, ?, 'user')"
            );
            $stmt->bind_param("sss", $tunnus, $hash, $email);
            $stmt->execute();

            // Ohjataan takaisin sivulle onnistumisviestin kanssa
            header("Location: rekisteri.php?ok=done");
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="rekisteri.css">
    <title>Document</title>
</head>
<body>
    <h1>Rekisteröityminen</h1>
    
    <nav>
        <ul>
            <a href="../LoginPage/login.php">Login</a>
        </ul>
    </nav>
    
    <form method="post">
        <input name="tunnus" placeholder="Käyttäjätunnus">
        <div class="msg-container">
            <?= $msg ?>
        </div>
        <input name="password" placeholder="Salasana">
        <input name="email" placeholder="Sähköposti">
        <button type="submit" name="button">Rekisteröidy</button>
    </form>
    <p>Rekistöröttyessäsi drinkkiarkiston käyttäjäksi hyväksyt henkilötietojesi käsittelyehdot.</p>
    <p>Lue täältä <a href="../tietosuoja.php">drinkkiarkiston tietosuojaseloste</a></p>
</body>
</html>