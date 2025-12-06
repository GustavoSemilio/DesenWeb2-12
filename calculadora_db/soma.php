<?php
header('Content-Type: application/json');
$x = $_GET['x'];
$y = $_GET['y'];
echo json_encode(['resultado' => $x + $y]);
?>