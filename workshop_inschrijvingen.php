<?php

require __DIR__ . "/database.php";

$id = (int) ($_GET['id'] ?? 0);

$result   = mysqli_execute_query($conn, "SELECT * FROM workshops WHERE id = ?", [$id]);
$workshop = mysqli_fetch_assoc($result);

if(is_null($workshop)){
    echo "Deze workshops bestaat niet";
    echo "<a href='inschrijvingen.php'>Terug naar inschrijvingen</a>";
    exit;
}


$result = mysqli_execute_query(
    $conn,
    "SELECT inschrijvingen.naam, inschrijvingen.email, inschrijvingen.aantal,
            inschrijvingen.dieet, inschrijvingen.opmerking
     FROM inschrijvingen
     JOIN workshops ON inschrijvingen.workshop_id = workshops.id
     WHERE workshops.id = ?
     ORDER BY inschrijvingen.naam",
    [$id]
);


$inschrijvingen = mysqli_fetch_all($result, MYSQLI_ASSOC);

if(count($inschrijvingen) == 0){
     echo "Er zijn geen inschrijvingen voor deze workshop";
    exit;
}


$paginatitel = 'Inschrijvingen per workshops';
require 'header.php';
?>


<table>
    <thead>
        <tr>
            <th>naam</th>
            <th>email</th>
            <th>aantal</th>
            <th>dieet</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($inschrijvingen as $inschrijving): ?>

            <tr>
                <td><?php echo $inschrijving['naam']?></td>
                <td><?php echo $inschrijving['email']?></td>
                <td><?php echo $inschrijving['aantal']?></td>
                <td><?php echo $inschrijving['dieet']?></td>
            </tr>
        <?php endforeach;?>
    </tbody>

