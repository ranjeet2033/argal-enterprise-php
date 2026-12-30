<?php
declare(strict_types=1);

namespace Argal;

final class ApiResponse
{
    public static function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function ok(mixed $data = null, string $message = 'OK', int $status = 200): never
    {
        self::json(['ok' => true, 'message' => $message, 'data' => $data], $status);
    }

    public static function error(string $message, int $status = 400, array $details = []): never
    {
        $body = ['ok' => false, 'error' => $message];
        if (!empty($details)) {
            $body['details'] = $details;
        }
        self::json($body, $status);
    }
}
