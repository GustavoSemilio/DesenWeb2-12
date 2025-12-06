<?php
header('Content-Type: application/json');
$valor = $_GET['valor'];
echo json_encode(['resultado' => sqrt($valor)]);
?>