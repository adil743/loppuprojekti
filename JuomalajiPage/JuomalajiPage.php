

<?php
session_start();

if (!isset($_SESSION['rooli']) || $_SESSION['rooli'] !== 'admin') {
    header("Location: ../LoginPage/login.php");
    exit;
}

include __DIR__ . '/../NaviPage/naviAdmin.php';
require "../yhteys.php";

$virhe = false;
$onnistui = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nimi = trim($_POST['nimi'] ?? '');
    $kuvaus = trim($_POST['kuvaus'] ?? '');

    if ($nimi === '' || $kuvaus === '') {
        $virhe = "Täytä kaikki kentät.";
    } else {
        $tarkistus = "SELECT id FROM juomalaji WHERE nimi = '$nimi'";
        $tulos = $yhteys->query($tarkistus);

        if ($tulos && $tulos->num_rows > 0) {
            $virhe = "Juomalaji on jo olemassa.";
        } else {
            $addsql = "INSERT INTO juomalaji (nimi, kuvaus) VALUES ('$nimi', '$kuvaus')";

            if ($yhteys->query($addsql)) {
                $onnistui = "Juomalaji lisättiin onnistuneesti.";
            } else {
                $virhe = "Lisäys epäonnistui.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lisää juomalaji</title>
    <link rel="stylesheet" href="JuomalajiPage.css">
</head>
<body>
    <main class="juomalaji-page">
        <section class="juomalaji-card">
            <h1>Adminille</h1>
            <hr>

            <?php if ($virhe): ?>
                <p class="viesti virhe"><?php echo $virhe; ?></p>
            <?php endif; ?>

            <?php if ($onnistui): ?>
                <p class="viesti onnistui"><?php echo $onnistui; ?></p>
            <?php endif; ?>

            <form method="post" class="juomalaji-form">
                <label for="nimi">Juomalaji</label>
                <input type="text" id="nimi" name="nimi" autocomplete="off">

                <label for="kuvaus">Kuvaus</label>
                <textarea id="kuvaus" name="kuvaus"></textarea>

                <button type="submit">LISÄÄ JUOMALAJI</button>
            </form>
        </section>
    </main>
</body>
</html>