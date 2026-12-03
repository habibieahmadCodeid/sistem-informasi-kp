<?php

class Response
{
    public static function json($status, $pesan, $data = null, $httpCode = 200, $errors = null)
    {
        http_response_code($httpCode);
        header('Content-Type: application/json; charset=utf-8');

        $body = [
            'status' => (bool) $status,
            'pesan' => $pesan,
            'data' => $data,
        ];

        if ($errors !== null) {
            $body['errors'] = $errors;
        }

        echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
