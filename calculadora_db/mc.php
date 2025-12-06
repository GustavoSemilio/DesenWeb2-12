<?php
header('Content-Type: application/json');
require 'db.php';

$pdo->query("UPDATE memoria SET valor = 0 WHERE id = 1");
echo json_encode(['status' => 'limpo']);
?>