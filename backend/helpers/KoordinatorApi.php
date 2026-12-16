<?php

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../controllers/KoordinatorKPController.php';

class KoordinatorApi
{
    public static function controller()
    {
        try {
            return new KoordinatorKPController(Database::connect());
        } catch (Throwable $exception) {
            error_log('Koordinator API: ' . $exception->getMessage());
            Response::json(false, 'Koneksi database gagal.', null, 500);
        }
    }

    public static function requireMethod(array $allowedMethods)
    {
        $method = isset($_SERVER['REQUEST_METHOD'])
            ? strtoupper($_SERVER['REQUEST_METHOD'])
            : 'GET';

        if (!in_array($method, $allowedMethods, true)) {
            header('Allow: ' . implode(', ', $allowedMethods));
            Response::json(false, 'Metode request tidak diizinkan.', null, 405);
        }

        return $method;
    }

    public static function body()
    {
        try {
            return Request::json();
        } catch (InvalidArgumentException $exception) {
            Response::json(false, 'Body request harus berupa JSON yang valid.', null, 422);
        }
    }
}