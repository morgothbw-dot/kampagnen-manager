<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\EnvLoader;

EnvLoader::load(__DIR__ . '/../.env');

$connectionStatus = 'nicht verbunden';

try {
    $pdo = Database::connect();
    $pdo->query('SELECT 1');
    $connectionStatus = 'verbunden';
} catch (Throwable $exception) {
    $connectionStatus = 'Fehler: ' . $exception->getMessage();
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kampagnen-Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
            background: #f6f7fb;
            color: #1f2933;
        }
        .card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(31, 41, 51, 0.08);
            max-width: 640px;
        }
        h1 {
            margin-top: 0;
        }
        code {
            background: #eef2ff;
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Kampagnen-Manager</h1>
        <p>Willkommen! Diese Startseite bestätigt, dass der PHP-Server läuft.</p>
        <p>Datenbank-Status: <strong><?= htmlspecialchars($connectionStatus, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <p>Konfiguration via <code>.env</code> (siehe <code>.env.example</code>).</p>
    </div>
</body>
</html>
