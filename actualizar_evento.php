<?php
include 'conexion.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_evento = isset($_POST['id_evento']) ? intval($_POST['id_evento']) : 0;
    $nombre = $_POST['nombre'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $hora = $_POST['hora'] ?? '';
    $ubicacion = $_POST['ubicacion'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';

    if ($id_evento > 0 && $nombre != '' && $fecha != '' && $hora != '') {
        $query = "UPDATE eventos SET nombre = ?, fecha = ?, hora = ?, ubicacion = ?, descripcion = ? WHERE id_evento = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssi", $nombre, $fecha, $hora, $ubicacion, $descripcion, $id_evento);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['mensaje'] = "Evento actualizado correctamente";
        } else {
            $response['success'] = false;
            $response['mensaje'] = "Error al actualizar evento: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $response['success'] = false;
        $response['mensaje'] = "Datos incompletos o ID inválido";
    }
} else {
    $response['success'] = false;
    $response['mensaje'] = "Método no permitido";
}

header('Content-Type: application/json');
echo json_encode($response);
?>
