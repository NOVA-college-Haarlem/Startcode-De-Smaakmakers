<?php
require 'database.php';

$result = mysqli_query(
    $conn,
    "SELECT id, titel, categorie, DATE_FORMAT(datum, '%W %e %M') AS datum, prijs, plekken
     FROM workshops
     ORDER BY workshops.datum"
);

$workshops = [];
foreach (mysqli_fetch_all($result, MYSQLI_ASSOC) as $workshop) {
    // Uit de database komt alles als tekst. JavaScript wil getallen.
    $workshop['id']      = (int) $workshop['id'];
    $workshop['prijs']   = (float) $workshop['prijs'];
    $workshop['plekken'] = (int) $workshop['plekken'];
    $workshops[] = $workshop;
}

header('Content-Type: application/json');
echo json_encode($workshops);
