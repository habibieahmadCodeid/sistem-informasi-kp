<?php

class Request
{
    public static function json()
    {
        $rawBody = file_get_contents('php://input');
        $data = json_decode($rawBody, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
            throw new InvalidArgumentException('Body request harus berupa objek JSON yang valid.');
        }

        return $data;
    }
}
