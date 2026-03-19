<?php
// Constantes du projet
define('BASE_URL', 'http://localhost/club_lecture/public');
define('DB_HOST', 'localhost');
define('DB_NAME', 'club_lecture');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connexion MySQLi procédurale
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Vérification de la connexion
if (!$conn) {
    die('Erreur de connexion : ' . mysqli_connect_error());
}

// Encodage UTF-8
mysqli_set_charset($conn, 'utf8');