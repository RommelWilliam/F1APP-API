<?php
header("Content-Type: application/json; charset=UTF-8");

$json = file_get_contents("php://input");
file_put_contents("log_evento.txt", $json . "\n", FILE_APPEND);

$data = json_decode($json, true);
if (!$data) {
    echo json_encode(["estado" => "error", "mensaje" => "JSON inválido o vacío"]);
    exit;
}

echo json_encode(["estado" => "ok", "mensaje" => "Recibido correctamente", "datos" => $data]);
?>
