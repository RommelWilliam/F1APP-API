<?php
header('Content-Type: application/json'); // Asegura que siempre se devuelva JSON

include 'conexion.php';


$input = file_get_contents("php://input");
$datos = json_decode($input);


if (!$datos) {
    echo json_encode(["success" => false, "mensaje" => "JSON inválido"]);
    exit;
}


if (
    empty($datos->nombre) ||
    empty($datos->correo) ||
    empty($datos->numero_pasaporte) ||
    empty($datos->numero_visa) ||
    empty($datos->categoria) ||
    empty($datos->id_evento)
) {
    echo json_encode(["success" => false, "mensaje" => "Faltan datos obligatorios"]);
    exit;
}

$nombre = $datos->nombre;
$correo = $datos->correo;
$numero_pasaporte = $datos->numero_pasaporte;
$numero_visa = $datos->numero_visa;
$categoria = $datos->categoria;
$id_evento = $datos->id_evento;

$response = ["success" => false, "mensaje" => ""];


$query = "INSERT INTO asistentes (nombre, correo, numero_pasaporte, numero_visa, categoria, id_evento)
          VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($query);


if (!$stmt) {
    echo json_encode(["success" => false, "mensaje" => "Error en prepare(): " . $conexion->error]);
    exit;
}

$stmt->bind_param("sssssi", $nombre, $correo, $numero_pasaporte, $numero_visa, $categoria, $id_evento);

if ($stmt->execute()) {
    $response["success"] = true;
    $response["mensaje"] = "Asistente registrado correctamente";
    $response['id'] = $conexion->insert_id;
} else {
    $response["mensaje"] = "Error en execute(): " . $stmt->error;
}

echo json_encode($response);

$stmt->close();
$conexion->close();
?>
