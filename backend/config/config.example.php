<?php

return [
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'sistem_informasi_kp',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'token' => [
        // Samakan dengan secret yang dipakai modul login. Ganti nilai contoh ini.
        'secret' => 'ganti-dengan-secret-acak-minimal-32-karakter',
    ],
];
