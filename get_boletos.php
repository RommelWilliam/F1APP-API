<?php
include 'conexion.php';

header('Content-Type: application/json');

$response = array();
$query = "SELECT id_boleto, id_asistente, categoria FROM boletos";
$result = $conexion->query($query);

$boletos = array();

while ($row = $result->fetch_assoc()) {
    $boletos[] = $row;
}

echo json_encode($boletos);
?>
