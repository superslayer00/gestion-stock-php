<?php
// Connexion à la base MySQL. Les valeurs viennent de variables
// d'environnement, avec des valeurs par défaut pour un MySQL local.
$host = getenv('DB_HOST') ?: 'localhost';
$name = getenv('DB_NAME') ?: 'mon_stock';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Connexion à la base impossible : ' . htmlspecialchars($e->getMessage()));
}

// Échappe un texte avant de l'afficher dans une page HTML.
function e($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}
