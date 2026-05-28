<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Cache-Control: no-cache, must-revalidate");

$type = $_GET['type'] ?? 'schedule'; // schedule | channels

$apiBase = "https://ofutbol.jdoxx.com/api/";
$apiKey  = "ym9v1rwOhJ69YSAwYvaxmjJQGV4BLJ";

$endpoints = [
    'schedule' => $apiBase . "shedule/" . $apiKey,
    'channels' => $apiBase . "channels/" . $apiKey,
];

$url = $endpoints[$type] ?? $endpoints['schedule'];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT        => 10,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_HTTPHEADER     => [
        "Accept: application/json",
        "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36"
    ]
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_errno($ch);
curl_close($ch);

if ($curlError || $httpCode !== 200) {
    http_response_code(502);
    echo json_encode(["error" => "No se pudo conectar con la API", "code" => $httpCode]);
    exit;
}

echo $response;
