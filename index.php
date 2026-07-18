<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Databank;
use App\GlossaryStatements;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$entries = [];
$errorMessage = null;

try {
    $database = new Databank(
        $_ENV['DB_HOST'],
        $_ENV['DB_NAME'],
        $_ENV['DB_USER'],
        $_ENV['DB_PASSWORD']
    );

    $repository = new GlossaryStatements(
        $database->getConnection()
    );

    $category = trim($_GET['category'] ?? '');

    if ($category !== '') {
        $entries = $repository->selectByCategory($category);
    } else {
        $entries = $repository->findAll();
    }
} catch (Throwable $exception) {
    exit(
        '<pre>'
        . htmlspecialchars($exception->getMessage())
        . '</pre>'
    );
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

<form method="GET" action="index.php">
    <label for="category">Kategorie:</label>

    <input
        type="text"
        id="category"
        name="category"
        value="<?= htmlspecialchars($category ?? '') ?>"
        placeholder="Zum Beispiel SQL"
    >

    <button type="submit">Suchen</button>

    <a href="index.php">Alle anzeigen</a>
</form>

<?php if ($errorMessage !== null): ?>
    <p>
        <?= htmlspecialchars($errorMessage) ?>
    </p>
<?php endif; ?>

<?php if ($errorMessage === null && count($entries) === 0): ?>
    <p>Keine Glossar-Einträge gefunden.</p>
<?php endif; ?>

<?php foreach ($entries as $entry): ?>
    <article>
        <h2>
            <?= htmlspecialchars($entry['title']) ?>
        </h2>

        <?php if (isset($entry['category_name'])): ?>
            <p>
                Kategorie:
                <?= htmlspecialchars($entry['category_name']) ?>
            </p>
        <?php endif; ?>

        <?php if (isset($entry['topic_name'])): ?>
            <p>
                Topic:
                <?= htmlspecialchars($entry['topic_name']) ?>
            </p>
        <?php endif; ?>

        <p>
            <?= nl2br(
                htmlspecialchars($entry['description'])
            ) ?>
        </p>
    </article>

    <hr>
<?php endforeach; ?>

</body>
</html>