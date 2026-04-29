<?php
include 'conexion.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_evento = isset($_POST['id_evento']) ? intval($_POST['id_evento']) : 0;

    if ($id_evento > 0) {
        $query = "DELETE FROM eventos WHERE id_evento = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id_evento);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['mensaje'] = "Evento eliminado correctamente";
        } else {
            $response['success'] = false;
            $response['mensaje'] = "Error al eliminar evento: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $response['success'] = false;
        $response['mensaje'] = "ID de evento inválido";
    }
} else {
    $response['success'] = false;
    $response['mensaje'] = "Método no permitido";
}

header('Content-Type: application/json');
echo json_encode($response);
?>
