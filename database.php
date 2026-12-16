<?php

$dbhost = 'mariadb';
$dbname = 'smaakmakers';
$dbuser = 'root';
$dbpass = 'password';

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Nederlandse dag- en maandnamen bij DATE_FORMAT
mysqli_query($conn, "SET lc_time_names = 'nl_NL'");
