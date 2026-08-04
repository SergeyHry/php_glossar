<?php

declare(strict_types=1);

namespace App;

use PDO;

class GlossaryStatements
{
    public function __construct(
        private PDO $connection
    ) {
    }
    public function findAllForApi(): array
{
    $statement = $this->connection->query(
        '
        SELECT
            gi.id,
            c.name AS category,
            t.name AS topic,
            gi.title,
            gi.description
        FROM glossary_item gi
        INNER JOIN topic t
            ON gi.topic_id = t.id
        INNER JOIN category c
            ON t.category_id = c.id   
        ORDER BY c.name, t.name, gi.title
        LIMIT 10
        '
    );

    return $statement->fetchAll();
}
    public function findAll(): array
    {
        $statement = $this->connection->query(
            'SELECT
                title,
                description
             FROM glossary_item
             ORDER BY created_at ASC' 
        );

        return $statement->fetchAll();
    }
    public function findForFilter(): array
    {
        $statement = $this->connection->query(
            'SELECT DISTINCT name FROM category ORDER BY name ASC'
        );

        return $statement->fetchAll();
    }


    public function selectByCategory(string $category): array
    {
        $sql = '
            SELECT
                gi.title,
                gi.description,
                t.name AS topic_name,
                c.name AS category_name
            FROM glossary_item gi
            INNER JOIN topic t
                ON gi.topic_id = t.id
            INNER JOIN category c
                ON t.category_id = c.id
            WHERE c.name = :category
            ORDER BY gi.created_at ASC
        ';

        $statement = $this->connection->prepare($sql);

        $statement->execute([
            'category' => $category,
        ]);

        return $statement->fetchAll();
    }
    public function search(string $search): array
{
    $statement = $this->connection->prepare(
        '
        SELECT
            gi.id,
            c.name AS category,
            t.name AS topic,
            gi.title,
            gi.description
        FROM glossary_item gi
        INNER JOIN topic t
            ON gi.topic_id = t.id
        INNER JOIN category c
            ON t.category_id = c.id
        WHERE
    gi.title LIKE :title
    OR gi.description LIKE :description
    OR t.name LIKE :topic
    OR c.name LIKE :category
        '
    );

    $value = '%' . $search . '%';

$statement->execute([
    'title' => $value,
    'description' => $value,
    'topic' => $value,
    'category' => $value,
]);

    return $statement->fetchAll();
}
    public function insert(
    string $category,
    string $topic,
    string $title,
    string $description
): void {
    $category = trim($category);
    $topic = trim($topic);
    $title = trim($title);
    $description = trim($description);

    if (
        $category === ''
        || $topic === ''
        || $title === ''
        || $description === ''
    ) {
        throw new \InvalidArgumentException(
            'Alle Felder müssen ausgefüllt sein.'
        );
    }

    try {
        $this->connection->beginTransaction();

        // Kategorie suchen
        $categoryStatement = $this->connection->prepare(
            '
            SELECT id
            FROM category
            WHERE name = :category
            LIMIT 1
            '
        );

        $categoryStatement->execute([
            'category' => $category,
        ]);

        $categoryId = $categoryStatement->fetchColumn();

        // Kategorie anlegen, falls sie noch nicht existiert
        if ($categoryId === false) {
            $insertCategory = $this->connection->prepare(
                '
                INSERT INTO category (name)
                VALUES (:category)
                '
            );

            $insertCategory->execute([
                'category' => $category,
            ]);

            $categoryId = (int) $this->connection->lastInsertId();
        } else {
            $categoryId = (int) $categoryId;
        }

        // Topic innerhalb der Kategorie suchen
        $topicStatement = $this->connection->prepare(
            '
            SELECT id
            FROM topic
            WHERE name = :topic
              AND category_id = :category_id
            LIMIT 1
            '
        );

        $topicStatement->execute([
            'topic' => $topic,
            'category_id' => $categoryId,
        ]);

        $topicId = $topicStatement->fetchColumn();

        // Topic anlegen, falls es noch nicht existiert
        if ($topicId === false) {
            $insertTopic = $this->connection->prepare(
                '
                INSERT INTO topic (
                    name,
                    category_id
                )
                VALUES (
                    :topic,
                    :category_id
                )
                '
            );

            $insertTopic->execute([
                'topic' => $topic,
                'category_id' => $categoryId,
            ]);

            $topicId = (int) $this->connection->lastInsertId();
        } else {
            $topicId = (int) $topicId;
        }

        // Glossar-Eintrag anlegen
        $insertEntry = $this->connection->prepare(
            '
            INSERT INTO glossary_item (
                topic_id,
                title,
                description
            )
            VALUES (
                :topic_id,
                :title,
                :description
            )
            '
        );

        $insertEntry->execute([
            'topic_id' => $topicId,
            'title' => $title,
            'description' => $description,
        ]);

        $this->connection->commit();
    } catch (\Throwable $exception) {
        if ($this->connection->inTransaction()) {
            $this->connection->rollBack();
        }

        throw $exception;
    }
}
}