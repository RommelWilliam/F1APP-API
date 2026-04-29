
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header("Content-Type: application/json; charset=UTF-8");
include 'conexion.php';

$json = file_get_contents("php://input");
$data = json_decode($json, true);
file_put_contents('php://stderr', "JSON recibido: " . file_get_contents('php://input') . "\n");



file_put_contents("log_evento.txt", $json); // puedes borrar esto después

if (!$data) {
    echo json_encode(["estado" => "error", "mensaje" => "No se recibió información válida"]);
    exit;
}


$nombre_evento = $data["nombre_evento"] ?? '';
$descripcion = $data["descripcion"] ?? '';
$lugar = $data["lugar"] ?? '';
$fecha = $data["fecha"] ?? '';
$precio_normal = $data["precio_normal"] ?? 0;
$precio_vip = $data["precio_vip"] ?? 0;
$disponibilidad = $data["disponibilidad"] ?? 0;

$sql = "INSERT INTO eventos (nombre_evento, descripcion, lugar, fecha, precio_normal, precio_vip, disponibilidad) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssssddi", $nombre_evento, $descripcion, $lugar, $fecha, $precio_normal, $precio_vip, $disponibilidad);

if ($stmt->execute()) {
    echo json_encode(["estado" => "ok", "mensaje" => "Evento agregado correctamente"]);
} else {
    echo json_encode(["estado" => "error", "mensaje" => "Error al agregar el evento"]);
}

$stmt->close();
$conexion->close();
?>


