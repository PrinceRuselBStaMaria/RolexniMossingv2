<?php
    // Defaults match a stock XAMPP install (localhost / root / no password).
    // Docker Compose sets DB_HOST=db etc. via the environment — see
    // docker-compose.yml. Override locally with real env vars if needed.
    $servername = getenv('DB_HOST') ?: "localhost";
    $username = getenv('DB_USER') ?: "root";
    $password = getenv('DB_PASSWORD');
    if ($password === false) $password = "";
    $dbname = getenv('DB_NAME') ?: "rolex_ng_mahirap";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>
