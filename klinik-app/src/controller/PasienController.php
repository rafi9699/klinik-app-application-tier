<?php
require_once '../service/PasienService.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    $service = new PasienService();
    $service->simpanPasien($data);

    // Kirim notifikasi ke WebSocket
    $payload = json_encode([
        "event" => "pasien_baru",
        "data" => $data
    ]);

    $ch = curl_init("http://localhost:3000/notify");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_RETURNTRANSFER => true
    ]);
    curl_exec($ch);
    curl_close($ch);

    echo json_encode(["status" => "ok"]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
