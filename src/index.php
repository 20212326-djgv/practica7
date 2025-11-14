<?php
$host = 'mysql';
$user = 'root';
$pass = 'rootpassword';
$db   = 'practica7';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error conectando a MySQL: " . $conn->connect_error);
}

echo "Hola mundo desde PHP con Docker y conexión a MySQL!";
?>