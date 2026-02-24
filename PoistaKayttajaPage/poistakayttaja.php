<?php
// Näytetään PHP-virheet (helpottaa testaamista)


// Käynnistetään sessio
session_start();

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
require_once "../yhteys.php";

// Tarkistetaan että käyttäjä on admin
if (!isset($_SESSION["rooli"]) || $_SESSION["rooli"] !== "admin") {
    // Jos ei ole admin, siirretään login-sivulle
    header("Location: ../LoginPage/login.php");
    exit;
}

// Tarkistetaan onko poista-parametri annettu
if (isset($_GET["poista"])) {

    // Otetaan poistettavan käyttäjän id
    $id = $_GET["poista"];

    // SQL-kysely käyttäjän poistamiseen
    $sql = "DELETE FROM kayttaja WHERE id = ?";

    // Valmistellaan kysely
    $stmt = $yhteys->prepare($sql);

    // Sidotaan id kyselyyn
    $stmt->bind_param("i", $id);

    // Suoritetaan kysely
    $stmt->execute();
}

// Haetaan kaikki käyttäjät tietokannasta
$sql = "SELECT id, kayttajatunnus FROM kayttaja";
$tulos = $yhteys->query($sql);
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="poistakayttaja.css">
    <title>Document</title>
</head>
<body>
  <div class="page">
    <h2>Poista käyttäjä</h2>

<?php
while ($row = $tulos->fetch_assoc()) {
    echo "<div class='user-row'>";
    echo "<span class='user-name'>Käyttäjä: " . htmlspecialchars($row['kayttajatunnus']) . "</span>";
    echo "<a href='poistakayttaja.php?poista=" . $row['id'] . "'>
            <button class='btn-delete'>Poista</button>
          </a>";
    echo "</div>";
}
?>


  </div>
</body>
</html>