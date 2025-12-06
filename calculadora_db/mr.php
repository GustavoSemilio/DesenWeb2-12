<?php
header('Content-Type: application/json');
require 'db.php';

$stmt = $pdo->query("SELECT valor FROM memoria WHERE id = 1");
$dado = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode(['memoria' => $dado['valor']]);
?>