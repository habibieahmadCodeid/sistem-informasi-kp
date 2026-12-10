<?php

class Token
{
    /** Mengembalikan token Bearer dari header Authorization. */
    public static function requireBearerToken()
    {
        $authorization = isset($_SERVER['HTTP_AUTHORIZATION'])
            ? trim($_SERVER['HTTP_AUTHORIZATION'])
            : '';

        if ($authorization === '' && function_exists('getallheaders')) {
            $headers = getallheaders();
            foreach ($headers as $name => $value) {
                if (strcasecmp($name, 'Authorization') === 0) {
                    $authorization = trim($value);
                    break;
                }
            }
        }

        if (!preg_match('/^Bearer\s+(\S+)$/i', $authorization, $matches)) {
            Response::json(false, 'Token tidak ditemukan atau tidak valid.', null, 401);
        }

        return $matches[1];
    }

    /** Memverifikasi JWT HS256 dan memastikan token berasal dari peran yang diminta. */
    public static function requireIdentity($expectedRoles)
    {
        $token = self::requireBearerToken();
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            Response::json(false, 'Token tidak valid.', null, 401);
        }

        $configPath = __DIR__ . '/../config/config.php';
        if (!is_file($configPath)) {
            Response::json(false, 'Konfigurasi autentikasi belum tersedia.', null, 500);
        }
        $config = require $configPath;
        $secret = isset($config['token']['secret']) ? $config['token']['secret'] : '';
        if ($secret === '') {
            Response::json(false, 'Konfigurasi autentikasi belum tersedia.', null, 500);
        }

        list($encodedHeader, $encodedPayload, $encodedSignature) = $parts;
        $headerJson = self::base64UrlDecode($encodedHeader);
        $payloadJson = self::base64UrlDecode($encodedPayload);
        $signature = self::base64UrlDecode($encodedSignature);
        if ($headerJson === false || $payloadJson === false || $signature === false) {
            Response::json(false, 'Token tidak valid.', null, 401);
        }

        $header = json_decode($headerJson, true);
        $claims = json_decode($payloadJson, true);
        if (!is_array($header) || !is_array($claims) || !isset($header['alg']) || $header['alg'] !== 'HS256') {
            Response::json(false, 'Token tidak valid.', null, 401);
        }

        $expectedSignature = hash_hmac('sha256', $encodedHeader . '.' . $encodedPayload, $secret, true);
        if (!hash_equals($expectedSignature, $signature)) {
            Response::json(false, 'Token tidak valid.', null, 401);
        }

        if (isset($claims['exp']) && (!is_numeric($claims['exp']) || (int) $claims['exp'] <= time())) {
            Response::json(false, 'Token sudah kedaluwarsa.', null, 401);
        }

        $role = self::role($claims);
        $allowedRoles = is_array($expectedRoles) ? $expectedRoles : [$expectedRoles];
        if (!in_array($role, $allowedRoles, true)) {
            Response::json(false, 'Peran tidak sesuai.', null, 403);
        }

        $claimName = $role === 'instansi' ? 'idInstansi' : ($role === 'pembimbing' ? 'idPembimbing' : ($role === 'penguji' ? 'idPenguji' : null)); // DITAMBAH: cabang penguji
        if ($claimName === null || !isset($claims[$claimName]) || !is_int($claims[$claimName]) || $claims[$claimName] < 1) {
            Response::json(false, 'Identitas pengguna pada token tidak valid.', null, 401);
        }

        return $claims;
    }

    /** Mengambil peran dari claims JWT yang sudah diverifikasi. */
    public static function role($claims)
    {
        return isset($claims['role']) ? $claims['role'] : (isset($claims['peran']) ? $claims['peran'] : null);
    }

    /** Mengambil ID pengguna dari claim yang sesuai dengan perannya. */
    public static function idPengguna($claims)
    {
        $role = self::role($claims);
        $claimName = $role === 'instansi' ? 'idInstansi' : ($role === 'pembimbing' ? 'idPembimbing' : ($role === 'penguji' ? 'idPenguji' : null)); // DITAMBAH: cabang penguji
        return $claimName !== null && isset($claims[$claimName]) && is_int($claims[$claimName]) && $claims[$claimName] >= 1
            ? $claims[$claimName]
            : null;
    }

    private static function base64UrlDecode($value)
    {
        if (!preg_match('/^[A-Za-z0-9_-]*$/', $value)) {
            return false;
        }

        $base64 = strtr($value, '-_', '+/');
        $base64 .= str_repeat('=', (4 - strlen($base64) % 4) % 4);
        return base64_decode($base64, true);
    }
}