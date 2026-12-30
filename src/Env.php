<?php
declare(strict_types=1);

namespace Argal;

final class Env
{
    private static bool $loaded = false;

    public static function load(string $filePath): void
    {
        if (self::$loaded || !is_readable($filePath)) {
            self::$loaded = true;
            return;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }
            [$key, $val] = array_map('trim', explode('=', $trimmed, 2));
            if ($key === '') {
                continue;
            }
            // Strip matching surrounding quotes
            if (strlen($val) >= 2 && (($val[0] === '"' && $val[-1] === '"') || ($val[0] === "'" && $val[-1] === "'"))) {
                $val = substr($val, 1, -1);
            }
            if (getenv($key) === false) {
                putenv("{$key}={$val}");
                $_ENV[$key] = $val;
            }
        }
        self::$loaded = true;
    }

    public static function get(string $key, string $default = ''): string
    {
        $val = $_ENV[$key] ?? getenv($key);
        return ($val === false || $val === null) ? $default : (string) $val;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $val = strtolower(trim(self::get($key, $default ? 'true' : 'false')));
        return in_array($val, ['1', 'true', 'yes', 'on'], true);
    }

    public static function int(string $key, int $default = 0): int
    {
        $val = self::get($key, (string) $default);
        return is_numeric($val) ? (int) $val : $default;
    }
}
