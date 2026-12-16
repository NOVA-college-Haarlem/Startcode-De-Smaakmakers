<?php

session_start();

if(empty($_SESSION['bevestiging'])){
    header("location: index.php");
    exit;
}

$bevestiging_gegevens = $_SESSION['bevestiging'];

unset($_SESSION['bevestiging']);

include __DIR__ . '/header.php';
?>
<section class="bedankt">
    <h1>Bedankt!</h1>
    <h2>Bedankt voor uw inschrijving! Als het nodig is nemen wij contact met u op!</h2>
</section>


