<?php
echo "<h1>LEMP działa poprawnie</h1>";
echo "<p>Nginx + PHP-FPM + MySQL + phpMyAdmin</p>";

$host = 'mysql';
$dbname = 'testdb';
$user = 'appuser';
$password = trim(file_get_contents('/run/secrets/mysql_password'));

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    echo "<p>Połączenie z bazą danych działa poprawnie.</p>";
} catch (PDOException $e) {
    echo "<p>Brak połączenia z bazą danych.</p>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>