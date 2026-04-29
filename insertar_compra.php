<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'conexion.php';

$datos = json_decode(file_get_contents("php://input"));

if (!$datos) {
    echo json_encode(["success" => false, "mensaje" => "JSON malformado o vacío"]);
    exit;
}

$nombre = $datos->nombre ?? '';
$correo = $datos->correo ?? '';
$numero_pasaporte = $datos->numero_pasaporte ?? '';
$numero_visa = $datos->numero_visa ?? '';
$categoria = $datos->categoria ?? '';
$id_evento = $datos->id_evento ?? null;

$response = ["success" => false, "mensaje" => ""];

if (!$nombre || !$correo || !$numero_visa || !$id_evento) {
    $response["mensaje"] = "Faltan datos obligatorios";
    echo json_encode($response);
    exit;
}

$query = "INSERT INTO asistentes (nombre, correo, numero_pasaporte, numero_visa, categoria, id_evento) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conexion->prepare($query);
$stmt->bind_param("sssssi", $nombre, $correo, $numero_pasaporte, $numero_visa, $categoria, $id_evento);

if ($stmt->execute()) {
    $response["success"] = true;
    $response["mensaje"] = "Asistente insertado correctamente";
} else {
    $response["mensaje"] = "Error al insertar asistente: " . $stmt->error;
}

$stmt->close();
$conexion->close();

echo json_encode($response);

