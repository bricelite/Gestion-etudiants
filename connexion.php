<?php
$host = 'localhost';
$dbname = 'gestion_etudiants';
$user = 'root';
$password = ''; // Laisse vide si tu utilises XAMPP/WAMP par défaut

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>