<?php
namespace App\Core;
class Lang {
    public static function current(): string {
        $config = require __DIR__ . '/../../config/config.php';
        if (!empty($_GET['lang'])) {
            $locale = preg_replace('/[^a-zA-Z_-]/', '', $_GET['lang']);
            setcookie('lang', $locale, time()+60*60*24*365, '/');
            $_COOKIE['lang'] = $locale;
        }
        $locale = $_COOKIE['lang'] ?? $config['app']['default_locale'] ?? 'pt';
        return $locale;
    }
    public static function get(string $key, array $replace = []): string {
        $locale = self::current();
        $fallback = (require __DIR__ . '/../../config/config.php')['app']['fallback_locale'] ?? 'en';
        $path = __DIR__ . '/../../resources/lang/' . $locale . '.php';
        $strings = file_exists($path) ? require $path : [];
        $value = $strings[$key] ?? null;
        if ($value === null) {
            $fallbackPath = __DIR__ . '/../../resources/lang/' . $fallback . '.php';
            $fallbackStrings = file_exists($fallbackPath) ? require $fallbackPath : [];
            $value = $fallbackStrings[$key] ?? $key;
        }
        foreach ($replace as $k => $v) {
            $value = str_replace('{'.$k.'}', $v, $value);
        }
        return $value;
    }
}
