<?php
/**
 * Centralized database connection factory.
 * Uses environment variables (via read-only .env loader) with existing local defaults.
 */

require_once __DIR__ . '/env.php';

if (!function_exists('skilledu_db_connect')) {
    function skilledu_db_connect(): mysqli
    {
        $host = skilledu_env('DB_HOST', 'localhost');
        $username = skilledu_env('DB_USER', 'root');
        $password = skilledu_env('DB_PASS', '');
        $dbname = skilledu_env('DB_NAME', 'skilledu_dummy');

        mysqli_report(MYSQLI_REPORT_OFF);
        return @new mysqli($host, $username, $password, $dbname);
    }
}
