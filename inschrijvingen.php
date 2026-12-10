<?php
require 'admin_check.php';
require 'database.php';

$sql = "SELECT inschrijvingen.id, inschrijvingen.naam, inschrijvingen.email,
                inschrijvingen.aantal, inschrijvingen.dieet,
                workshops.titel, workshops.datum
        FROM inschrijvingen
        JOIN workshops ON inschrijvingen.workshop_id = workshops.id
        ORDER BY workshops.datum, inschrijvingen.naam";

$result = mysqli_query($conn, $sql);
$inschrijvingen = mysqli_fetch_all($result, MYSQLI_ASSOC);

$paginatitel = 'Inschrijvingen';
require 'header.php';
?>


<table>
    <thead>
        <tr>
            <th>id</th>
            <th>titel</th>
            <th>datum</th>
            <th>naam</th>
            <th>email</th>
            <th>aantal</th>
            <th>dieet</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($inschrijvingen as $inschrijving):?>
            <tr>
                <td><?php echo $inschrijving['id']?></td>
                <td><?php echo $inschrijving['titel']?></td>
                <td><?php echo $inschrijving['datum']?></td>
                <td><?php echo $inschrijving['naam']?></td>
                <td><?php echo $inschrijving['email']?></td>
                <td><?php echo $inschrijving['aantal']?></td>
                <td><?php echo $inschrijving['dieet']?></td>
                <td><a href="workshop_inschrijvingen.php?id=<?php echo $inschrijving['id']; ?>">Inschrijvingen</a></td>
            </tr>
        <?php endforeach;?>
    </tbody>
</table>
