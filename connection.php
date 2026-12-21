<?php
    // Database credentials come from environment variables only — there are
    // no hardcoded fallbacks. Copy .env.example to .env for local runs;
    // Docker Compose passes the same variables in via docker-compose.yml.
    // Variables already set in the real environment take precedence over .env.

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

    $servername = getenv('DB_HOST');
    $username = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');
    $dbname = getenv('DB_NAME');

    $missing = [];
    if ($servername === false || $servername === '') $missing[] = 'DB_HOST';
    if ($username === false || $username === '') $missing[] = 'DB_USER';
    if ($password === false) $missing[] = 'DB_PASSWORD';
    if ($dbname === false || $dbname === '') $missing[] = 'DB_NAME';
    if ($missing) {
        die("Missing required environment variable(s): " . implode(', ', $missing)
            . ". Copy .env.example to .env and set them.");
    }

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>
