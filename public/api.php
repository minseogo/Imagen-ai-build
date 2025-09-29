<?php
header("Content-Type: application/json");

$settings = include __DIR__ . '/../config/settings.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Imagen.php';

$input = json_decode(file_get_contents("php://input"), true);
$prompt = $input['prompt'] ?? 'A fantasy castle on a mountain';

$token = Auth::getAccessToken($settings);
if (!$token) {
    echo json_encode(["error" => "토큰을 가져올 수 없습니다. .env 설정을 확인하세요."]);
    exit;
}

$imagen = new Imagen($settings, $token);
$result = $imagen->generate($prompt);

// 이미지 저장
$imageBase64 = $result['predictions'][0]['bytesBase64Encoded'] ?? null;
$savedFile = null;

if ($imageBase64) {
    $saveDir = __DIR__ . '/../logs/images';
    if (!is_dir($saveDir)) mkdir($saveDir, 0777, true);

    $fileName = 'imagen_' . date('Ymd_His') . '.png';
    $filePath = $saveDir . '/' . $fileName;

    file_put_contents($filePath, base64_decode($imageBase64));
    $savedFile = $fileName;
}

echo json_encode([
    'prompt' => $prompt,
    'savedFile' => $savedFile,
    'imageBase64' => $imageBase64,
    'raw' => $result
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
