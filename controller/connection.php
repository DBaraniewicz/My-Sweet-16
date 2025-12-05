<?php
// Load local config if present (copy `config.sample.php` to `config.php` and fill values)
if (file_exists(__DIR__ . '/../config.php')) {
    include __DIR__ . '/../config.php';
}

// Load .env loader if present and parse .env into environment variables
if (file_exists(__DIR__ . '/env.php')) {
    include __DIR__ . '/env.php';
    // load .env in project root if exists
    $envPath = __DIR__ . '/../.env';
    if (file_exists($envPath)) {
        loadEnv($envPath);
    }
}

function connect(){
    // Prefer environment variables (for example from a .env loader or server config)
    $dbHost = getenv('DB_HOST') ?: (isset($DB_HOST) ? $DB_HOST : 'localhost');
    $user   = getenv('DB_USER') ?: (isset($DB_USER) ? $DB_USER : 'root');
    $pass   = getenv('DB_PASS') ?: (isset($DB_PASS) ? $DB_PASS : '');
    $dbname = getenv('DB_NAME') ?: (isset($DB_NAME) ? $DB_NAME : '');

    $conn = new mysqli($dbHost, $user, $pass, $dbname);
    if ($conn->connect_error) {
        die('Database connection error: ' . $conn->connect_error);
    }
    return $conn;
}

function closeConnect($cn){
    $cn->close();
}
?>