<?php
$host = 'localhost';
$db   = 'calculadora_db';
$user = 'root'; // Seu usuário
$pass = '';     // Sua senha
$pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
?>