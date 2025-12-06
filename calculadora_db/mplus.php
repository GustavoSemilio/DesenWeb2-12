<?php
header('Content-Type: application/json');
require 'db.php';

$entrada = $_GET['valor'];

$stmt = $pdo->prepare("UPDATE memoria SET valor = valor + ? WHERE id = 1");
$stmt->execute([$entrada]);

echo json_encode(['status' => 'adicionado']);
?>