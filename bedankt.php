<?php

session_start();

if(empty($_SESSION['bevestiging'])){
    header("location: index.php");
    exit;
}

$bevestiging_gegevens = $_SESSION['bevestiging'];

unset($_SESSION['bevestiging']);


?>


