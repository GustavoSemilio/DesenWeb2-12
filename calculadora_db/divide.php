<?php
header('Content-Type: application/json');
$x = $_GET['x'];
$y = $_GET['y'];

$res = ($y != 0) ? $x / $y : 'Erro';
echo json_encode(['resultado' => $res]);
?>