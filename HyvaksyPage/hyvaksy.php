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
// Yhdistetään tietokantaan
require "../yhteys.php";

// Jos Hyväksy-nappia painetaan
if (isset($_POST['hyvaksy'])) {

    // Otetaan drinkin id lomakkeesta
    $id = $_POST['drinkki_id'];

    // Päivitetään drinkki hyväksytyksi
    $sql = "UPDATE drinkki SET hyvaksytty = 1 WHERE id = $id";
    $yhteys->query($sql);
}

// Jos Hylkää-nappia painetaan
if (isset($_POST['hylkaa'])) {

    // Otetaan drinkin id lomakkeesta
    $id = $_POST['drinkki_id'];

    // Poistetaan drinkki tietokannasta
    $sql = "DELETE FROM drinkki WHERE id = $id";
    $yhteys->query($sql);
}

// Haetaan kaikki hyväksymättömät drinkit
$sql = "SELECT id, nimi FROM drinkki WHERE hyvaksytty = 0";
$tulos = $yhteys->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>

    <!-- CSS-tyylit -->
    <link rel="stylesheet" href="hyvaksy.css">
</head>
<body>

<!-- Sivun otsikko -->
<h1>Reseptin hyväksyminen</h1>

<?php
// Jos ei ole yhtään hyväksyttävää reseptiä
if ($tulos->num_rows === 0): ?>
    <p>Ei hyväksyttäviä reseptejä.</p>
<?php endif; ?>

<?php
// Käydään kaikki reseptit läpi
while ($rivi = $tulos->fetch_assoc()): ?>
    <div class="row">

        <!-- Reseptin nimi -->
        <div class="nimi"><?= htmlspecialchars($rivi['nimi']) ?></div>

        <!-- Hyväksy-lomake -->
        <form method="post">
            <input type="hidden" name="drinkki_id" value="<?= $rivi['id'] ?>">
            <button type="submit" name="hyvaksy" class="ok">Hyväksy</button>
        </form>

        <!-- Hylkää-lomake -->
        <form method="post">
            <input type="hidden" name="drinkki_id" value="<?= $rivi['id'] ?>">
            <button type="submit" name="hylkaa" class="del">Hylkää</button>
        </form>

    </div>
<?php endwhile; ?>

</body>
</html>