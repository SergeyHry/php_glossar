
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
$searchCategory = trim($_GET['category'] ?? '');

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

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $category = trim($_POST['category'] ?? '');
        $topic = trim($_POST['topic'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (
            $category === ''
            || $topic === ''
            || $title === ''
            || $description === ''
        ) {
            throw new InvalidArgumentException(
                'Bitte alle Felder ausfüllen.'
            );
        }

        $repository->insert(
            $category,
            $topic,
            $title,
            $description
        );

        header('Location: index.php');
        exit;
    }

    if ($searchCategory !== '') {
        $entries = $repository->selectByCategory(
            $searchCategory
        );
    } else {
        $entries = $repository->findAll();
    }
} catch (Throwable $exception) {
    $errorMessage = $exception->getMessage();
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
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 30px;
    background-color: #f4f4f4;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
}

.head {
    display: flex;
    gap: 30px;
    align-items: flex-start;
}

.left,
.right {
    width: 50%;
    background-color: white;
    padding: 25px;
    border-radius: 8px;
    box-sizing: border-box;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin-top: 12px;
    font-weight: bold;
}

input,
textarea,
button {
    margin-top: 6px;
    padding: 10px;
    font-size: 14px;
    box-sizing: border-box;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

button {
    margin-top: 15px;
    cursor: pointer;
}

.search-form {
    margin-bottom: 25px;
}

.search-form a {
    margin-top: 12px;
}

.entries {
    margin-top: 25px;
}

article {
    padding: 15px;
    margin-bottom: 15px;
    background-color: #f8f8f8;
    border: 1px solid #dddddd;
    border-radius: 6px;
}

article h3 {
    margin-top: 0;
}
</style>
<body>

<h1>Web-Glossar</h1>

<div class="head">

    <div class="left">
        <form method="POST" action="index.php">
            <h2>Glossar-Eintrag hinzufügen</h2>

            <label for="insert-category">Kategorie:</label>
            <input
                type="text"
                id="insert-category"
                name="category"
                placeholder="Kategorie eingeben"
                required
            >

            <label for="topic">Topic:</label>
            <input
                type="text"
                id="topic"
                name="topic"
                placeholder="Topic eingeben"
                required
            >

            <label for="title">Titel:</label>
            <input
                type="text"
                id="title"
                name="title"
                placeholder="Titel eingeben"
                required
            >

            <label for="description">Beschreibung:</label>
            <textarea
                id="description"
                name="description"
                placeholder="Beschreibung eingeben"
                required
            ></textarea>

            <button type="submit">Eintrag hinzufügen</button>
        </form>
    </div>

    <div class="right">
        <h2>Glossar-Einträge</h2>

        <form method="GET" action="index.php" class="search-form">
            <label for="search-category">Kategorie:</label>

            <input
                type="text"
                id="search-category"
                name="category"
                value="<?= htmlspecialchars($category ?? '') ?>"
                placeholder="Zum Beispiel SQL"
            >

            <button type="submit">Suchen</button>

            <a href="index.php">Alle anzeigen</a>
        </form>

        <div class="entries">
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
                    <h3>
                        <?= htmlspecialchars($entry['title']) ?>
                    </h3>

                    <?php if (isset($entry['category_name'])): ?>
                        <p>
                            <strong>Kategorie:</strong>
                            <?= htmlspecialchars($entry['category_name']) ?>
                        </p>
                    <?php endif; ?>

                    <?php if (isset($entry['topic_name'])): ?>
                        <p>
                            <strong>Topic:</strong>
                            <?= htmlspecialchars($entry['topic_name']) ?>
                        </p>
                    <?php endif; ?>

                    <p>
                        <?= nl2br(
                            htmlspecialchars($entry['description'])
                        ) ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

</div>

</body>
</html>