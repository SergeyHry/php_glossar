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
    public function insert(
        string $category,
        string $topic,
        string $title,
        string $description
    ): void {
        $sql = '
            INSERT INTO glossary_item (topic_id, title, description)
            VALUES (
                (SELECT id FROM topic WHERE name = :topic AND category_id = (
                    SELECT id FROM category WHERE name = :category
                )),
                :title,
                :description
            )
        ';

        $statement = $this->connection->prepare($sql);

        $statement->execute([
            'category' => $category,
            'topic' => $topic,
            'title' => $title,
            'description' => $description,
        ]);
    }
}