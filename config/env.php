<?php
/**
 * Read-only environment helper.
 * Checks process environment variables first, then parses project .env read-only.
 * Never modifies .env or exposes values.
 */

if (!function_exists('skilledu_load_env')) {
    function skilledu_load_env(?string $path = null): array
    {
        static $cache = [];
        $envPath = $path ?? dirname(__DIR__) . '/.env';

        if (isset($cache[$envPath])) {
            return $cache[$envPath];
        }

        if (!is_file($envPath) || !is_readable($envPath)) {
            $cache[$envPath] = [];
            return [];
        }

        $vars = [];
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            $cache[$envPath] = [];
            return [];
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $eqPos));
            $value = trim(substr($trimmed, $eqPos + 1));

            if (strlen($value) >= 2) {
                $first = $value[0];
                $last = $value[strlen($value) - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                }
            }

            if ($key !== '') {
                $vars[$key] = $value;
            }
        }

        $cache[$envPath] = $vars;
        return $vars;
    }
}

if (!function_exists('skilledu_env')) {
    function skilledu_env(string $key, string $default = ''): string
    {
        $val = getenv($key);
        if ($val !== false && $val !== '') {
            return (string)$val;
        }

        $vars = skilledu_load_env();
        if (array_key_exists($key, $vars) && $vars[$key] !== '') {
            return (string)$vars[$key];
        }

        return $default;
    }
}
