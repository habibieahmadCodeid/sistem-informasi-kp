<?php
$id = isset($argv[1]) ? (int) $argv[1] : 1;

$file = __DIR__ . '/../config/config.php';
if (!is_file($file)) {
    $file = __DIR__ . '/../config/config.example.php';
}
$config = require $file;

function b64($d)
{
    return rtrim(strtr(base64_encode($d), '+/', '-_'), '=');
}

$header = b64(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
$payload = b64(json_encode(['role' => 'pembimbing', 'idPembimbing' => $id, 'exp' => time() + 86400]));
$signature = b64(hash_hmac('sha256', $header . '.' . $payload, $config['token']['secret'], true));

echo $header . '.' . $payload . '.' . $signature . PHP_EOL;