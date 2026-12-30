<?php
declare(strict_types=1);

namespace Argal;

use PDO;

final class I18n
{
    public const ACTIVE_LOCALES = ['en', 'hi'];
    public const FUTURE_LOCALES = ['ar', 'fr', 'sw']; // Disabled until approved translations exist
    public const RTL_LOCALES = ['ar'];

    private static ?array $dbCache = null;

    public static function isRtl(string $locale): bool
    {
        return in_array($locale, self::RTL_LOCALES, true);
    }

    public static function dir(string $locale): string
    {
        return self::isRtl($locale) ? 'rtl' : 'ltr';
    }

    public static function loadFromDb(string $locale): array
    {
        if (self::$dbCache !== null && isset(self::$dbCache[$locale])) {
            return self::$dbCache[$locale];
        }
        $map = [];
        try {
            $pdo = Database::connection();
            $st = $pdo->prepare("SELECT translation_key, translation_value FROM translations WHERE locale = :loc AND status = 'published'");
            $st->execute([':loc' => $locale]);
            foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $map[(string) $row['translation_key']] = (string) $row['translation_value'];
            }
        } catch (\Throwable $e) {
            // Safe fallback to PHP arrays if DB unavailable
        }
        self::$dbCache[$locale] = $map;
        return $map;
    }

    public static function translate(string $key, string $locale, array $fallbackEn = [], array $fallbackHi = []): string
    {
        $db = self::loadFromDb($locale);
        if (isset($db[$key]) && $db[$key] !== '') {
            return $db[$key];
        }
        if ($locale === 'hi' && isset($fallbackHi[$key])) {
            return $fallbackHi[$key];
        }
        if (isset($fallbackEn[$key])) {
            return $fallbackEn[$key];
        }
        return $key;
    }
}
