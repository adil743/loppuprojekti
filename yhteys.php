<?php
$palvelin   = "localhost";
$kayttaja   = "root";
$salasana   = "";
$tietokanta = "drinkitAdil";

$yhteys = new mysqli($palvelin, $kayttaja, $salasana, $tietokanta);

if ($yhteys->connect_error) {
    die("Yhteys epäonnistui: " . $yhteys->connect_error);
}

$yhteys->set_charset("utf8mb4");
?>