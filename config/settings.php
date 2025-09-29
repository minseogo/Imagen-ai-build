<?php
function loadEnv($path = __DIR__ . '/../.env') {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        [$name, $value] = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
    }
}
loadEnv();

$settings = [
    'projectId' => $_ENV['GOOGLE_PROJECT_ID'],
    'location'  => $_ENV['GOOGLE_LOCATION'],
    'model'     => $_ENV['GOOGLE_MODEL'],
    'keyFile'   => $_ENV['GOOGLE_KEY_FILE'] ?? null,
    'accessToken' => $_ENV['GOOGLE_ACCESS_TOKEN'] ?? null,
];
return $settings;
