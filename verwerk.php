<?php
session_start();
// Verwerkt het inschrijfformulier.
// Let op: deze pagina controleert NIETS. Alles wat binnenkomt wordt geloofd.
// Dat los je op in JS Hoofdstuk 5 (server-side validatie).

$naam       = trim($_POST['naam'] ?? '');
$email      = trim($_POST['email'] ?? '');
$workshopId = (int) ($_POST['workshop'] ?? 0);
$aantal     = (int) ($_POST['aantal'] ?? 0);
$akkoord    = isset($_POST['akkoord']);
$telefoon   = trim($_POST['telefoon'] ?? '');
$dieet      = $_POST['dieet'] ?? 'geen';
$opmerking  = trim($_POST['opmerking'] ?? '');
$prijs      = $_POST['prijs'] ?? 50; 
$fouten     = [];

if ($naam === '') {
    $fouten[] = 'Vul je naam in.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $fouten[] = 'Vul een geldig e-mailadres in.';
}

if ($telefoon !== '' && !preg_match('/^0[0-9]{9}$/', $telefoon)) {
    $fouten[] = 'Vul een telefoonnummer in van 10 cijfers, of laat het leeg.';
}
if (!in_array($dieet, ['geen', 'vegetarisch', 'veganistisch'])) {
    $fouten[] = 'Kies een dieetwens uit de lijst.';
}
if (strlen($opmerking) > 500) {
    $fouten[] = 'Je opmerking mag maximaal 500 tekens zijn.';
}

require __DIR__ . '/database.php';

$result  = mysqli_execute_query($conn, "SELECT * FROM workshops WHERE id = ?", [$workshopId]);
$gekozen = mysqli_fetch_assoc($result);

$totaal = (float) $prijs * (int) $aantal;

if (count($fouten) === 0) {
    mysqli_execute_query(
        $conn,
        "INSERT INTO inschrijvingen (workshop_id, naam, email, telefoon, aantal, dieet, opmerking)
        VALUES (?, ?, ?, ?, ?, ?, ?)",
        [$workshopId, $naam, $email, $telefoon === '' ? null : $telefoon, $aantal, $dieet, $opmerking === '' ? null : $opmerking]
    );

    mysqli_execute_query($conn, "UPDATE workshops SET plekken = plekken - ? WHERE id = ?", [$aantal, $workshopId]);

    $_SESSION['bevestiging'] = [
        'naam'     => $naam,
        'workshop' => $gekozen['titel'],
        'datum'    => $gekozen['datum'],
        'aantal'   => $aantal,
        'totaal'   => $gekozen['prijs'] * $aantal,
    ];

header('Location: bedankt.php');
exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inschrijving ontvangen - De Smaakmakers</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
    <h1>Bedankt voor je inschrijving!</h1>
    <p>Naam: <?php echo htmlspecialchars($naam); ?></p>
    <p>E-mail: <?php echo htmlspecialchars($email); ?></p>
    <p>Workshop: <?php echo htmlspecialchars($gekozen['titel']); ?></p>
    <p>Aantal personen: <?php echo htmlspecialchars($aantal); ?></p>
    <p>Totaal te betalen: € <?php echo number_format($totaal, 2, ',', '.'); ?></p>
    <p><a href="index.html" class="knop">Terug</a></p>
</main>
</body>
</html>
