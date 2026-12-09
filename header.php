<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($paginatitel); ?> - De Smaakmakers</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="container header-inner">
        <a href="/"><div class="logo">De Smaakmakers</div></a>
         <nav>
                <a href="#workshops">Workshops</a>
                <a href="#inschrijven">Inschrijven</a>
                <a href="#contact">Contact</a>
                <a href="workshops_create.php">Workshops toevoegen</a>
                <a href="workshops_overzicht.php">Overzicht workshops</a>
                <?php if (isset($_SESSION['gebruiker_id'])): ?>
                    <a href="account.php">Mijn account</a>
                    <a href="logout.php">Uitloggen</a>
                <?php else: ?>
                    <a href="login.php">Inloggen</a>
                    <a href="registreren.php">Registreren</a>
                <?php endif; ?>
            </nav>
    </div>
</header>


