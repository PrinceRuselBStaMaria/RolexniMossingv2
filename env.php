<?php
    // Loads .env (project root) into the environment for local (non-Docker)
    // runs. Variables already set in the real environment take precedence;
    // Docker Compose sets them via docker-compose.yml instead.
    // Include this (require_once) from any page that reads env variables
    // without going through connection.php, e.g. index.php.

    $envFile = __DIR__ . '/.env';
    if (is_readable($envFile)) {
        foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim(trim($value), "\"'");
            if ($key !== '' && getenv($key) === false) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
?>
