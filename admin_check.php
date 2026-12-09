<?php
require 'session_check.php';

if ($_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    echo 'Deze pagina is alleen voor medewerkers. <a href="account.php">Terug naar je account</a>';
    exit;
}
