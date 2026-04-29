<?php

header('Content-Type: application/json');


error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'conexion.php';  

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_asistente = isset($_POST['id_asistente']) ? intval($_POST['id_asistente']) : 0;
    $categoria = isset($_POST['categoria']) ? $_POST['categoria'] : '';

    if ($id_asistente > 0 && !empty($categoria)) {
        $query = "INSERT INTO boletos (id_asistente, categoria) VALUES (?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("is", $id_asistente, $categoria);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['mensaje'] = "Boleto insertado correctamente";
        } else {
            $response['success'] = false;
            $response['mensaje'] = "Error al insertar el boleto: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $response['success'] = false;
        $response['mensaje'] = "Datos incompletos";
    }
} else {
    $response['success'] = false;
    $response['mensaje'] = "Método no permitido";
}

echo json_encode($response);
?>

