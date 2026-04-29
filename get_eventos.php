<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);


include 'conexion.php';


$sql = "SELECT * FROM eventos";
$result = $conexion->query($sql);

$eventos = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $eventos[] = $row;
    }
}

echo json_encode($eventos);


$conexion->close();
?>