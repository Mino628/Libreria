<?php
$host = "sql105.infinityfree.com";
$db = "if0_41614868_Libreria";
$user = "if0_41614868";
$pass = "Yohanser080270";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>