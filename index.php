<?php

declare(strict_types=1); // Kontrolliert die Typen der Variablen und Parameter streng.

require __DIR__ . '/vendor/autoload.php'; // Lädt die Abhängigkeiten, die mit Composer installiert wurden.

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__); //ausm DIR -  .env-Datei laden.
$dotenv->load(); // Lädt die Umgebungsvariablen aus der .env-Datei.

$host = $_ENV['DB_HOST'] ?? null;
$database = $_ENV['DB_NAME'] ?? null;
$username = $_ENV['DB_USER'] ?? null;
$password = $_ENV['DB_PASSWORD'] ?? null;

if (!$host || !$database || !$username || !$password) {
    throw new RuntimeException(
        'Die Datenbank-Konfiguration ist unvollständig.'
    );
}

$dsn = sprintf( // Erstellt den Data Source Name und setztz Werte in einen vorbereiteten String ein.
    'mysql:host=%s;dbname=%s;charset=utf8mb4', // utf8mb4 ist eine Zeichenkodierung, die alle Unicode-Zeichen unterstützt.
    $host,
    $database
);

try {
    $pdo = new PDO( // PDO-Instanz für die Datenbankverbindung.
        $dsn,
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Fehlerbehandlung: Wirft eine Ausnahme bei einem Fehler.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Standard-Fetch-Modus: Gibt Ergebnisse als assoziatives Array zurück.
            PDO::ATTR_EMULATE_PREPARES => false, // Deaktiviert die Emulation von vorbereiteten Anweisungen, um echte vorbereitete Anweisungen zu verwenden.
        ]
    );
} catch (PDOException $exception) {
    exit('Datenbankfehler: ' . $exception->getMessage());
}

?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <title>Web-Glossar</title>
</head>
<body>

    <h1>Web-Glossar</h1>

</body>
</html>