<?php
session_start();
require 'database.php';

$fout  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email      = trim($_POST['email'] ?? ''); //null coalence operator
    $wachtwoord = $_POST['wachtwoord'] ?? '';

    $result    = mysqli_execute_query($conn, "SELECT * FROM gebruikers WHERE email = ?", [$email]);
    $gebruiker = mysqli_fetch_assoc($result); 

    if ($gebruiker && password_verify($wachtwoord, $gebruiker['wachtwoord'])) {
        session_regenerate_id(true);

        $_SESSION['gebruiker_id'] = $gebruiker['id'];
        $_SESSION['voornaam']     = $gebruiker['voornaam'];
        $_SESSION['email']        = $gebruiker['email'];
        $_SESSION['rol']          = $gebruiker['rol'];

        header('Location: account.php');
        exit;
    }

    $fout = 'E-mailadres of wachtwoord is onjuist.';
}

$paginatitel = 'Inloggen';
require 'header.php';

?>


<form action="" method="post">
    <?php if(!empty($fout)):?>
        <?php echo $fout ?>
    <?php endif ?>
    
    <div class="veld">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" autocomplete="email">
    </div>
    <div class="veld">
        <label for="wachtwoord">Wachtwoord</label>
        <input type="password" name="wachtwoord" id="wachtwoord" autocomplete="current-password">
    </div>
    <button type="submit">Login!</button>
</form>