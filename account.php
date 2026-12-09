<?php
require 'session_check.php';

$paginatitel = 'Mijn account';
require 'header.php';
?>

<h1>Welkom, <?php echo htmlspecialchars($_SESSION['voornaam']); ?>!</h1>

<?php if ($_SESSION['rol'] === 'admin'): ?>
    <h2>Beheer</h2>
    <ul>
        <li><a href="workshops_overzicht.php">Workshops beheren</a></li>
        <li><a href="workshop_create.php">Nieuwe workshop</a></li>
    </ul>
<?php endif; ?>

<?php require 'footer.php'; ?>
